<?php

use Illuminate\Database\Migrations\Migration;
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
            foreach (Schema::getTables(DB::getDatabaseName()) as $tabel) {
                if (! in_array($tabel['name'], self::TABEL, true)) {
                    continue;
                }
                $ubah = [];
                if (strcasecmp((string) $tabel['engine'], 'InnoDB') !== 0) {
                    $ubah[] = 'ENGINE = InnoDB';
                }
                if (! str_starts_with((string) $tabel['collation'], 'utf8mb4')) {
                    $ubah[] = 'CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
                }
                if ($ubah !== []) {
                    DB::statement("ALTER TABLE `{$tabel['name']}` ".implode(', ', $ubah));
                }
            }
        } finally {
            Schema::enableForeignKeyConstraints();
            DB::statement('SET SESSION sql_mode = ?', [$modeAsal]);
        }
    }

    public function down(): void
    {
        // Tidak dikembalikan: isi tabel tidak berubah.
    }
};
