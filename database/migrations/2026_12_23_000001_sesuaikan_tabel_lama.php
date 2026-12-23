<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menyamakan tabel bawaan database CI3 dengan tabel buatan Laravel, tanpa mengubah isinya:
 * MyISAM menjadi InnoDB (agar transaksi database berfungsi) dan latin1/utf8 menjadi utf8mb4.
 * Di database baru tidak ada yang perlu diubah.
 */
return new class extends Migration
{
    private const TABEL = [
        'user', 'user_activity', 'hosting', 'sistem_setting', 'backup_setting', 'backup_db',
        'provinsi', 'kota', 'pelanggan', 'toko', 'rekening', 'pemotong', 'penjahit', 'barang', 'harga_jenis', 'harga_brg',
        'kain', 'produksi', 'd_produksi', 'd_setor', 'pembelian', 'masuk_brg', 'keluar_brg', 'stok_brg',
        'penjualan', 'd_penjualan', 'pembayaran',
    ];

    public function up(): void
    {
        if (! in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            return;
        }

        $modeAsal = DB::scalar('select @@session.sql_mode');
        // Tetap strict (gagal, bukan memotong data), tetapi tanggal 0000-00-00 lama dibiarkan apa adanya.
        DB::statement("SET SESSION sql_mode = 'STRICT_ALL_TABLES,ALLOW_INVALID_DATES'");
        Schema::disableForeignKeyConstraints();

        try {
            $ubah = $this->perubahan();

            // Kolom yang dipakai foreign key tidak bisa diubah charset-nya (error 1832),
            // jadi foreign key terkait dilepas dulu lalu dipasang lagi.
            $dilepas = [];
            foreach (array_intersect(self::TABEL, Schema::getTableListing(DB::getDatabaseName(), false)) as $tabel) {
                foreach (Schema::getForeignKeys($tabel) as $fk) {
                    if (isset($ubah[$tabel]) || isset($ubah[$fk['foreign_table']])) {
                        DB::statement("ALTER TABLE `$tabel` DROP FOREIGN KEY `{$fk['name']}`");
                        $dilepas[] = [$tabel, $fk];
                    }
                }
            }

            foreach ($ubah as $tabel => $perintah) {
                DB::statement("ALTER TABLE `$tabel` ".implode(', ', $perintah));
            }

            foreach ($dilepas as [$tabel, $fk]) {
                Schema::table($tabel, fn (Blueprint $table) => $table->foreign($fk['columns'], $fk['name'])
                    ->references($fk['foreign_columns'])->on($fk['foreign_table'])
                    ->onUpdate($fk['on_update'])->onDelete($fk['on_delete']));
            }

            // Bila migrate sebelumnya terhenti setelah foreign key dilepas.
            if (Schema::getForeignKeys('kota') === []) {
                Schema::table('kota', fn (Blueprint $table) => $table->foreign('id_provinsi')
                    ->references('id_provinsi')->on('provinsi'));
            }
        } finally {
            Schema::enableForeignKeyConstraints();
            DB::statement('SET SESSION sql_mode = ?', [$modeAsal]);
        }
    }

    /** @return array<string, list<string>> perintah ALTER per tabel; tabel yang sudah sesuai tidak ikut */
    private function perubahan(): array
    {
        $ubah = [];
        foreach (Schema::getTables(DB::getDatabaseName()) as $tabel) {
            if (! in_array($tabel['name'], self::TABEL, true)) {
                continue;
            }
            if (strcasecmp((string) $tabel['engine'], 'InnoDB') !== 0) {
                $ubah[$tabel['name']][] = 'ENGINE = InnoDB';
            }
            if (! str_starts_with((string) $tabel['collation'], 'utf8mb4')) {
                $ubah[$tabel['name']][] = 'CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
            }
        }

        return $ubah;
    }

    public function down(): void
    {
        // Tidak dikembalikan: isi tabel tidak berubah.
    }
};
