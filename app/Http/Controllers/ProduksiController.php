<?php

namespace App\Http\Controllers;

use App\Support\DataTable;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Migrasi controller Produksi CI3: kain, pemotong, penjahit, produksi, setoran dan laporan laba.
 * Data yang "dihapus" hanya ditandai status_data = 'Hapus' seperti aplikasi lama.
 */
class ProduksiController extends Controller
{
    /* ============================== KAIN ============================== */

    public function kain()
    {
        return view('admin.produksi.kain');
    }

    public function kainTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('kain')->where('status_data', 'Aktif'),
            ['jenis_kain', 'nama_toko', 'harga', 'total_harga', 'status_bayar', 'status_produksi'],
            [null, null, 'jenis_kain', 'nama_toko', 'harga', 'total_harga', 'status_bayar', 'status_produksi', null],
            ['id_kain', 'desc'],
            fn ($r, $no) => [
                '<input type="checkbox" name="id[]" value="'.$r->id_kain.'">',
                $no,
                e($r->jenis_kain),
                e($r->nama_toko),
                uang($r->harga),
                uang($r->total_harga),
                e($r->status_bayar),
                e($r->status_produksi),
                '<a class="btn btn-default" href="'.base_url('produksi/kain/edit/'.enkripsi_url($r->id_kain)).'" title="Edit"><i class="fa fa-edit"></i></a>
                <a href="javascript:;" class="btn btn-danger item_hapus" nama-kain="'.e($r->jenis_kain).'" data="'.$r->id_kain.'"><i class="fa fa-trash-o"></i></a>',
            ],
        );
    }

    public function kainInput()
    {
        return view('admin.produksi.kain-input');
    }

    public function kainSimpan(Request $request)
    {
        $id = DB::table('kain')->insertGetId($this->dataKain($request) + ['foto' => 'default.jpg'], 'id_kain');
        if ($foto = $this->simpanFoto($request, $id)) {
            DB::table('kain')->where('id_kain', $id)->update(['foto' => $foto]);
        }

        return redirect('produksi/kain');
    }

    public function kainEdit(string $id)
    {
        return view('admin.produksi.kain-edit', [
            'kain' => DB::table('kain')->where('id_kain', dekripsi_url($id))->get(),
            'idEnc' => $id,
        ]);
    }

    public function kainUpdate(Request $request, string $id)
    {
        DB::table('kain')->where('id_kain', dekripsi_url($id))->update($this->dataKain($request));

        return redirect('produksi/kain');
    }

    public function kainHapus(string $id)
    {
        DB::table('kain')->where('id_kain', $id)->update(['status_data' => 'Hapus']);

        return redirect('produksi/kain');
    }

    public function kainHapusAjax(Request $request)
    {
        DB::table('kain')->whereIn('id_kain', $this->idTerpilih($request, 'kain'))->update(['status_data' => 'Hapus']);

        return response('');
    }

    private function dataKain(Request $request): array
    {
        return [
            'jenis_kain' => $this->teks($request, 'jenis'),
            'nama_toko' => $this->teks($request, 'nama'),
            'harga' => $this->angka($request, 'harga'),
            'total_harga' => $this->angka($request, 'total'),
            'keterangan' => $this->teks($request, 'keterangan'),
            'status_bayar' => $this->teks($request, 'status_bayar'),
        ];
    }

    /** Foto jpg/png maksimal 3 MB, disimpan sebagai upload/kain/{id}.{ext}. Null bila tidak ada / tidak valid. */
    private function simpanFoto(Request $request, int $id): ?string
    {
        $foto = $request->file('foto');
        $ext = $foto instanceof UploadedFile && $foto->isValid() ? $foto->extension() : '';
        if (! in_array($ext, ['jpg', 'jpeg', 'png'], true) || $foto->getSize() > 3048 * 1024) {
            return null;
        }
        $foto->move(public_path('upload/kain'), "$id.$ext");

        return "$id.$ext";
    }

    /* ============================== PEMOTONG & PENJAHIT ============================== */
    /* Kedua halaman sama persis; $jenis = 'pemotong' / 'penjahit' diisi dari route. */

    public function pekerja(string $jenis)
    {
        return view("admin.produksi.$jenis", [$jenis => $this->pekerjaAktif($jenis)]);
    }

    public function pekerjaInput(string $jenis)
    {
        return view("admin.produksi.$jenis-input");
    }

    public function pekerjaSimpan(Request $request, string $jenis)
    {
        DB::table($jenis)->insert([
            "nama_$jenis" => $this->teks($request, 'nama'),
            'alamat' => $this->teks($request, 'alamat'),
        ]);

        return redirect("produksi/$jenis");
    }

    public function pekerjaEdit(string $id, string $jenis)
    {
        return view("admin.produksi.$jenis-edit", [
            $jenis => DB::table($jenis)->where("id_$jenis", dekripsi_url($id))->get(),
            'idEnc' => $id,
        ]);
    }

    public function pekerjaUpdate(Request $request, string $id, string $jenis)
    {
        DB::table($jenis)->where("id_$jenis", dekripsi_url($id))->update([
            "nama_$jenis" => $this->teks($request, 'nama'),
            'alamat' => $this->teks($request, 'alamat'),
        ]);

        return redirect("produksi/$jenis");
    }

    public function pekerjaHapus(string $id, string $jenis)
    {
        DB::table($jenis)->where("id_$jenis", dekripsi_url($id))->update(['status_data' => 'Hapus']);

        return redirect("produksi/$jenis");
    }

    private function pekerjaAktif(string $jenis): Collection
    {
        return DB::table($jenis)->where('status_data', 'Aktif')->get();
    }

    /* ============================== PRODUKSI ============================== */

    public function produksi()
    {
        return view('admin.produksi.produksi', [
            'kain' => $this->kainBaru()->get(),
            'pemotong' => $this->pekerjaAktif('pemotong'),
        ]);
    }

    public function showKain(Request $request)
    {
        $r = $this->kainBaru()->where('id_kain', $request->input('id_kain'))->first();

        return $this->jsonTeks([
            'nama_toko' => $r->nama_toko ?? '',
            'total' => $r ? uang($r->total_harga) : '',
            'keterangan' => $r->keterangan ?? '',
        ]);
    }

    private function kainBaru()
    {
        return DB::table('kain')->where('status_data', 'Aktif')->where('status_produksi', 'Baru')->orderByDesc('id_kain');
    }

    public function produksiSimpan(Request $request)
    {
        $tanggal = $this->tanggal($request);
        $request->validate(['id_kain' => ['required', 'integer'], 'id_pemotong' => ['required', 'integer']]);

        DB::transaction(function () use ($request, $tanggal) {
            DB::table('produksi')->insert([
                'id_kain' => $request->input('id_kain'),
                'id_pemotong' => $request->input('id_pemotong'),
                'tanggal' => $tanggal,
            ]);
            DB::table('kain')->where('id_kain', $request->input('id_kain'))->update(['status_produksi' => 'Sedang Diproduksi']);
        });

        return redirect('produksi/daftar_produksi');
    }

    public function daftarProduksi()
    {
        return view('admin.produksi.daftar-produksi');
    }

    public function produksiTampil(Request $request)
    {
        $jumlah = $this->rekapProduksi();

        return DataTable::make(
            $request,
            DB::table('produksi')
                ->join('kain', 'produksi.id_kain', '=', 'kain.id_kain')
                ->join('pemotong', 'produksi.id_pemotong', '=', 'pemotong.id_pemotong')
                ->leftJoinSub($jumlah, 'd', 'd.id_produksi', '=', 'produksi.id_produksi')
                ->where('produksi.status_data', 'Aktif')
                ->select('produksi.*', 'kain.jenis_kain', 'kain.foto', 'kain.total_harga', 'pemotong.nama_pemotong',
                    'd.jumlah', 'd.ongkos', 'd.jual')
                ->selectSub(
                    DB::table('d_produksi')->join('penjahit', 'd_produksi.id_penjahit', '=', 'penjahit.id_penjahit')
                        ->whereColumn('d_produksi.id_produksi', 'produksi.id_produksi')
                        ->orderBy('penjahit.nama_penjahit')->limit(1)->select('penjahit.nama_penjahit'),
                    'nama_penjahit'),
            ['kain.foto', 'kain.jenis_kain', 'kain.total_harga', 'pemotong.nama_pemotong'],
            [null, null, null, 'kain.jenis_kain', 'kain.total_harga', null, 'pemotong.nama_pemotong', null, null, null, null, null],
            ['produksi.tanggal', 'desc'],
            fn ($r, $no) => [
                // CI3 mengisi checkbox dengan id_kain padahal dipakai sebagai id_produksi saat hapus massal.
                '<input type="checkbox" name="id[]" value="'.$r->id_produksi.'">',
                $no,
                '<img src="'.e(base_url('upload/kain/'.($r->foto ?: 'default.jpg'))).'?'.rand(1, 3000).'" width="40" height="40">',
                e($r->jenis_kain),
                uang($r->total_harga),
                uang($r->jumlah),
                e($r->nama_pemotong),
                e($r->nama_penjahit),
                uang($r->ongkos),
                uang($r->jual),
                uang($r->jual - $r->ongkos - $r->total_harga),
                $this->aksiProduksi($r),
            ],
        );
    }

    private function aksiProduksi(object $r): string
    {
        $enc = enkripsi_url($r->id_produksi);
        $data = "nama-kain='".e($r->jenis_kain)."' data='".$r->id_produksi."'";
        $lihat = "<span><a href='".base_url("produksi/produksi/lihat-produksi/$enc")."'>Lihat</a></span>";
        $hapus = "<span><a href='javascript:;' class='item_hapus' $data>Hapus</a></span>";

        return $r->status_prod === 'Berjalan'
            ? "<span><a href='".base_url("produksi/produksi/tambah-penjahit/$enc")."'>Penjahit</a></span>
               || <span><a href='javascript:;' class='item_selesai' $data>Selesai</a></span>
               || $lihat || $hapus"
            : "$lihat || $hapus";
    }

    public function produksiSelesai(string $id)
    {
        DB::table('produksi')->where('id_produksi', $id)->update(['status_prod' => 'Selesai']);

        return redirect('produksi/daftar_produksi');
    }

    public function produksiHapus(string $id)
    {
        DB::table('produksi')->where('id_produksi', $id)->update(['status_data' => 'Hapus']);

        return redirect('produksi/daftar_produksi');
    }

    /** Hapus massal. Kain yang produksinya dihapus dikembalikan ke status 'Baru' (maksud kode CI3 yang gagal jalan). */
    public function produksiHapusAjax(Request $request)
    {
        $id = $this->idTerpilih($request, 'produksi');

        DB::transaction(function () use ($id) {
            $kain = DB::table('produksi')->whereIn('id_produksi', $id)->pluck('id_kain');
            DB::table('produksi')->whereIn('id_produksi', $id)->update(['status_data' => 'Hapus']);
            DB::table('kain')->whereIn('id_kain', $kain)->update(['status_produksi' => 'Baru']);
        });

        return response('');
    }

    /* ============================== PENJAHIT PADA PRODUKSI & SETORAN ============================== */

    public function tambahPenjahit(string $id)
    {
        return $this->halamanProduksi('admin.produksi.produksi-tambah-penjahit', $id);
    }

    public function lihatProduksi(string $id)
    {
        return $this->halamanProduksi('admin.produksi.produksi-lihat-produksi', $id);
    }

    private function halamanProduksi(string $view, string $idEnc)
    {
        $id = dekripsi_url($idEnc);
        $detail = DB::table('d_produksi')
            ->join('penjahit', 'd_produksi.id_penjahit', '=', 'penjahit.id_penjahit')
            ->where('d_produksi.id_produksi', $id)->get();

        return view($view, [
            'idEnc' => $idEnc,
            'nota' => DB::table('produksi')
                ->join('kain', 'produksi.id_kain', '=', 'kain.id_kain')
                ->join('pemotong', 'produksi.id_pemotong', '=', 'pemotong.id_pemotong')
                ->where('produksi.id_produksi', $id)->get(),
            'prod' => $this->rekap(DB::table('d_produksi')->where('id_produksi', $id)->get()),
            'penjahit' => $this->pekerjaAktif('penjahit'),
            'produksi_pem' => $detail,
            'jumlahSetor' => DB::table('d_setor')->whereIn('id_d_produksi', $detail->pluck('id_d_produksi'))
                ->groupBy('id_d_produksi')->selectRaw('id_d_produksi, sum(jumlah_setor) as jumlah')->pluck('jumlah', 'id_d_produksi'),
        ]);
    }

    /** @return array{jumlah: int, jual: int, ongkos: int, laba: int} */
    private function rekap(Collection $detail): array
    {
        $jual = $detail->sum(fn ($r) => $r->harga_jual * $r->jumlah_produksi);
        $ongkos = $detail->sum(fn ($r) => $r->ongkos_jahit * $r->jumlah_produksi);

        return ['jumlah' => $detail->sum('jumlah_produksi'), 'jual' => $jual, 'ongkos' => $ongkos, 'laba' => $jual - $ongkos];
    }

    /** Subquery jumlah, ongkos dan nilai jual per produksi. */
    private function rekapProduksi()
    {
        return DB::table('d_produksi')->groupBy('id_produksi')->selectRaw(
            'id_produksi, sum(jumlah_produksi) as jumlah, sum(ongkos_jahit * jumlah_produksi) as ongkos, sum(harga_jual * jumlah_produksi) as jual');
    }

    public function simpanTambahPenjahit(Request $request, string $id)
    {
        $request->validate(['id_penjahit' => ['required', 'integer']]);
        DB::table('d_produksi')->insert([
            'id_produksi' => dekripsi_url($id),
            'id_penjahit' => $request->input('id_penjahit'),
            'jumlah_produksi' => $this->angka($request, 'jumlah'),
            'nama_barang' => $this->teks($request, 'nama'),
            'harga_jual' => $this->angka($request, 'harga'),
            'ongkos_jahit' => $this->angka($request, 'ongkos'),
        ]);

        return redirect("produksi/produksi/tambah-penjahit/$id");
    }

    public function hapusProduksiPenjahit(string $idDetail, string $id)
    {
        DB::transaction(function () use ($idDetail) {
            DB::table('d_setor')->where('id_d_produksi', dekripsi_url($idDetail))->delete();
            DB::table('d_produksi')->where('id_d_produksi', dekripsi_url($idDetail))->delete();
        });

        return redirect("produksi/produksi/tambah-penjahit/$id");
    }

    public function setorBarang(string $idDetail, string $id)
    {
        $idD = dekripsi_url($idDetail);

        return view('admin.produksi.produksi-setor-barang', [
            'idDetailEnc' => $idDetail,
            'idEnc' => $id,
            'nota' => DB::table('d_produksi')
                ->join('penjahit', 'd_produksi.id_penjahit', '=', 'penjahit.id_penjahit')
                ->join('produksi', 'd_produksi.id_produksi', '=', 'produksi.id_produksi')
                ->join('kain', 'kain.id_kain', '=', 'produksi.id_kain')
                ->where('d_produksi.id_d_produksi', $idD)->get(),
            'produksi_pem' => DB::table('d_setor')
                ->join('d_produksi', 'd_setor.id_d_produksi', '=', 'd_produksi.id_d_produksi')
                ->where('d_setor.id_d_produksi', $idD)->get(),
        ]);
    }

    public function simpanTambahSetoran(Request $request, string $idDetail, string $id)
    {
        DB::table('d_setor')->insert([
            'id_d_produksi' => dekripsi_url($idDetail),
            'tanggal' => $this->tanggal($request),
            'jumlah_setor' => $this->angka($request, 'jumlah'),
            'catatan' => $this->teks($request, 'catatan'),
        ]);

        return redirect("produksi/produksi/setor-barang/$idDetail/$id");
    }

    public function hapusSetoran(string $idSetor, string $idDetail, string $id)
    {
        DB::table('d_setor')->where('id_setor', dekripsi_url($idSetor))->delete();

        return redirect("produksi/produksi/setor-barang/$idDetail/$id");
    }

    /* ============================== LAPORAN ============================== */

    public function laporan()
    {
        return view('admin.produksi.laporan-produksi');
    }

    public function laporanTampil(Request $request)
    {
        $judul = $this->periode($request);
        $laporan = DB::table('produksi')
            ->join('kain', 'produksi.id_kain', '=', 'kain.id_kain')
            ->whereBetween('produksi.tanggal', [$judul['dari'], $judul['sampai']])
            ->orderBy('produksi.tanggal')->get();
        $id = $laporan->pluck('id_produksi');

        return view('admin.produksi.laporan-produksi-tampil', [
            'judul' => $judul,
            'laporan' => $laporan,
            'laba' => DB::table('d_produksi')->whereIn('id_produksi', $id)->get()->groupBy('id_produksi')
                ->map(fn ($d) => $this->rekap($d)),
            'jumlahSetor' => DB::table('d_setor')->join('d_produksi', 'd_produksi.id_d_produksi', '=', 'd_setor.id_d_produksi')
                ->whereIn('d_produksi.id_produksi', $id)->groupBy('d_produksi.id_produksi')
                ->selectRaw('d_produksi.id_produksi, sum(d_setor.jumlah_setor) as jumlah')->pluck('jumlah', 'id_produksi'),
        ]);
    }
}
