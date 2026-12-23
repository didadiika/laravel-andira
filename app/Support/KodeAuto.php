<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/** Pengganti model Kode_auto CI3 (kode otomatis berurutan). */
class KodeAuto
{
    /**
     * Kode = inisial + nomor urut berisi nol di depan, total sepanjang $panjang.
     * Contoh: angkaInisial('penjualan', 'no_nota', '261219', 11) -> "26121900001".
     */
    public static function angkaInisial(string $tabel, string $kolom, string $inisial, int $panjang): string
    {
        $terakhir = DB::table($tabel)
            ->where($kolom, 'like', $inisial.'%')
            ->orderByDesc($kolom)
            ->value($kolom);

        $urut = $terakhir ? ((int) substr((string) $terakhir, strlen($inisial))) + 1 : 1;

        return $inisial.str_pad((string) $urut, $panjang - strlen($inisial), '0', STR_PAD_LEFT);
    }

    /** Nomor urut dengan nol di depan (kd_angka_perulangan CI3), mis. toko.kode_toko -> "00041". */
    public static function angkaPerulangan(string $tabel, string $kolom, int $panjang): string
    {
        $terakhir = (int) DB::table($tabel)->orderByDesc($kolom)->value($kolom);

        return str_pad((string) ($terakhir + 1), $panjang, '0', STR_PAD_LEFT);
    }
}
