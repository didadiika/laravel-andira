<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel master CI3: wilayah, pelanggan, toko, rekening, pemotong, penjahit, barang dan harganya.
 * Nama tabel & kolom sama persis dengan aplikasi lama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('provinsi', function (Blueprint $table) {
            $table->char('id_provinsi', 2)->primary();
            $table->string('provinsi');
        });

        Schema::create('kota', function (Blueprint $table) {
            $table->char('id_kota', 4)->primary();
            $table->char('id_provinsi', 2);
            $table->string('kota');
            $table->foreign('id_provinsi')->references('id_provinsi')->on('provinsi');
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->integer('id_plg', true);
            $table->text('no');
            $table->text('nama');
            $table->text('alamat');
            $table->char('id_kota', 4)->index();
            $table->text('kota');
            $table->text('no_hp');
            $this->statusData($table);
        });

        Schema::create('toko', function (Blueprint $table) {
            $table->integer('id_toko', true);
            $table->char('kode_toko', 5);
            $table->text('nama_toko');
            $table->text('alamat');
            $table->text('no_hp');
            $this->statusData($table);
        });

        Schema::create('rekening', function (Blueprint $table) {
            $table->integer('id_rekening', true);
            $table->text('nama_bank')->nullable();
            $table->text('no_rekening')->nullable();
            $table->text('nama_rekening')->nullable();
            $table->text('link_logo')->nullable();
            $table->enum('status', ['Aktif', 'Hapus'])->default('Aktif');
        });

        foreach (['pemotong', 'penjahit'] as $t) {
            Schema::create($t, function (Blueprint $table) use ($t) {
                $table->integer("id_$t", true);
                $table->text("nama_$t");
                $table->text('alamat');
                $this->statusData($table);
            });
        }

        Schema::create('barang', function (Blueprint $table) {
            $table->integer('id_brg', true);
            $table->text('kode_barang');
            $table->text('nama_barang');
            $table->integer('berat');
            $table->longText('keterangan');
            $table->text('foto');
            $this->statusData($table);
        });

        Schema::create('harga_jenis', function (Blueprint $table) {
            $table->integer('id_jh', true);
            $table->text('nama_jenis');
        });

        Schema::create('harga_brg', function (Blueprint $table) {
            $table->integer('id_harga', true);
            $table->integer('id_brg')->index();
            $table->integer('id_jh')->index();
            $table->integer('harga');
        });
    }

    private function statusData(Blueprint $table): void
    {
        $table->enum('status_data', ['Aktif', 'Hapus'])->default('Aktif');
    }

    public function down(): void
    {
        foreach (['harga_brg', 'harga_jenis', 'barang', 'penjahit', 'pemotong', 'rekening', 'toko', 'pelanggan', 'kota', 'provinsi'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
