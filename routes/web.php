<?php

use App\Http\Controllers\AkunController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route hasil migrasi dari application/config/routes.php (CI3 ci3-andira-fashion).
| URL dipertahankan sama dengan aplikasi lama, termasuk URL bawaan CI3
| "controller/method" yang dipanggil AJAX dan form (mis. barang/barang_simpan).
|--------------------------------------------------------------------------
*/

// ---------- Pengunjung ----------
Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'index']);
    Route::get('login', [LoginController::class, 'index'])->name('login');
    Route::get('login-super', [LoginController::class, 'loginSuper'])->name('login.super');
    Route::post('login/aksi_login', [LoginController::class, 'aksiLogin'])->name('login.aksi');
});

Route::get('maintenance', [MaintenanceController::class, 'index'])->name('maintenance');

// ---------- Sudah login (semua level) ----------
Route::middleware(['auth', 'maintenance.cek'])->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');
    Route::get('akun/logout', [LoginController::class, 'logout'])->name('logout');

    // Auto backup dipanggil AJAX dari header (saat halaman dibuka lalu tiap 5 menit).
    Route::post('backup', [BackupController::class, 'index'])->name('backup');

    Route::get('akun/ganti-password', [AkunController::class, 'gantiPassword']);
    Route::post('akun/ganti_password_update', [AkunController::class, 'gantiPasswordUpdate']);
    Route::get('akun/tentang-software', [AkunController::class, 'tentangSoftware']);

    // ---------- Kelola Produksi ----------
    Route::middleware('level:Owner,Admin')->prefix('produksi')->controller(ProduksiController::class)->group(function () {
        Route::redirect('/', '/home');

        Route::get('kain', 'kain');
        Route::post('kain_tampil', 'kainTampil');
        Route::get('kain/input', 'kainInput');
        Route::post('kain_simpan', 'kainSimpan');
        Route::get('kain/edit/{id}', 'kainEdit');
        Route::post('kain_update/{id}', 'kainUpdate');
        Route::post('kain_hapus/{id}', 'kainHapus');
        Route::post('kain_hapus_ajax', 'kainHapusAjax');

        foreach (['pemotong', 'penjahit'] as $jenis) {
            Route::get($jenis, 'pekerja')->defaults('jenis', $jenis);
            Route::get("$jenis/input", 'pekerjaInput')->defaults('jenis', $jenis);
            Route::post("{$jenis}_simpan", 'pekerjaSimpan')->defaults('jenis', $jenis);
            Route::get("$jenis/edit/{id}", 'pekerjaEdit')->defaults('jenis', $jenis);
            Route::post("{$jenis}_update/{id}", 'pekerjaUpdate')->defaults('jenis', $jenis);
            Route::get("{$jenis}_hapus/{id}", 'pekerjaHapus')->defaults('jenis', $jenis);
        }

        Route::get('produksi', 'produksi');
        Route::post('show_kain', 'showKain');
        Route::post('produksi_simpan', 'produksiSimpan');
        Route::get('daftar-produksi', 'daftarProduksi');
        Route::get('daftar_produksi', 'daftarProduksi');
        Route::post('produksi_tampil', 'produksiTampil');
        Route::post('produksi_selesai_produksi/{id}', 'produksiSelesai');
        Route::post('produksi_hapus_produksi/{id}', 'produksiHapus');
        Route::post('produksi_hapus_produksi_ajax', 'produksiHapusAjax');

        Route::get('produksi/tambah-penjahit/{id}', 'tambahPenjahit');
        Route::post('produksi_simpan_tambah_penjahit/{id}', 'simpanTambahPenjahit');
        Route::get('produksi_hapus_produksi_penjahit/{idDetail}/{id}', 'hapusProduksiPenjahit');
        Route::get('produksi/setor-barang/{idDetail}/{id}', 'setorBarang');
        Route::post('produksi_simpan_tambah_setoran/{idDetail}/{id}', 'simpanTambahSetoran');
        Route::get('produksi_hapus_setoran/{idSetor}/{idDetail}/{id}', 'hapusSetoran');
        Route::get('produksi/lihat-produksi/{id}', 'lihatProduksi');
        Route::get('produksi_lihat_produksi/{id}', 'lihatProduksi');

        Route::get('laporan-produksi', 'laporan');
        Route::post('laporan_produksi_tampil', 'laporanTampil');
    });

    // ---------- Kelola Pembelian ----------
    Route::middleware('level:Owner,Gudang')->prefix('pembelian')->controller(PembelianController::class)->group(function () {
        Route::redirect('/', '/home');

        Route::get('toko', 'toko');
        Route::get('toko/input', 'tokoInput');
        Route::post('toko_simpan', 'tokoSimpan');
        Route::get('toko/edit/{id}', 'tokoEdit');
        Route::post('toko_update/{id}', 'tokoUpdate');
        Route::get('toko_hapus/{id}', 'tokoHapus');

        Route::get('pembelian', 'pembelian');
        Route::get('pembelian/input', 'pembelianInput');
        Route::post('pembelian_simpan', 'pembelianSimpan');
        Route::get('pembelian/edit/{id}', 'pembelianEdit');
        Route::post('pembelian_update/{id}', 'pembelianUpdate');
        Route::get('pembelian_hapus/{id}', 'pembelianHapus');

        Route::get('laporan-pembelian', 'laporan');
        Route::post('laporan_pembelian_tampil', 'laporanTampil');
    });

    // ---------- Kelola Data Barang ----------
    Route::prefix('barang')->controller(BarangController::class)->group(function () {
        // Admin hanya melihat daftar barang dan stok (sesuai menunya)
        Route::middleware('level:Owner,Gudang,Admin')->group(function () {
            Route::redirect('/', '/home');
            Route::get('barang', 'barang');
            Route::post('barang_tampil', 'barangTampil');
            Route::get('stok-barang', 'stok');
            Route::post('stok_tampil', 'stokTampil');
            Route::get('laporan-stok', 'laporanStok');
            Route::post('laporan_stok_tampil', 'laporanStokTampil');
        });

        Route::middleware('level:Owner,Gudang')->group(function () {
            Route::get('barang/input', 'barangInput');
            Route::post('barang_simpan', 'barangSimpan');
            Route::get('barang/lihat/{id}', 'barangLihat');
            Route::get('barang/edit/{id}', 'barangEdit');
            Route::post('barang_update/{id}', 'barangUpdate');
            Route::post('barang_hapus/{id}', 'barangHapus');
            Route::post('barang_hapus_ajax', 'barangHapusAjax');

            foreach (['masuk', 'keluar'] as $jenis) {
                Route::get("barang-$jenis", 'mutasi')->defaults('jenis', $jenis);
                Route::post("barang_{$jenis}_tampil", 'mutasiTampil')->defaults('jenis', $jenis);
                Route::get("barang-$jenis/input/{id}", 'mutasiInput')->defaults('jenis', $jenis);
                Route::get("barang_{$jenis}_input/{id}", 'mutasiInput')->defaults('jenis', $jenis);
                Route::post("barang_{$jenis}_simpan", 'mutasiSimpan')->defaults('jenis', $jenis);
                Route::post("barang_{$jenis}_hapus/{id}", 'mutasiHapus')->defaults('jenis', $jenis);
            }
        });
    });

    // ---------- Kelola Penjualan ----------
    Route::middleware('level:Owner,Admin')->prefix('penjualan')->controller(PenjualanController::class)->group(function () {
        Route::redirect('/', '/home');

        Route::get('pelanggan', 'pelanggan');
        Route::post('pelanggan_tampil', 'pelangganTampil');
        Route::get('pelanggan/input', 'pelangganInput');
        Route::post('tampil_kota', 'tampilKota');
        Route::post('pelanggan_simpan', 'pelangganSimpan');
        Route::get('pelanggan/edit/{id}', 'pelangganEdit');
        Route::post('pelanggan_update/{id}', 'pelangganUpdate');
        Route::post('pelanggan_hapus/{id}', 'pelangganHapus');
        Route::get('pelanggan_cari', 'pelangganCari');
        Route::get('barang_cari', 'barangCari');

        Route::get('penjualan', 'penjualan');
        Route::post('show_kode_penjualan', 'showKodePenjualan');
        Route::post('show_pelanggan_id', 'showPelangganId');
        Route::post('penjualan_buat_nota', 'buatNota');
        Route::get('penjualan_tambah_barang/{id}', 'tambahBarang');
        Route::post('penjualan_show_barang_id', 'showBarangId');
        Route::post('penjualan_show_harga_barang', 'showHargaBarang');
        Route::post('penjualan_simpan_tambah_barang', 'simpanTambahBarang');
        Route::get('penjualan_hapus_barang_keranjang/{idDjual}/{id}', 'hapusBarangKeranjang');
        Route::post('simpan-penjualan/{id}', 'simpanPenjualan');

        Route::get('daftar-penjualan', 'daftarPenjualan');
        Route::get('daftar_penjualan', 'daftarPenjualan');
        Route::post('penjualan_tampil', 'tampil')->defaults('jenis', 'Penjualan');
        Route::post('purchase_order_tampil', 'tampil')->defaults('jenis', 'Purchase Order');
        Route::get('get-data-nota', 'getDataNota');
        Route::post('simpan-pembayaran', 'simpanPembayaran');
        Route::post('penjualan_update_alamat', 'updateAlamat');
        Route::match(['get', 'post'], 'penjualan_hapus_nota/{id}', 'hapusNota');

        Route::get('penjualan_update_kirim/{id}', 'updateKirim');
        Route::post('penjualan_simpan_pengiriman/{id}', 'simpanPengiriman');
        Route::get('penjualan_lihat_nota/{id}', 'lihatNota');
        Route::get('penjualan_cetak_nota/{id}', 'cetakNota');
        Route::get('penjualan_invoice/{id}', 'invoice');

        Route::get('laporan-penjualan', 'laporan');
        Route::post('laporan_penjualan_tampil', 'laporanTampil');
    });

    // ---------- Area Superadmin ----------
    Route::middleware('level:Superadmin')->controller(SettingController::class)->group(function () {
        Route::get('setting/langganan', 'langganan');
        Route::post('setting/langganan_tampil', 'langgananTampil');
        Route::post('setting/langganan_renew', 'langgananRenew');

        Route::get('setting/setting-backup', 'backup');
        Route::post('setting/setting_backup_tampil', 'backupTampil');
        Route::post('setting/setting_backup_on', 'backupOn');
        Route::post('setting/setting_backup_off', 'backupOff');

        Route::get('setting/setting-maintenance', 'maintenance');
        Route::post('setting/setting_maintenance_tampil', 'maintenanceTampil');
        Route::post('setting/setting_maintenance_on', 'maintenanceOn');
        Route::post('setting/setting_maintenance_off', 'maintenanceOff');
    });
});
