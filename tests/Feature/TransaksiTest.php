<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Alur stok, nota penjualan, pembayaran dan produksi. */
class TransaksiTest extends TestCase
{
    use RefreshDatabase;

    private int $brg;

    private int $plg;

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('sistem_setting')->insert(['maintenance' => 'Off']);
        $this->actingAs(User::factory()->create());
        $this->brg = DB::table('barang')->insertGetId(['kode_barang' => 'B1', 'nama_barang' => 'Celana', 'berat' => 200, 'keterangan' => '', 'foto' => 'default.jpg']);
        $this->plg = DB::table('pelanggan')->insertGetId(['no' => '1', 'nama' => 'Budi', 'alamat' => 'Jl', 'id_kota' => '', 'kota' => 'Kudus', 'no_hp' => '08']);
        $this->post('barang/barang_masuk_simpan', ['id_brg' => $this->brg, 'tanggal' => '01-12-2026', 'jumlah' => '1.000'])->assertRedirect();
    }

    private function sisa(): int
    {
        return (int) DB::table('stok_brg')->where('id_brg', $this->brg)->value('sisa');
    }

    private function nota(): int
    {
        $this->post('penjualan/penjualan_buat_nota', ['id_pelanggan' => $this->plg, 'tanggal' => '02-12-2026', 'no_nota' => '26120200001', 'nama' => 'Budi', 'alamat' => 'Jl', 'ekspedisi' => 'JNE'])->assertRedirect();

        return (int) DB::table('penjualan')->max('id_penjualan');
    }

    private function isi(int $id, string $jumlah, string $harga = '10.000'): void
    {
        $this->post('penjualan/penjualan_simpan_tambah_barang', ['id_penjualan' => $id, 'id_barang' => $this->brg, 'jumlah' => $jumlah, 'jual' => $harga])->assertRedirect();
    }

    public function test_stok_masuk_keluar_dan_hapus(): void
    {
        $this->assertSame(1000, $this->sisa());
        $this->post('barang/barang_keluar_simpan', ['id_brg' => $this->brg, 'tanggal' => '02-12-2026', 'jumlah' => '300']);
        $this->assertSame(700, $this->sisa());
        $this->post('barang/barang_keluar_hapus/'.DB::table('keluar_brg')->value('id_keluar'));
        $this->assertSame(1000, $this->sisa());
        // Menghapus dua kali tidak boleh mengubah stok lagi
        $this->post('barang/barang_masuk_hapus/'.DB::table('masuk_brg')->value('id_masuk'));
        $this->post('barang/barang_masuk_hapus/1');
        $this->assertSame(0, $this->sisa());
    }

    public function test_isi_nota_menggabungkan_harga_sama_dan_hapus_nota_mengembalikan_stok(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        $this->isi($id, '5');
        $this->isi($id, '2', '9.000');
        $this->assertSame(2, DB::table('d_penjualan')->count());
        $this->assertSame(168000, (int) DB::table('penjualan')->value('total'));
        $this->assertSame(983, $this->sisa());

        $this->post("penjualan/penjualan_hapus_nota/$id")->assertRedirect();
        $this->assertSame(1000, $this->sisa());
        $this->assertSame(0, DB::table('penjualan')->count() + DB::table('d_penjualan')->count());
    }

    public function test_pembayaran_sampai_lunas_dan_update_resi_tidak_mengubah_total(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        $this->post('penjualan/simpan-penjualan/'.enkripsi_url($id), ['tanggal' => '02-12-2026', 'jenis_penjualan' => 'Penjualan', 'total_s' => '100.000', 'ongkir' => '20.000', 'metode_bayar' => 'BCA', 'bayar' => '50.000', 'jenis_bayar' => 'Tempo', 'jatuh_tempo' => '30/12/2026']);
        $this->assertDatabaseHas('penjualan', ['total' => 100000, 'ongkir' => 20000, 'status' => 'Belum Selesai', 'jatuh_tempo' => '2026-12-30']);
        $this->get('penjualan/penjualan_invoice/'.enkripsi_url($id))->assertSee('Batas Pembayaran (30-12-2026)')->assertDontSee('LUNAS');

        foreach ([1, 2] as $ulang) {
            $this->post("penjualan/penjualan_simpan_pengiriman/$id", ['total' => '80.000', 'alamat' => 'Jl', 'ekspedisi' => 'JNE', 'no_resi' => 'R1', 'status_kirim' => 'Dikirim']);
        }
        $this->assertDatabaseHas('penjualan', ['total' => 100000, 'no_resi' => 'R1']);

        $sisa = json_decode($this->get("penjualan/get-data-nota?id_penjualan=$id")->getContent());
        $this->assertSame(70000, $sisa->kurang_bayar);
        $this->post('penjualan/simpan-pembayaran', ['id_bayar' => $id, 'tanggal_bayar' => '03-12-2026', 'bayar' => '70.000', 'metode_bayar' => 'Cash', 'sisa' => '0']);
        $this->assertDatabaseHas('penjualan', ['status' => 'Selesai']);
        $this->get('penjualan/penjualan_invoice/'.enkripsi_url($id))->assertSee('LUNAS')->assertDontSee('BELUM LUNAS');
    }

    public function test_nota_lama_tanpa_jatuh_tempo_yang_belum_lunas(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        DB::table('penjualan')->where('id_penjualan', $id)->update(['status' => 'Belum Selesai', 'jatuh_tempo' => null]);
        $this->get('penjualan/penjualan_invoice/'.enkripsi_url($id))->assertSee('BELUM LUNAS');
    }

    public function test_dibayar_sebagian_wajib_mengisi_jatuh_tempo(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        $this->post('penjualan/simpan-penjualan/'.enkripsi_url($id), ['tanggal' => '02-12-2026', 'total_s' => '100.000', 'ongkir' => '0', 'metode_bayar' => 'Cash', 'bayar' => '50.000', 'jenis_bayar' => 'Tempo'])
            ->assertSessionHasErrors('jatuh_tempo');
        $this->assertSame(0, DB::table('pembayaran')->count());
    }

    public function test_ongkir_nota_lama_tidak_dihitung_dua_kali(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        $tagihan = fn () => json_decode($this->get("penjualan/get-data-nota?id_penjualan=$id")->getContent())->kurang_bayar;
        // Nota lama: total sudah termasuk ongkir
        DB::table('penjualan')->where('id_penjualan', $id)->update(['total' => 120000, 'ongkir' => 20000]);
        $this->assertSame(120000, $tagihan());
        DB::table('penjualan')->update(['status' => 'Selesai']);
        $periode = ['tgl1' => 1, 'bln1' => 12, 'thn1' => 2026, 'tgl2' => 31, 'bln2' => 12, 'thn2' => 2026];
        $this->post('penjualan/laporan_penjualan_tampil', $periode)->assertSee('100.000')->assertDontSee('120.000');
        // Nota sekarang: total hanya jumlah barang
        DB::table('penjualan')->where('id_penjualan', $id)->update(['total' => 100000]);
        $this->assertSame(120000, $tagihan());
    }

    public function test_periksa_nota_menemukan_total_yang_terpotong_ongkir(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        DB::table('penjualan')->where('id_penjualan', $id)->update(['total' => 80000, 'ongkir' => 20000]);
        $this->artisan('nota:periksa')->expectsOutputToContain('1 nota tidak cocok')->assertSuccessful();
        $this->assertDatabaseHas('penjualan', ['total' => 80000]);
    }

    public function test_total_dan_status_nota_dihitung_di_server(): void
    {
        $id = $this->nota();
        $this->isi($id, '10');
        // Form disimpan sebelum total termuat: jangan sampai tersimpan total 0 dan Selesai
        $data = ['tanggal' => '02-12-2026', 'total_s' => '', 'ongkir' => '20.000', 'metode_bayar' => 'Cash', 'jenis_bayar' => 'Lunas'];
        $url = 'penjualan/simpan-penjualan/'.enkripsi_url($id);
        $this->post($url, $data + ['bayar' => '20.000'])->assertSessionHasErrors('jatuh_tempo');
        $this->post($url, $data + ['bayar' => '20.000', 'jatuh_tempo' => '30/12/2026'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('penjualan', ['total' => 100000, 'ongkir' => 20000, 'status' => 'Belum Selesai']);

        $this->post('penjualan/simpan-pembayaran', ['id_bayar' => $id, 'tanggal_bayar' => '03-12-2026', 'bayar' => '30.000', 'metode_bayar' => 'Cash', 'sisa' => '']);
        $this->assertDatabaseHas('penjualan', ['status' => 'Belum Selesai']);
    }

    public function test_perbaiki_nota_pratinjau_tulis_dan_batalkan(): void
    {
        $this->app->useStoragePath($dir = sys_get_temp_dir().'/andira-uji-'.uniqid());
        mkdir($dir.'/app/private', 0777, true);
        $id = $this->nota();
        $this->isi($id, '10');
        DB::table('penjualan')->update(['total' => 80000, 'ongkir' => 20000]);
        $this->artisan('nota:periksa')->assertSuccessful()->run();

        $this->artisan('nota:perbaiki')->expectsOutputToContain('Belum ada yang diubah')->assertSuccessful()->run();
        $this->assertDatabaseHas('penjualan', ['total' => 80000]);

        // Nota yang berubah sejak daftar dibuat dilewati
        DB::table('penjualan')->update(['total' => 60000]);
        $this->artisan('nota:perbaiki --tulis')->expectsOutputToContain('nilainya sudah berubah')->assertSuccessful()->run();
        $this->assertDatabaseHas('penjualan', ['total' => 60000]);
        DB::table('penjualan')->update(['total' => 80000]);

        $this->artisan('nota:perbaiki --tulis')->assertSuccessful()->run();
        $this->assertDatabaseHas('penjualan', ['total' => 100000]);
        $this->artisan('nota:perbaiki', ['--batalkan' => glob($dir.'/app/private/cadangan-*.csv')[0], '--tulis' => true])->assertSuccessful()->run();
        $this->assertDatabaseHas('penjualan', ['total' => 80000]);
    }

    public function test_hapus_massal_produksi_mengembalikan_status_kain(): void
    {
        $kain = DB::table('kain')->insertGetId(['jenis_kain' => 'Katun', 'nama_toko' => 'T', 'harga' => 1, 'total_harga' => 1, 'foto' => '', 'keterangan' => '', 'status_bayar' => 'Cash']);
        $this->post('produksi/produksi_simpan', ['tanggal' => '02-12-2026', 'id_kain' => $kain, 'id_pemotong' => 1]);
        $this->assertDatabaseHas('kain', ['status_produksi' => 'Sedang Diproduksi']);
        $this->post('produksi/produksi_hapus_produksi_ajax', ['produksi' => json_encode([(string) DB::table('produksi')->value('id_produksi')])])->assertOk();
        $this->assertDatabaseHas('produksi', ['status_data' => 'Hapus']);
        $this->assertDatabaseHas('kain', ['status_produksi' => 'Baru']);
    }

    public function test_tanggal_tidak_valid_ditolak(): void
    {
        $this->post('barang/barang_masuk_simpan', ['id_brg' => $this->brg, 'tanggal' => 'ngawur', 'jumlah' => '5'])->assertSessionHasErrors('tanggal');
        $this->assertSame(1000, $this->sisa());
    }
}
