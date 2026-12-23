<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel sistem dari database CI3 ci3_andira_fashion: user, user_activity, hosting,
 * sistem_setting, backup_setting, backup_db. Ditambah tabel `sessions` milik Laravel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user', function (Blueprint $table) {
            $table->integer('id_user', true);
            $table->text('username');
            $table->text('password');
            $table->text('level'); // Superadmin, Owner, Admin, Gudang
            $table->enum('status_akun', ['Aktif', 'Blokir'])->default('Blokir');
            $table->enum('status_login', ['Login', 'Logout'])->default('Logout');
            $table->dateTime('time_update_login');
        });

        Schema::create('user_activity', function (Blueprint $table) {
            $table->bigInteger('id_activity', true);
            $table->integer('id_user')->index('id_usert');
            $table->timestamp('tanggal_login')->useCurrent();
            $table->dateTime('tanggal_logout')->nullable();
            $table->text('ip_address')->nullable();
        });

        Schema::create('hosting', function (Blueprint $table) {
            $table->integer('id_hosting', true);
            $table->text('provider');
            $table->text('email');
            $table->date('masa_berlaku');
        });

        Schema::create('sistem_setting', function (Blueprint $table) {
            $table->integer('id', true);
            $table->enum('maintenance', ['On', 'Off'])->default('Off');
        });

        Schema::create('backup_setting', function (Blueprint $table) {
            $table->integer('id', true);
            $table->enum('switch', ['On', 'Off'])->default('Off');
            $table->integer('day_backup')->nullable();
        });

        Schema::create('backup_db', function (Blueprint $table) {
            $table->char('id_backup', 36)->primary();
            $table->dateTime('date_time');
            $table->text('folder')->nullable();
            $table->text('nama_file')->nullable();
            $table->text('link_file');
            $table->text('uploaded_to')->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        Schema::create('sessions', function (Blueprint $table) {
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
        foreach (['sessions', 'backup_db', 'backup_setting', 'sistem_setting', 'hosting', 'user_activity', 'user'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
