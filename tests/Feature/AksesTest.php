<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/** Login, masa berlaku, mode perawatan dan hak akses per level. */
class AksesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->masaBerlaku('2099-01-01');
        DB::table('sistem_setting')->insert(['maintenance' => 'Off']);
    }

    private function masaBerlaku(string $tanggal): void
    {
        DB::table('hosting')->delete();
        DB::table('hosting')->insert(['provider' => 'x', 'email' => 'x', 'masa_berlaku' => $tanggal]);
    }

    private function user(string $level): User
    {
        return User::factory()->create(['level' => $level, 'username' => strtolower($level)]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['home', 'barang/barang', 'penjualan/daftar-penjualan', 'setting/langganan'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->post('penjualan/penjualan_hapus_nota/1')->assertRedirect(route('login'));
    }

    public function test_login_benar_dan_salah(): void
    {
        $user = $this->user('Owner');
        $this->from('login')->post('login/aksi_login', ['username' => 'owner', 'password' => 'salah'])
            ->assertRedirect('login')->assertSessionHas('message', 'Password salah!');
        $this->assertGuest();
        $this->post('login/aksi_login', ['username' => 'owner', 'password' => 'password'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->get('akun/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_masa_berlaku_habis_hanya_superadmin_bisa_login(): void
    {
        $this->masaBerlaku('2020-01-01');
        $this->user('Owner');
        $super = $this->user('Superadmin');
        $this->get('login')->assertOk()->assertSee('sudah habis');
        $this->post('login/aksi_login', ['username' => 'owner', 'password' => 'password']);
        $this->assertGuest();
        $this->post('login/aksi_login', ['username' => 'superadmin', 'password' => 'password'])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($super);
    }

    public function test_perubahan_masa_berlaku_di_database_langsung_berlaku(): void
    {
        $this->masaBerlaku('2020-01-01');
        $this->get('login')->assertSee('sudah habis');
        $this->masaBerlaku('2099-01-01');
        $this->get('login')->assertDontSee('sudah habis');
    }

    /** @return array<string, array{string, array<int, string>, array<int, string>}> */
    public static function hakAkses(): array
    {
        $produksi = ['produksi/kain', 'produksi/daftar-produksi', 'produksi/laporan-produksi'];
        $pembelian = ['pembelian/toko', 'pembelian/pembelian', 'pembelian/laporan-pembelian'];
        $barang = ['barang/barang', 'barang/stok-barang', 'barang/laporan-stok'];
        $kelolaBarang = ['barang/barang/input', 'barang/barang-masuk', 'barang/barang-keluar'];
        $penjualan = ['penjualan/penjualan', 'penjualan/daftar-penjualan', 'penjualan/laporan-penjualan'];
        $setting = ['setting/langganan', 'setting/setting-backup', 'setting/setting-maintenance'];

        return [
            'Owner' => ['Owner', [...$produksi, ...$pembelian, ...$barang, ...$kelolaBarang, ...$penjualan], $setting],
            'Admin' => ['Admin', [...$produksi, ...$barang, ...$penjualan], [...$pembelian, ...$kelolaBarang, ...$setting]],
            'Gudang' => ['Gudang', [...$pembelian, ...$barang, ...$kelolaBarang], [...$produksi, ...$penjualan, ...$setting]],
            'Superadmin' => ['Superadmin', $setting, [...$produksi, ...$pembelian, ...$barang, ...$penjualan]],
        ];
    }

    #[DataProvider('hakAkses')]
    public function test_hak_akses_level(string $level, array $boleh, array $tidak): void
    {
        $this->actingAs($this->user($level));
        foreach (['home', 'akun/ganti-password', 'akun/tentang-software', ...$boleh] as $url) {
            $this->assertSame(200, $this->get($url)->getStatusCode(), "$level seharusnya bisa membuka $url");
        }
        foreach ($tidak as $url) {
            $this->get($url)->assertRedirect(route('home'));
        }
    }

    public function test_mode_perawatan(): void
    {
        DB::table('sistem_setting')->update(['maintenance' => 'On']);
        $this->get('login')->assertRedirect(route('maintenance'));
        $this->get('maintenance')->assertOk()->assertSee('ANDIRA');
        $this->actingAs($this->user('Superadmin'))->get('setting/setting-maintenance')->assertOk();
    }
}
