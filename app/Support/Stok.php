<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Pengganti fungsi stok di Barang_model CI3 (tabel stok_brg, masuk_brg, d_penjualan). */
class Stok
{
    /** Sisa stok barang, atau null bila barang belum punya baris stok. */
    public static function sisa(int|string $idBrg): ?int
    {
        return DB::table('stok_brg')->where('id_brg', $idBrg)->orderByDesc('id_stok')->value('sisa');
    }

    /** Ubah stok dan tanggal update-nya; baris stok dibuat bila belum ada (barang masuk/keluar). */
    public static function ubah(int $idBrg, int $selisih, string $tanggal): void
    {
        $ada = DB::table('stok_brg')->where('id_brg', $idBrg)->lockForUpdate()->exists();
        $ada
            ? DB::table('stok_brg')->where('id_brg', $idBrg)->update(['sisa' => DB::raw('sisa + '.$selisih), 'tanggal_update' => $tanggal])
            : DB::table('stok_brg')->insert(['id_brg' => $idBrg, 'sisa' => $selisih, 'tanggal_update' => $tanggal]);
    }

    /** Ubah stok karena penjualan: tanggal_update tidak ikut berubah, sama seperti CI3. */
    public static function jual(int $idBrg, int $selisih): void
    {
        DB::table('stok_brg')->where('id_brg', $idBrg)->update(['sisa' => DB::raw('sisa + '.$selisih)]);
    }

    /** Total barang masuk per id_brg sampai waktu tertentu. */
    public static function masukSampai(string $waktu): Collection
    {
        return DB::table('masuk_brg')->where('tanggal', '<=', $waktu)->groupBy('id_brg')
            ->selectRaw('id_brg, sum(jumlah) as jumlah')->pluck('jumlah', 'id_brg');
    }

    /** Total barang keluar per id_brg dari penjualan berstatus Selesai sampai tanggal tertentu. */
    public static function keluarSampai(string $tanggal): Collection
    {
        return DB::table('d_penjualan')->join('penjualan', 'd_penjualan.id_penjualan', '=', 'penjualan.id_penjualan')
            ->where('penjualan.status', 'Selesai')->where('penjualan.tanggal', '<=', $tanggal)->groupBy('d_penjualan.id_brg')
            ->selectRaw('d_penjualan.id_brg, sum(d_penjualan.jumlah) as jumlah')->pluck('jumlah', 'id_brg');
    }
}
