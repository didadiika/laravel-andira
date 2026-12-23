<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel transaksi CI3: produksi, pembelian, stok barang dan penjualan.
 * d_penjualan, d_produksi, d_setor (dulu MyISAM) menjadi InnoDB agar transaksi database berfungsi.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------- Produksi ----------
        Schema::create('kain', function (Blueprint $table) {
            $table->integer('id_kain', true);
            $table->text('jenis_kain');
            $table->text('nama_toko');
            $table->integer('harga');
            $table->integer('total_harga');
            $table->text('foto');
            $table->longText('keterangan');
            $table->text('status_bayar');
            $table->enum('status_produksi', ['Baru', 'Sedang Diproduksi', 'Sudah Diproduksi'])->default('Baru');
            $table->enum('status_data', ['Aktif', 'Hapus'])->default('Aktif');
            $this->createDate($table);
        });

        Schema::create('produksi', function (Blueprint $table) {
            $table->integer('id_produksi', true);
            $table->integer('id_kain')->index();
            $table->integer('id_pemotong')->index();
            $table->date('tanggal');
            $table->enum('status_prod', ['Berjalan', 'Selesai'])->default('Berjalan');
            $table->enum('status_data', ['Aktif', 'Hapus'])->default('Aktif');
        });

        Schema::create('d_produksi', function (Blueprint $table) {
            $table->integer('id_d_produksi', true);
            $table->integer('id_produksi')->index();
            $table->integer('id_penjahit')->index();
            $table->text('nama_barang');
            $table->integer('jumlah_produksi');
            $table->integer('harga_jual');
            $table->integer('ongkos_jahit');
            $this->createDate($table);
        });

        Schema::create('d_setor', function (Blueprint $table) {
            $table->integer('id_setor', true);
            $table->integer('id_d_produksi')->index();
            $table->date('tanggal');
            $table->integer('jumlah_setor');
            $table->text('catatan');
        });

        // ---------- Pembelian ----------
        Schema::create('pembelian', function (Blueprint $table) {
            $table->integer('id_beli', true);
            $table->integer('id_user')->index();
            $table->integer('id_toko')->index();
            $table->date('tanggal');
            $table->text('jenis_pembelian');
            $table->text('link_foto');
            $table->integer('total');
            $table->integer('bensin');
            $table->text('keterangan');
            $this->createDate($table);
        });

        // ---------- Stok barang ----------
        Schema::create('masuk_brg', function (Blueprint $table) {
            $table->integer('id_masuk', true);
            $table->integer('id_brg')->index();
            $table->integer('harga_masuk');
            $table->integer('jumlah');
            $table->dateTime('tanggal');
            $this->createDate($table);
        });

        Schema::create('keluar_brg', function (Blueprint $table) {
            $table->integer('id_keluar', true);
            $table->integer('id_brg')->index();
            $table->integer('jumlah');
            $table->dateTime('tanggal');
            $this->createDate($table);
        });

        Schema::create('stok_brg', function (Blueprint $table) {
            $table->integer('id_stok', true);
            $table->integer('id_brg')->index();
            $table->integer('sisa');
            $table->date('tanggal_update');
            $this->createDate($table);
        });

        // ---------- Penjualan ----------
        Schema::create('penjualan', function (Blueprint $table) {
            $table->integer('id_penjualan', true);
            $table->integer('id_user')->index();
            $table->char('no_nota', 11);
            $table->date('tanggal');
            $table->integer('id_pelanggan')->index();
            $table->text('nama_pelanggan');
            $table->integer('total')->default(0);
            $table->integer('ongkir')->default(0);
            $table->longText('alamat');
            $table->text('no_hp')->nullable();
            $table->text('ekspedisi');
            $table->text('no_resi');
            $table->text('status'); // Baru, Belum Selesai, Selesai
            $table->text('status_kirim');
            $table->longText('keterangan');
            $table->date('jatuh_tempo')->nullable();
            $table->enum('jenis', ['Penjualan', 'Purchase Order'])->default('Penjualan');
            $this->createDate($table);
            $table->enum('status_data', ['Aktif', 'Hapus'])->default('Aktif');
        });

        Schema::create('d_penjualan', function (Blueprint $table) {
            $table->integer('id_djual', true);
            $table->integer('id_penjualan')->index();
            $table->integer('id_brg')->index();
            $table->integer('harga');
            $table->integer('jumlah');
            $table->integer('sub_total');
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->integer('id_pembayaran', true);
            $table->integer('id_penjualan')->index();
            $table->date('tanggal')->nullable();
            $table->decimal('nominal', 15, 2)->default(0);
            $table->text('metode_bayar')->nullable();
        });
    }

    private function createDate(Blueprint $table): void
    {
        $table->timestamp('create_date')->useCurrent()->useCurrentOnUpdate();
    }

    public function down(): void
    {
        foreach (['pembayaran', 'd_penjualan', 'penjualan', 'stok_brg', 'keluar_brg', 'masuk_brg', 'pembelian', 'd_setor', 'd_produksi', 'produksi', 'kain'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
