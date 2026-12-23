<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Mengisi data dari dump CI3 database/data/klien_andira.sql.
 * Hanya perintah INSERT yang dijalankan; struktur tabel dibuat oleh migration.
 *
 * Pemakaian: php artisan migrate --seed (database baru)
 */
class KlienAndiraSeeder extends Seeder
{
    public function run(): void
    {
        $file = database_path('data/klien_andira.sql');
        if (! is_file($file)) {
            $this->command?->warn("File $file tidak ditemukan, seeder dilewati.");

            return;
        }

        // Jangan pernah menimpa data yang sudah ada.
        foreach ($this->tabelDalamDump($file) as $tabel) {
            if (DB::table($tabel)->exists()) {
                $this->command?->warn("Tabel `$tabel` sudah berisi data, seeder dilewati dan tidak ada yang diubah.");

                return;
            }
        }

        DB::statement("SET SESSION sql_mode = 'NO_AUTO_VALUE_ON_ZERO'");
        Schema::disableForeignKeyConstraints();

        $buffer = '';
        $jumlah = 0;
        foreach (new \SplFileObject($file) as $baris) {
            if ($buffer === '' && ! str_starts_with($baris, 'INSERT INTO')) {
                continue;
            }
            $buffer .= $baris;
            if (str_ends_with(rtrim($baris), ');')) {
                DB::unprepared($buffer);
                $buffer = '';
                $jumlah++;
            }
        }

        Schema::enableForeignKeyConstraints();
        $this->command?->info("Import klien_andira.sql selesai ($jumlah perintah INSERT).");
    }

    /** @return list<string> */
    private function tabelDalamDump(string $file): array
    {
        $tabel = [];
        foreach (new \SplFileObject($file) as $baris) {
            if (preg_match('/^INSERT INTO `([^`]+)`/', $baris, $m)) {
                $tabel[$m[1]] = true;
            }
        }

        return array_keys($tabel);
    }
}
