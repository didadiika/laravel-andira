<?php

namespace Tests\Feature;

use App\Support\TabelLama;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;

class MigrasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_yang_sudah_ada_dilewati_dan_datanya_tetap(): void
    {
        DB::table('harga_jenis')->insert(['nama_jenis' => 'Grosir']);

        TabelLama::buat('harga_jenis', function (Blueprint $table) {
            $table->integer('id_jh', true);
            $table->text('nama_jenis');
        });

        $this->assertSame(['Grosir'], DB::table('harga_jenis')->pluck('nama_jenis')->all());
    }

    public function test_tabel_yang_belum_ada_dibuat(): void
    {
        TabelLama::buat('tabel_uji', fn (Blueprint $table) => $table->id());

        $this->assertTrue(Schema::hasTable('tabel_uji'));
    }

    public function test_kolom_yang_kurang_dilaporkan(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('kolom_baru');

        TabelLama::buat('harga_jenis', function (Blueprint $table) {
            $table->integer('id_jh', true);
            $table->text('kolom_baru');
        });
    }
}
