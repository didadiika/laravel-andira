<?php

namespace App\Http\Controllers;

use App\Support\DataTable;
use App\Support\Stok;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/** Migrasi controller Barang CI3: data barang, barang masuk/keluar, stok dan laporan stok. */
class BarangController extends Controller
{
    /* ============================== BARANG ============================== */

    /** Admin hanya melihat daftar; Owner dan Gudang mendapat tombol tambah, masuk/keluar, edit dan hapus. */
    public function barang(Request $request)
    {
        return view($request->user()->level === 'Admin' ? 'admin.barang.barang-admin' : 'admin.barang.barang');
    }

    public function barangTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('barang')->where('barang.status_data', 'Aktif')->select('barang.*')
                ->selectSub(DB::table('stok_brg')->whereColumn('stok_brg.id_brg', 'barang.id_brg')
                    ->orderByDesc('id_stok')->limit(1)->select('sisa'), 'stok')
                ->selectSub(DB::table('harga_brg')->join('harga_jenis', 'harga_brg.id_jh', '=', 'harga_jenis.id_jh')
                    ->whereColumn('harga_brg.id_brg', 'barang.id_brg')
                    ->selectRaw("group_concat(harga_brg.harga order by harga_brg.id_jh, harga_brg.id_harga separator ',')"), 'daftar_harga'),
            ['kode_barang', 'nama_barang', 'berat', 'keterangan'],
            [null, null, 'kode_barang', 'nama_barang', 'berat', null, 'keterangan', null, null, null, null],
            ['id_brg', 'asc'],
            function ($r, $no) {
                $enc = enkripsi_url($r->id_brg);
                $tombol = fn ($url, $judul, $ikon) => '<a class="btn btn-default" href="'.base_url("$url/$enc").'" title="'.$judul.'"><i class="fa '.$ikon.'"></i></a>';

                return [
                    '<input type="checkbox" name="id[]" value="'.$r->id_brg.'">',
                    $no,
                    e($r->kode_barang),
                    e($r->nama_barang),
                    $r->berat,
                    $r->daftar_harga === null ? '' : implode(' || ', array_map('uang', explode(',', $r->daftar_harga))),
                    e($r->keterangan),
                    $r->stok ?? 0,
                    '<img src="'.e(base_url('upload/barang/'.$this->foto($r->foto))).'?'.rand(1, 3000).'" width="40" height="40">',
                    $tombol('barang/barang_masuk_input', 'Masuk', 'fa-arrow-down').' '.$tombol('barang/barang_keluar_input', 'Keluar', 'fa-arrow-up'),
                    $tombol('barang/barang/lihat', 'Lihat', 'fa-eye').' '.$tombol('barang/barang/edit', 'Edit', 'fa-edit')
                        .' <a href="javascript:;" class="btn btn-danger item_hapus" nama-barang="'.e($r->nama_barang).'" data="'.$r->id_brg.'"><i class="fa fa-trash-o"></i></a>',
                ];
            },
        );
    }

    /** CI3 menyimpan "{id}default.jpg" saat upload gagal; tampilkan gambar default untuk data seperti itu. */
    private function foto(?string $foto): string
    {
        return ! $foto || str_ends_with($foto, 'default.jpg') ? 'default.jpg' : $foto;
    }

    public function barangInput()
    {
        return view('admin.barang.barang-input', ['harga' => DB::table('harga_jenis')->orderBy('id_jh')->get()]);
    }

    public function barangSimpan(Request $request)
    {
        $id = DB::transaction(function () use ($request) {
            $id = DB::table('barang')->insertGetId($this->dataBarang($request) + ['foto' => 'default.jpg'], 'id_brg');
            foreach ($this->dataHarga($request) as $idJh => $harga) {
                DB::table('harga_brg')->insert(['id_brg' => $id, 'id_jh' => $idJh, 'harga' => $harga]);
            }

            return $id;
        });

        // Foto gif/jpg/png maksimal 1 MB
        $foto = $request->file('foto');
        $ext = $foto instanceof UploadedFile && $foto->isValid() ? $foto->extension() : '';
        if (in_array($ext, ['gif', 'jpg', 'jpeg', 'png'], true) && $foto->getSize() <= 1024 * 1024) {
            $foto->move(public_path('upload/barang'), "$id.$ext");
            DB::table('barang')->where('id_brg', $id)->update(['foto' => "$id.$ext"]);
        }

        return redirect('barang/barang');
    }

    public function barangLihat(string $id)
    {
        $barang = DB::table('barang')->where('id_brg', dekripsi_url($id))->get()
            ->each(fn ($b) => $b->foto = $this->foto($b->foto));

        return view('admin.barang.barang-lihat', ['barang' => $barang, 'harga' => $this->hargaBarang($id)]);
    }

    public function barangEdit(string $id)
    {
        return view('admin.barang.barang-edit', [
            'barang' => DB::table('barang')->where('id_brg', dekripsi_url($id))->get(),
            'harga' => $this->hargaBarang($id),
        ]);
    }

    public function barangUpdate(Request $request, string $id)
    {
        $id = dekripsi_url($id);
        DB::transaction(function () use ($request, $id) {
            DB::table('barang')->where('id_brg', $id)->update($this->dataBarang($request));
            foreach ($this->dataHarga($request) as $idJh => $harga) {
                DB::table('harga_brg')->where(['id_brg' => $id, 'id_jh' => $idJh])->update(['harga' => $harga]);
            }
        });

        return redirect('barang/barang');
    }

    public function barangHapus(string $id)
    {
        DB::table('barang')->where('id_brg', $id)->update(['status_data' => 'Hapus']);

        return redirect('barang/barang');
    }

    public function barangHapusAjax(Request $request)
    {
        DB::table('barang')->whereIn('id_brg', $this->idTerpilih($request, 'barang'))->update(['status_data' => 'Hapus']);

        return response('');
    }

    private function hargaBarang(string $idEnc)
    {
        return DB::table('harga_brg')->join('harga_jenis', 'harga_brg.id_jh', '=', 'harga_jenis.id_jh')
            ->where('harga_brg.id_brg', dekripsi_url($idEnc))->orderBy('harga_brg.id_jh')->get();
    }

    private function dataBarang(Request $request): array
    {
        return [
            'kode_barang' => $this->teks($request, 'kode'),
            'nama_barang' => $this->teks($request, 'nama'),
            'berat' => $this->angka($request, 'berat'),
            'keterangan' => $this->teks($request, 'keterangan'),
        ];
    }

    /** @return array<int, int> id_jh => harga, dari isian jh[] dan harga[] */
    private function dataHarga(Request $request): array
    {
        $jh = array_values((array) $request->input('jh', []));
        $harga = array_values((array) uangPecah((array) $request->input('harga', [])));
        $hasil = [];
        foreach ($jh as $i => $id) {
            $hasil[(int) $id] = (int) ($harga[$i] ?? 0);
        }

        return $hasil;
    }

    /* ============================== BARANG MASUK & KELUAR ============================== */
    /* $jenis = 'masuk' / 'keluar' diisi dari route. */

    public function mutasi(string $jenis)
    {
        return view("admin.barang.barang-$jenis");
    }

    public function mutasiTampil(Request $request, string $jenis)
    {
        $t = $jenis.'_brg';

        return DataTable::make(
            $request,
            DB::table($t)->join('barang', 'barang.id_brg', '=', "$t.id_brg")->where('barang.status_data', 'Aktif')
                ->select("$t.*", 'barang.kode_barang', 'barang.nama_barang'),
            ["$t.tanggal", 'barang.nama_barang', "$t.jumlah"],
            [null, "$t.tanggal", 'barang.nama_barang', "$t.jumlah", null],
            ["$t.tanggal", 'desc'],
            fn ($r, $no) => [
                $no,
                tgl_indo_time_baru($r->tanggal),
                e($r->kode_barang.' - '.$r->nama_barang),
                $r->jumlah,
                '<a href="javascript:;" class="btn btn-danger item_hapus" nama-barang="'.e($r->nama_barang).'" data="'.$r->{"id_$jenis"}.'"><i class="fa fa-trash-o"></i></a>',
            ],
        );
    }

    public function mutasiInput(string $id, string $jenis)
    {
        $id = dekripsi_url($id);

        return view("admin.barang.barang-$jenis-input", [
            'barang' => DB::table('barang')->where('id_brg', $id)->get(),
            'stok' => Stok::sisa($id) ?? 0,
        ]);
    }

    public function mutasiSimpan(Request $request, string $jenis)
    {
        $tanggal = $this->tanggal($request);
        $request->validate(['id_brg' => ['required', 'integer', 'exists:barang,id_brg']]);
        $idBrg = (int) $request->input('id_brg');
        $jumlah = $this->angka($request, 'jumlah');

        DB::transaction(function () use ($jenis, $idBrg, $jumlah, $tanggal) {
            DB::table($jenis.'_brg')->insert(
                ['id_brg' => $idBrg, 'jumlah' => $jumlah, 'tanggal' => $tanggal.' '.date('H:i:s')]
                + ($jenis === 'masuk' ? ['harga_masuk' => 0] : [])
            );
            Stok::ubah($idBrg, $jenis === 'masuk' ? $jumlah : -$jumlah, $tanggal);
        });

        return redirect('barang/barang');
    }

    public function mutasiHapus(string $id, string $jenis)
    {
        DB::transaction(function () use ($id, $jenis) {
            $r = DB::table($jenis.'_brg')->where("id_$jenis", $id)->lockForUpdate()->first();
            if ($r) {
                Stok::ubah($r->id_brg, $jenis === 'masuk' ? -$r->jumlah : $r->jumlah, date('Y-m-d'));
                DB::table($jenis.'_brg')->where("id_$jenis", $id)->delete();
            }
        });

        return response('');
    }

    /* ============================== STOK & LAPORAN ============================== */

    public function stok()
    {
        return view('admin.barang.stok-barang');
    }

    public function stokTampil(Request $request)
    {
        $masuk = Stok::masukSampai(date('Y-m-d H:i:s'));
        $keluar = Stok::keluarSampai(date('Y-m-d'));

        return DataTable::make(
            $request,
            DB::table('stok_brg')->join('barang', 'barang.id_brg', '=', 'stok_brg.id_brg')->where('barang.status_data', 'Aktif')
                ->select('stok_brg.*', 'barang.kode_barang', 'barang.nama_barang', 'barang.keterangan'),
            ['stok_brg.tanggal_update', 'barang.nama_barang', 'barang.keterangan', 'stok_brg.sisa'],
            [null, 'stok_brg.tanggal_update', 'barang.nama_barang', 'barang.keterangan', null, null, 'stok_brg.sisa'],
            ['stok_brg.tanggal_update', 'desc'],
            fn ($r, $no) => [
                $no,
                tgl_indo($r->tanggal_update),
                e($r->kode_barang.' - '.$r->nama_barang),
                e($r->keterangan),
                $masuk[$r->id_brg] ?? null,
                $keluar[$r->id_brg] ?? null,
                $r->sisa,
            ],
        );
    }

    public function laporanStok()
    {
        return view('admin.barang.laporan-stok');
    }

    public function laporanStokTampil(Request $request)
    {
        $sampai = $this->tanggalPecahan($request, 2);

        return view('admin.barang.laporan-stok-tampil', [
            'judul' => ['sampai' => $sampai],
            'laporan' => DB::table('stok_brg')->join('barang', 'stok_brg.id_brg', '=', 'barang.id_brg')
                ->orderBy('barang.nama_barang')->get(),
            // CI3 memakai batas jam 23:23:59 (salah ketik), sehingga barang masuk setelah 23:24 tidak terhitung.
            'masukBrg' => Stok::masukSampai($sampai.' 23:59:59'),
            'keluarBrg' => Stok::keluarSampai($sampai),
        ]);
    }
}
