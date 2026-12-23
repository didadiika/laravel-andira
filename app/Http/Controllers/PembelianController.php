<?php

namespace App\Http\Controllers;

use App\Support\KodeAuto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Migrasi controller Pembelian CI3: toko, transaksi pembelian dan laporannya. */
class PembelianController extends Controller
{
    private const PANJANG_KODE_TOKO = 5;

    /* ============================== TOKO ============================== */

    public function toko()
    {
        return view('admin.pembelian.toko', ['toko' => DB::table('toko')->where('status_data', 'Aktif')->get()]);
    }

    public function tokoInput()
    {
        return view('admin.pembelian.toko-input', [
            'kode' => KodeAuto::angkaPerulangan('toko', 'kode_toko', self::PANJANG_KODE_TOKO),
        ]);
    }

    public function tokoSimpan(Request $request)
    {
        DB::table('toko')->insert($this->dataToko($request));

        return redirect('pembelian/toko');
    }

    public function tokoEdit(string $id)
    {
        return view('admin.pembelian.toko-edit', ['toko' => DB::table('toko')->where('id_toko', dekripsi_url($id))->get()]);
    }

    public function tokoUpdate(Request $request, string $id)
    {
        DB::table('toko')->where('id_toko', dekripsi_url($id))->update($this->dataToko($request));

        return redirect('pembelian/toko');
    }

    public function tokoHapus(string $id)
    {
        DB::table('toko')->where('id_toko', dekripsi_url($id))->update(['status_data' => 'Hapus']);

        return redirect('pembelian/toko');
    }

    private function dataToko(Request $request): array
    {
        return [
            'kode_toko' => $this->teks($request, 'kode'),
            'nama_toko' => $this->teks($request, 'nama'),
            'alamat' => $this->teks($request, 'alamat'),
            'no_hp' => $this->teks($request, 'no_hp'),
        ];
    }

    /* ============================== PEMBELIAN ============================== */

    public function pembelian()
    {
        return view('admin.pembelian.pembelian', [
            'pembelian' => DB::table('pembelian')->join('toko', 'pembelian.id_toko', '=', 'toko.id_toko')
                ->orderByDesc('pembelian.tanggal')->get(),
        ]);
    }

    public function pembelianInput()
    {
        return view('admin.pembelian.pembelian-input', ['toko' => $this->tokoUrutNama()]);
    }

    public function pembelianSimpan(Request $request)
    {
        DB::table('pembelian')->insert($this->dataPembelian($request) + ['link_foto' => '']);

        return redirect('pembelian/pembelian');
    }

    public function pembelianEdit(string $id)
    {
        return view('admin.pembelian.pembelian-edit', [
            'toko' => $this->tokoUrutNama(),
            'pembelian' => DB::table('pembelian')->where('id_beli', dekripsi_url($id))->get(),
        ]);
    }

    /** Di CI3 halaman berhenti kosong setelah update; di sini kembali ke daftar. */
    public function pembelianUpdate(Request $request, string $id)
    {
        DB::table('pembelian')->where('id_beli', dekripsi_url($id))->update($this->dataPembelian($request));

        return redirect('pembelian/pembelian');
    }

    public function pembelianHapus(string $id)
    {
        $r = DB::table('pembelian')->where('id_beli', dekripsi_url($id))->first();
        if ($r) {
            // Hanya file di folder bukti pembelian yang boleh ikut terhapus
            $foto = public_path('upload/bukti-pembelian/'.basename((string) $r->link_foto));
            if ($r->link_foto && basename($r->link_foto) !== 'default.jpg' && is_file($foto)) {
                @unlink($foto);
            }
            DB::table('pembelian')->where('id_beli', $r->id_beli)->delete();
        }

        return redirect('pembelian/pembelian');
    }

    private function tokoUrutNama()
    {
        return DB::table('toko')->where('status_data', 'Aktif')->orderBy('nama_toko')->get();
    }

    private function dataPembelian(Request $request): array
    {
        $request->validate(['id_toko' => ['required', 'integer']]);

        return [
            'id_user' => $request->user()->id_user,
            'id_toko' => $request->input('id_toko'),
            'tanggal' => $this->tanggal($request),
            'jenis_pembelian' => $this->teks($request, 'jenis_pembelian'),
            'total' => $this->angka($request, 'total'),
            'bensin' => $this->angka($request, 'bensin'),
            'keterangan' => $this->teks($request, 'keterangan'),
        ];
    }

    /* ============================== LAPORAN ============================== */

    public function laporan()
    {
        return view('admin.pembelian.laporan-pembelian');
    }

    public function laporanTampil(Request $request)
    {
        $judul = $this->periode($request);

        return view('admin.pembelian.laporan-pembelian-tampil', [
            'judul' => $judul,
            'laporan' => DB::table('pembelian')
                ->join('toko', 'pembelian.id_toko', '=', 'toko.id_toko')
                ->join('user', 'pembelian.id_user', '=', 'user.id_user')
                ->whereBetween('pembelian.tanggal', [$judul['dari'], $judul['sampai']])
                ->orderBy('pembelian.tanggal')->select('pembelian.*', 'toko.nama_toko')->get(),
        ]);
    }
}
