<?php

use App\Support\TabelLama;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

/**
 * Tabel sistem dari database CI3 ci3_andira_fashion: user, user_activity, hosting,
 * sistem_setting, backup_setting, backup_db. Ditambah tabel `sessions` milik Laravel.
 */
return new class extends Migration
{
    public function up(): void
    {
        TabelLama::buat('user', function (Blueprint $table) {
            $table->integer('id_user', true);
            $table->text('username');
            $table->text('password');
            $table->text('level'); // Superadmin, Owner, Admin, Gudang
            $table->enum('status_akun', ['Aktif', 'Blokir'])->default('Blokir');
            $table->enum('status_login', ['Login', 'Logout'])->default('Logout');
            $table->dateTime('time_update_login');
        });

        TabelLama::buat('user_activity', function (Blueprint $table) {
            $table->bigInteger('id_activity', true);
            $table->integer('id_user')->index('id_usert');
            $table->timestamp('tanggal_login')->useCurrent();
            $table->dateTime('tanggal_logout')->nullable();
            $table->text('ip_address')->nullable();
        });

        TabelLama::buat('hosting', function (Blueprint $table) {
            $table->integer('id_hosting', true);
            $table->text('provider');
            $table->text('email');
            $table->date('masa_berlaku');
        });

        TabelLama::buat('sistem_setting', function (Blueprint $table) {
            $table->integer('id', true);
            $table->enum('maintenance', ['On', 'Off'])->default('Off');
        });

        TabelLama::buat('backup_setting', function (Blueprint $table) {
            $table->integer('id', true);
            $table->enum('switch', ['On', 'Off'])->default('Off');
            $table->integer('day_backup')->nullable();
        });

        TabelLama::buat('backup_db', function (Blueprint $table) {
            $table->char('id_backup', 36)->primary();
            $table->dateTime('date_time');
            $table->text('folder')->nullable();
            $table->text('nama_file')->nullable();
            $table->text('link_file');
            $table->text('uploaded_to')->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        TabelLama::buat('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        // Sengaja tidak menghapus tabel: di database CI3 lama tabel ini berisi data asli.
    }
};
