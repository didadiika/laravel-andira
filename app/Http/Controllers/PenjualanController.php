<?php

namespace App\Http\Controllers;

use App\Support\DataTable;
use App\Support\KodeAuto;
use App\Support\Nota;
use App\Support\Stok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Migrasi controller Penjualan CI3: pelanggan, nota penjualan / purchase order, pembayaran, laporan.
 * Alur status nota: Baru (isi barang) -> Belum Selesai (masih ada sisa bayar) -> Selesai (lunas).
 */
class PenjualanController extends Controller
{
    private const PANJANG_NOTA = 11;

    /* ============================== PELANGGAN ============================== */

    public function pelanggan()
    {
        return view('admin.penjualan.pelanggan');
    }

    public function pelangganTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('pelanggan')->where('status_data', 'Aktif'),
            ['no', 'nama', 'alamat', 'kota', 'no_hp'],
            [null, 'no', 'nama', 'alamat', 'kota', 'no_hp', null],
            ['id_plg', 'asc'],
            fn ($r, $no) => [
                $no,
                e($r->no),
                e($r->nama),
                e($r->alamat),
                e($r->kota),
                e($r->no_hp),
                '<a class="btn btn-default" href="'.base_url('penjualan/pelanggan/edit/'.enkripsi_url($r->id_plg)).'" title="Edit"><i class="fa fa-edit"></i></a>
                <a href="javascript:;" class="btn btn-danger item_hapus" nama-pelanggan="'.e($r->nama).'" data="'.$r->id_plg.'"><i class="fa fa-trash-o"></i></a>',
            ],
        );
    }

    public function pelangganInput()
    {
        return view('admin.penjualan.pelanggan-input', ['provinsi' => DB::table('provinsi')->get()]);
    }

    public function tampilKota(Request $request)
    {
        $kota = DB::table('kota')->where('id_provinsi', $request->input('id_provinsi'))->get();

        return "<option value=''>Pilih*</option>".$kota
            ->map(fn ($r) => "<option value='".e($r->id_kota)."'>".e($r->kota).'</option>')->implode('');
    }

    public function pelangganSimpan(Request $request)
    {
        DB::table('pelanggan')->insert($this->dataPelanggan($request));

        return redirect('penjualan/pelanggan');
    }

    public function pelangganEdit(string $id)
    {
        // leftJoin: pelanggan yang id_kota-nya kosong tetap bisa diedit (di CI3 halamannya error)
        $pelanggan = DB::table('pelanggan')->leftJoin('kota', 'pelanggan.id_kota', '=', 'kota.id_kota')
            ->where('pelanggan.id_plg', dekripsi_url($id))->select('pelanggan.*', 'kota.id_provinsi')->get();

        return view('admin.penjualan.pelanggan-edit', [
            'provinsi' => DB::table('provinsi')->get(),
            'pelanggan' => $pelanggan,
            'kota' => DB::table('kota')->where('id_provinsi', $pelanggan->first()?->id_provinsi)->get(),
        ]);
    }

    /** CI3 membaca isian "kota" yang tidak ada di form sehingga kota tidak pernah tersimpan. */
    public function pelangganUpdate(Request $request, string $id)
    {
        DB::table('pelanggan')->where('id_plg', dekripsi_url($id))->update($this->dataPelanggan($request));

        return redirect('penjualan/pelanggan');
    }

    public function pelangganHapus(string $id)
    {
        DB::table('pelanggan')->where('id_plg', $id)->update(['status_data' => 'Hapus']);

        return response('');
    }

    private function dataPelanggan(Request $request): array
    {
        $idKota = $this->teks($request, 'id_kota');

        return [
            'no' => $this->teks($request, 'kode'),
            'nama' => $this->teks($request, 'nama'),
            'alamat' => $this->teks($request, 'alamat'),
            'id_kota' => $idKota,
            'kota' => (string) DB::table('kota')->where('id_kota', $idKota)->value('kota'),
            'no_hp' => $this->teks($request, 'no_hp'),
        ];
    }

    /** Sumber data select2 #id_pelanggan. */
    public function pelangganCari(Request $request)
    {
        return $this->cari($request, 'pelanggan',
            DB::table('pelanggan')->where('status_data', 'Aktif')
                ->where('nama', 'like', '%'.trim($this->teks($request, 'cari')).'%')->orderBy('nama'),
            fn ($r) => ['id' => $r->id_plg, 'text' => $r->nama]);
    }

    /** Sumber data select2 #id_barang. */
    public function barangCari(Request $request)
    {
        $cari = trim($this->teks($request, 'cari'));

        return $this->cari($request, 'barang',
            DB::table('barang')->where('status_data', 'Aktif')
                ->where(fn ($q) => $q->where('nama_barang', 'like', "%$cari%")->orWhere('kode_barang', $cari))->orderBy('nama_barang'),
            fn ($r) => ['id' => $r->id_brg, 'text' => $r->kode_barang.' - '.$r->nama_barang]);
    }

    private function cari(Request $request, string $kunci, $query, \Closure $baris)
    {
        if (trim($this->teks($request, 'cari')) === '') {
            return response()->json([$kunci => [], 'count_filtered' => 0]);
        }
        $batas = min(max($request->integer('batas', 10), 1), 100);
        $total = (clone $query)->count();
        $data = $query->forPage(max($request->integer('page', 1), 1), $batas)->get();

        return response()->json([$kunci => $data->map($baris), 'count_filtered' => $total]);
    }

    /* ============================== BUAT NOTA ============================== */

    /** Nota berstatus Baru yang belum disimpan dilanjutkan dulu sebelum membuat nota lain. */
    public function penjualan()
    {
        $baru = DB::table('penjualan')->where('status', 'Baru')->orderByDesc('id_penjualan')->value('id_penjualan');
        if ($baru) {
            return $this->keIsiNota($baru);
        }

        return view('admin.penjualan.penjualan', [
            'no_nota' => KodeAuto::angkaInisial('penjualan', 'no_nota', date('ymd'), self::PANJANG_NOTA),
        ]);
    }

    private function keIsiNota(int|string $id)
    {
        return redirect('penjualan/penjualan_tambah_barang/'.enkripsi_url($id));
    }

    public function showKodePenjualan(Request $request)
    {
        $tanggal = $this->tanggal($request);

        return KodeAuto::angkaInisial('penjualan', 'no_nota', date('ymd', strtotime($tanggal)), self::PANJANG_NOTA);
    }

    public function showPelangganId(Request $request)
    {
        $p = DB::table('pelanggan')->leftJoin('kota', 'pelanggan.id_kota', '=', 'kota.id_kota')
            ->where('pelanggan.id_plg', $request->input('id_pelanggan'))
            ->select('pelanggan.nama', 'pelanggan.alamat', 'pelanggan.no_hp')
            ->selectRaw('coalesce(kota.kota, pelanggan.kota) as kota')->first();

        return $this->jsonTeks([
            'nama' => $p->nama ?? '',
            'alamat' => $p->alamat ?? '',
            'kota' => $p->kota ?? '',
            'no_hp' => $p->no_hp ?? '',
        ]);
    }

    public function buatNota(Request $request)
    {
        $tanggal = $this->tanggal($request);
        $request->validate(['id_pelanggan' => ['required', 'integer', 'exists:pelanggan,id_plg']]);

        $p = DB::table('pelanggan')
            ->leftJoin('kota', 'pelanggan.id_kota', '=', 'kota.id_kota')
            ->leftJoin('provinsi', 'kota.id_provinsi', '=', 'provinsi.id_provinsi')
            ->where('pelanggan.id_plg', $request->input('id_pelanggan'))
            ->select('pelanggan.nama', 'pelanggan.no_hp', 'pelanggan.kota as nama_kota', 'kota.kota', 'provinsi.provinsi')->first();

        $umum = $p->nama === 'UMUM';
        $alamat = $umum
            ? $this->teks($request, 'alamat').' - '.$this->teks($request, 'kota')
            : implode(' - ', [$this->teks($request, 'alamat'), $p->kota ?? $p->nama_kota, $p->provinsi]);

        $id = DB::table('penjualan')->insertGetId([
            'id_user' => $request->user()->id_user,
            'id_pelanggan' => $request->input('id_pelanggan'),
            'nama_pelanggan' => $this->teks($request, 'nama'),
            'no_nota' => $this->teks($request, 'no_nota'),
            'tanggal' => $tanggal,
            'alamat' => $alamat,
            'no_hp' => $umum ? $this->teks($request, 'no_hp') : $p->no_hp,
            'ekspedisi' => $this->teks($request, 'ekspedisi'),
            'no_resi' => '',
            'keterangan' => '',
            'status' => 'Baru',
            'status_kirim' => 'Belum Kirim',
        ], 'id_penjualan');

        return $this->keIsiNota($id);
    }

    public function tambahBarang(string $id)
    {
        return view('admin.penjualan.penjualan-tambah', [
            'idEnc' => $id,
            'jenis' => DB::table('harga_jenis')->orderBy('id_jh')->get(),
        ] + $this->dataNota($id));
    }

    public function showBarangId(Request $request)
    {
        $r = DB::table('barang')->join('stok_brg', 'barang.id_brg', '=', 'stok_brg.id_brg')
            ->where('barang.id_brg', $request->input('id_barang'))->orderByDesc('stok_brg.id_stok')->first();

        return $this->jsonTeks([
            'kode_barang' => $r->kode_barang ?? '',
            'nama_barang' => $r->nama_barang ?? '',
            'stok' => $r->sisa ?? '',
        ]);
    }

    public function showHargaBarang(Request $request)
    {
        $harga = DB::table('harga_brg')->where('id_brg', $request->input('id_barang'))
            ->where('id_jh', $request->input('id_jh'))->orderByDesc('id_harga')->value('harga');

        return (string) ($harga ?? 0);
    }

    /** Barang yang sama dengan harga yang sama digabung menjadi satu baris nota. */
    public function simpanTambahBarang(Request $request)
    {
        $request->validate([
            'id_penjualan' => ['required', 'integer', 'exists:penjualan,id_penjualan'],
            'id_barang' => ['required', 'integer', 'exists:barang,id_brg'],
        ]);
        $id = (int) $request->input('id_penjualan');
        $idBrg = (int) $request->input('id_barang');
        $jumlah = $this->angka($request, 'jumlah');
        $harga = $this->angka($request, 'jual');

        DB::transaction(function () use ($id, $idBrg, $jumlah, $harga) {
            $kunci = ['id_penjualan' => $id, 'id_brg' => $idBrg, 'harga' => $harga];
            if (DB::table('d_penjualan')->where($kunci)->lockForUpdate()->exists()) {
                DB::table('d_penjualan')->where($kunci)->update([
                    'jumlah' => DB::raw('jumlah + '.$jumlah),
                    'sub_total' => DB::raw('sub_total + '.($jumlah * $harga)),
                ]);
            } else {
                DB::table('d_penjualan')->insert($kunci + ['jumlah' => $jumlah, 'sub_total' => $jumlah * $harga]);
            }
            $this->hitungTotal($id);
            Stok::jual($idBrg, -$jumlah);
        });

        return $this->keIsiNota($id);
    }

    public function hapusBarangKeranjang(string $idDjual, string $id)
    {
        DB::transaction(function () use ($idDjual, $id) {
            $r = DB::table('d_penjualan')->where('id_djual', $idDjual)->where('id_penjualan', $id)->lockForUpdate()->first();
            if ($r) {
                DB::table('d_penjualan')->where('id_djual', $r->id_djual)->delete();
                Stok::jual($r->id_brg, $r->jumlah);
                $this->hitungTotal((int) $r->id_penjualan);
            }
        });

        return $this->keIsiNota($id);
    }

    private function hitungTotal(int $id): void
    {
        DB::table('penjualan')->where('id_penjualan', $id)->update([
            'total' => (int) DB::table('d_penjualan')->where('id_penjualan', $id)->sum('sub_total'),
        ]);
    }

    /** Simpan nota beserta pembayaran pertamanya (kecuali metode Tempo). */
    public function simpanPenjualan(Request $request, string $id)
    {
        $tanggal = $this->tanggal($request);
        $id = dekripsi_url($id);
        $metode = $this->teks($request, 'metode_bayar');
        // Total dan status dihitung di server: isian form bisa kosong bila disimpan sebelum selesai dimuat.
        $total = (int) DB::table('d_penjualan')->where('id_penjualan', $id)->sum('sub_total');
        $ongkir = $this->angka($request, 'ongkir');
        $lunas = $metode !== 'Tempo' && $this->angka($request, 'bayar') >= $total + $ongkir;
        $jatuhTempo = null;
        // Nota yang dibayar sebagian juga punya jatuh tempo, apa pun metode bayarnya.
        if (! $lunas) {
            $request->validate(['jatuh_tempo' => ['required', 'date_format:d/m/Y']]);
            $jatuhTempo = tgl_pecah_miring($request->input('jatuh_tempo'));
        }

        DB::transaction(function () use ($request, $id, $metode, $total, $ongkir, $lunas, $jatuhTempo, $tanggal) {
            DB::table('penjualan')->where('id_penjualan', $id)->update([
                'jenis' => $request->input('jenis_penjualan') === 'Purchase Order' ? 'Purchase Order' : 'Penjualan',
                'total' => $total,
                'ongkir' => $ongkir,
                'jatuh_tempo' => $jatuhTempo,
                'status' => $lunas ? 'Selesai' : 'Belum Selesai',
            ]);
            if ($metode !== 'Tempo') {
                $this->catatPembayaran($id, $tanggal, $this->angka($request, 'bayar'), $metode);
            }
        });

        return redirect('penjualan/daftar_penjualan');
    }

    private function catatPembayaran(int|string $id, string $tanggal, int $nominal, string $metode): void
    {
        DB::table('pembayaran')->insert([
            'id_penjualan' => $id, 'tanggal' => $tanggal, 'nominal' => $nominal, 'metode_bayar' => $metode,
        ]);
    }

    /* ============================== DAFTAR PENJUALAN & PURCHASE ORDER ============================== */

    public function daftarPenjualan()
    {
        return view('admin.penjualan.daftar-penjualan');
    }

    /** $jenis = 'Penjualan' / 'Purchase Order' diisi dari route. */
    public function tampil(Request $request, string $jenis)
    {
        return DataTable::make(
            $request,
            DB::table('penjualan')->join('pelanggan', 'penjualan.id_pelanggan', '=', 'pelanggan.id_plg')
                ->where('penjualan.status_data', 'Aktif')->where('penjualan.jenis', $jenis)
                ->select('penjualan.*', 'pelanggan.nama')
                ->selectSub(Nota::isi(), 'isi')
                ->selectSub(DB::table('pembayaran')->whereColumn('pembayaran.id_penjualan', 'penjualan.id_penjualan')->selectRaw('sum(nominal)'), 'total_bayar')
                ->selectSub(DB::table('pembayaran')->whereColumn('pembayaran.id_penjualan', 'penjualan.id_penjualan')->selectRaw('count(*)'), 'jumlah_bayar')
                ->selectSub(DB::table('d_penjualan')->join('barang', 'd_penjualan.id_brg', '=', 'barang.id_brg')
                    ->whereColumn('d_penjualan.id_penjualan', 'penjualan.id_penjualan')->selectRaw('sum(barang.berat * d_penjualan.jumlah)'), 'berat_total'),
            ['penjualan.tanggal', 'penjualan.no_nota', 'pelanggan.nama', 'penjualan.total', 'penjualan.status', 'penjualan.status_kirim'],
            [null, 'penjualan.tanggal', 'penjualan.no_nota', 'pelanggan.nama', 'penjualan.total', null, 'penjualan.status', 'penjualan.status_kirim', null],
            ['penjualan.tanggal', 'desc'],
            fn ($r, $no) => [
                $no,
                tgl_indo($r->tanggal),
                e($r->no_nota),
                e($r->nama.' - '.$r->nama_pelanggan),
                uang(Nota::tagihan($r)),
                $r->berat_total,
                '<strong>'.e($r->status).'</strong>',
                '<strong>'.e($r->ekspedisi.' - '.$r->status_kirim).'</strong>',
                $this->aksiNota($r, $jenis),
            ],
        );
    }

    /** Menu "Pilih Aksi": nota hanya bisa diedit selama belum ada pembayaran dan belum selesai. */
    private function aksiNota(object $r, string $jenis): string
    {
        $enc = enkripsi_url($r->id_penjualan);
        $tautan = fn ($url, $teks) => '<li><a href="'.base_url("penjualan/$url/$enc").'">'.$teks.'</a></li>';
        $belumSelesai = $r->status === 'Belum Selesai';
        $belumBayar = $jenis === 'Penjualan' ? $r->total_bayar <= 0 : $r->jumlah_bayar == 0;

        $menu = [];
        if ($belumBayar && $belumSelesai) {
            $menu[] = $tautan('penjualan_tambah_barang', $jenis === 'Penjualan' ? 'Edit Nota' : 'Edit');
        }
        $menu[] = $tautan('penjualan_update_kirim', 'Update Resi');
        $menu[] = $tautan('penjualan_lihat_nota', 'Lihat');
        $menu[] = '<li><a href="javascript:;" class="item_alamat" alamat="'.e($r->alamat).'" data="'.$enc.'">Edit Alamat</a></li>';
        $menu[] = $tautan('penjualan_invoice', 'Invoice');
        if ($belumSelesai) {
            $menu[] = '<li><a href="javascript:;" class="item_bayar" data="'.$r->id_penjualan.'">Input Pembayaran</a></li>';
        }
        $menu[] = '<li><a href="javascript:;" class="item_hapus" no-nota="'.e($r->no_nota).'" data="'.$r->id_penjualan.'">Hapus</a></li>';

        return '<div class="btn-group">
            <button type="button" class="btn btn-default">Pilih Aksi</button>
            <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
            <span class="caret"></span>
            <span class="sr-only">Toggle Dropdown</span>
            </button>
            <ul class="dropdown-menu" role="menu">'.implode('', $menu).'</ul>
            </div>';
    }

    public function getDataNota(Request $request)
    {
        $id = $request->input('id_penjualan');
        $r = DB::table('penjualan')->join('pelanggan', 'penjualan.id_pelanggan', '=', 'pelanggan.id_plg')
            ->where('penjualan.id_penjualan', $id)->select('penjualan.*', 'pelanggan.nama')
            ->selectSub(Nota::isi(), 'isi')->first();
        if (! $r) {
            return $this->jsonTeks(array_fill_keys(
                ['nota', 'pelanggan', 'tanggal', 'ongkir', 'jenis', 'total', 'sudah_bayar', 'kurang_bayar'], ''));
        }
        $sudah = (int) DB::table('pembayaran')->where('id_penjualan', $id)->sum('nominal');

        return $this->jsonTeks([
            'nota' => $r->no_nota,
            'pelanggan' => $r->nama,
            'tanggal' => tgl_db($r->tanggal),
            'ongkir' => $r->ongkir,
            'jenis' => $r->jenis,
            'total' => Nota::tagihan($r),
            'sudah_bayar' => $sudah,
            'kurang_bayar' => Nota::tagihan($r) - $sudah,
        ]);
    }

    /** Pembayaran berikutnya. Nota menjadi Selesai bila tidak ada sisa. */
    public function simpanPembayaran(Request $request)
    {
        $tanggal = $this->tanggal($request, 'tanggal_bayar');
        $request->validate(['id_bayar' => ['required', 'integer', 'exists:penjualan,id_penjualan']]);
        $id = $request->input('id_bayar');

        DB::transaction(function () use ($request, $id, $tanggal) {
            $this->catatPembayaran($id, $tanggal, $this->angka($request, 'bayar'), $this->teks($request, 'metode_bayar'));
            $r = DB::table('penjualan')->where('id_penjualan', $id)->select('penjualan.*')->selectSub(Nota::isi(), 'isi')->first();
            if (DB::table('pembayaran')->where('id_penjualan', $id)->sum('nominal') >= Nota::tagihan($r)) {
                DB::table('penjualan')->where('id_penjualan', $id)->update(['status' => 'Selesai']);
            }
        });

        return redirect('penjualan/daftar_penjualan');
    }

    public function updateAlamat(Request $request)
    {
        DB::table('penjualan')->where('id_penjualan', dekripsi_url($this->teks($request, 'id_alamat')))
            ->update(['alamat' => $this->teks($request, 'alamat_baru')]);

        return response('');
    }

    /** Hapus nota beserta isi & pembayarannya, stok barang dikembalikan. */
    public function hapusNota(string $id)
    {
        DB::transaction(function () use ($id) {
            foreach (DB::table('d_penjualan')->where('id_penjualan', $id)->lockForUpdate()->get() as $r) {
                Stok::jual($r->id_brg, $r->jumlah);
            }
            foreach (['d_penjualan', 'pembayaran', 'penjualan'] as $tabel) {
                DB::table($tabel)->where('id_penjualan', $id)->delete();
            }
        });

        return redirect('penjualan/daftar_penjualan');
    }

    /* ============================== PENGIRIMAN, NOTA & INVOICE ============================== */

    public function updateKirim(string $id)
    {
        $data = $this->dataNota($id);

        return view('admin.penjualan.penjualan-update-kirim', ['penjualan' => $data['nota']] + $data);
    }

    /**
     * Total nota sengaja tidak ikut diubah. Di CI3 form ini menyimpan (total - ongkir) sehingga
     * total nota yang ber-ongkir berkurang setiap kali resi di-update.
     */
    public function simpanPengiriman(Request $request, string $id)
    {
        DB::table('penjualan')->where('id_penjualan', $id)->update([
            'alamat' => $this->teks($request, 'alamat'),
            'ekspedisi' => $this->teks($request, 'ekspedisi'),
            'no_resi' => $this->teks($request, 'no_resi'),
            'status_kirim' => $this->teks($request, 'status_kirim'),
        ]);

        return redirect('penjualan/daftar_penjualan');
    }

    public function lihatNota(string $id)
    {
        return view('admin.penjualan.penjualan-nota', ['idEnc' => $id] + $this->dataNota($id));
    }

    public function cetakNota(string $id)
    {
        return view('admin.penjualan.penjualan-cetak', $this->dataNota($id));
    }

    public function invoice(string $id)
    {
        return view('admin.penjualan.penjualan-invoice', [
            'bayar' => DB::table('pembayaran')->where('id_penjualan', dekripsi_url($id))->orderBy('tanggal')->get(),
            'rek' => DB::table('rekening')->get(),
        ] + $this->dataNota($id));
    }

    /** Nota, isi nota, berat total (gram) dan jumlah barang. */
    private function dataNota(string $idEnc): array
    {
        $id = dekripsi_url($idEnc);
        $keranjang = DB::table('d_penjualan')->join('barang', 'd_penjualan.id_brg', '=', 'barang.id_brg')
            ->where('d_penjualan.id_penjualan', $id)->orderByDesc('d_penjualan.id_djual')->get();

        return [
            // Kolom penjualan ditulis terakhir agar alamat & no_hp yang dipakai adalah milik nota, bukan pelanggan
            'nota' => DB::table('penjualan')->join('pelanggan', 'penjualan.id_pelanggan', '=', 'pelanggan.id_plg')
                ->where('penjualan.id_penjualan', $id)->select('pelanggan.*', 'penjualan.*')->get(),
            'keranjang' => $keranjang,
            'berat' => $keranjang->sum(fn ($r) => $r->berat * $r->jumlah),
            'qty' => $keranjang->sum('jumlah'),
        ];
    }

    /* ============================== LAPORAN ============================== */

    public function laporan()
    {
        return view('admin.penjualan.laporan-penjualan');
    }

    public function laporanTampil(Request $request)
    {
        $judul = $this->periode($request);

        return view('admin.penjualan.laporan-penjualan-tampil', [
            'judul' => $judul,
            'laporan' => DB::table('penjualan')
                ->join('pelanggan', 'penjualan.id_pelanggan', '=', 'pelanggan.id_plg')
                ->join('user', 'penjualan.id_user', '=', 'user.id_user')
                ->where('penjualan.status', 'Selesai')
                ->whereBetween('penjualan.tanggal', [$judul['dari'], $judul['sampai']])
                ->orderBy('penjualan.tanggal')->select('pelanggan.*', 'penjualan.*')->selectSub(Nota::isi(), 'isi')->get()
                ->each(fn ($r) => $r->total = Nota::nilaiBarang($r)), // laporan tidak memuat ongkir
        ]);
    }
}
