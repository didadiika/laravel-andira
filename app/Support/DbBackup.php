<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Pengganti $this->dbutil->backup() CI3: dump seluruh database (struktur + data)
 * ke file .sql lalu dikemas zip. Ditulis bertahap ke disk agar hemat memori.
 */
class DbBackup
{
    /** Buat backup zip di $fileZip. Mengembalikan ukuran file (byte). */
    public static function buat(string $fileZip): int
    {
        $sql = tempnam(sys_get_temp_dir(), 'dbbak');
        $f = fopen($sql, 'w');
        $pdo = DB::connection()->getPdo();

        fwrite($f, '-- Backup database '.DB::connection()->getDatabaseName().' '.date('Y-m-d H:i:s')."\n");
        fwrite($f, "SET FOREIGN_KEY_CHECKS = 0;\nSET NAMES utf8mb4;\n\n");

        foreach (DB::select('SHOW FULL TABLES') as $baris) {
            [$tabel, $jenis] = array_values((array) $baris);
            if ($jenis !== 'BASE TABLE') {
                continue;
            }

            $create = array_values((array) DB::selectOne('SHOW CREATE TABLE `'.$tabel.'`'))[1];
            fwrite($f, "-- Tabel `$tabel`\nDROP TABLE IF EXISTS `$tabel`;\n$create;\n\n");

            // Data ditulis per 200 baris dalam satu INSERT
            $stmt = $pdo->query('SELECT * FROM `'.$tabel.'`', \PDO::FETCH_ASSOC);
            $kumpulan = [];
            $kolom = null;
            foreach ($stmt as $r) {
                $kolom ??= '(`'.implode('`, `', array_keys($r)).'`)';
                $kumpulan[] = '('.implode(', ', array_map(
                    fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $r)).')';
                if (count($kumpulan) === 200) {
                    fwrite($f, "INSERT INTO `$tabel` $kolom VALUES\n".implode(",\n", $kumpulan).";\n");
                    $kumpulan = [];
                }
            }
            if ($kumpulan) {
                fwrite($f, "INSERT INTO `$tabel` $kolom VALUES\n".implode(",\n", $kumpulan).";\n");
            }
            fwrite($f, "\n");
        }
        fwrite($f, "SET FOREIGN_KEY_CHECKS = 1;\n");
        fclose($f);

        $zip = new \ZipArchive;
        $zip->open($fileZip, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);
        $zip->addFile($sql, 'database.sql'); // nama file di dalam zip sama seperti CI3
        $zip->close();
        @unlink($sql);

        return (int) filesize($fileZip);
    }
}
