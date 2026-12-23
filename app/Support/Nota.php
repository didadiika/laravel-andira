<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

/**
 * Hitungan total nota. Kolom penjualan.total normalnya berisi jumlah barang saja, tetapi pada
 * sebagian nota lama (sampai Oktober 2023) sudah termasuk ongkir.
 * Objek $r berisi kolom total, ongkir dan `isi` (dari subquery isi()).
 */
class Nota
{
    /** Subquery jumlah sub_total barang per nota. */
    public static function isi(): Builder
    {
        return DB::table('d_penjualan')->whereColumn('d_penjualan.id_penjualan', 'penjualan.id_penjualan')->selectRaw('sum(sub_total)');
    }

    public static function totalTermasukOngkir(object $r): bool
    {
        return $r->ongkir > 0 && (int) $r->total === (int) $r->isi + (int) $r->ongkir;
    }

    /** Total nota tanpa ongkir. */
    public static function nilaiBarang(object $r): int
    {
        return (int) $r->total - (self::totalTermasukOngkir($r) ? (int) $r->ongkir : 0);
    }

    /** Yang harus dibayar pelanggan: barang ditambah ongkir. */
    public static function tagihan(object $r): int
    {
        return self::nilaiBarang($r) + (int) $r->ongkir;
    }

    /**
     * Total yang benar untuk nota yang terpotong form Update Resi di aplikasi CI3. Form itu mengurangi
     * total sebesar ongkir setiap kali disimpan, jadi kekurangannya persis kelipatan ongkir.
     * Null bila selisihnya tidak bisa dijelaskan dengan cara itu.
     */
    public static function saranTotal(object $r): ?int
    {
        $kurang = (int) $r->isi - (int) $r->total;
        $ongkir = (int) $r->ongkir;

        return $ongkir > 0 && in_array($kurang, [$ongkir, 2 * $ongkir, 3 * $ongkir], true) ? (int) $r->isi : null;
    }
}
