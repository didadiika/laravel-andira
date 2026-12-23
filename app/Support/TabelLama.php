<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

/**
 * Dipakai migration agar `php artisan migrate` aman di database CI3 yang sudah berisi data.
 */
class TabelLama
{
    /** Buat tabel bila belum ada. Tabel yang sudah ada dilewati tanpa diubah. */
    public static function buat(string $tabel, Closure $struktur): void
    {
        if (! Schema::hasTable($tabel)) {
            Schema::create($tabel, $struktur);

            return;
        }

        // Tabel lama harus punya semua kolom yang dipakai aplikasi.
        $blueprint = new Blueprint(Schema::getConnection(), $tabel, $struktur);
        $wajib = array_map(fn ($kolom) => $kolom->name, $blueprint->getColumns());
        $kurang = array_diff($wajib, Schema::getColumnListing($tabel));

        if ($kurang !== []) {
            throw new RuntimeException("Tabel `$tabel` sudah ada tetapi tidak punya kolom: ".implode(', ', $kurang)
                .'. Data tidak diubah. Tambahkan kolom itu dulu, lalu jalankan migrate lagi.');
        }
    }
}
