# Andira Fashion (Laravel 13)

Aplikasi produksi, pembelian, stok barang dan penjualan Andira Fashion.
Hasil migrasi dari proyek CodeIgniter 3 `ci3-andira-fashion`; URL dan tampilannya dipertahankan.

## Kebutuhan

- PHP 8.3 atau lebih baru (`pdo_mysql`, `gd`, `fileinfo`, `zip`)
- MySQL 5.7+ / MariaDB
- Composer 2

## Pemasangan

```bash
composer install
copy .env.example .env      # Linux/Mac: cp .env.example .env
php artisan key:generate
```

Buat database `laravel-andira` (utf8mb4), lalu:

```bash
php artisan migrate --seed
```

`--seed` mengisi data dari `database/data/klien_andira.sql` bila file itu ada. File tersebut dan foto di
`public/upload` berisi data klien sehingga **tidak ikut ke Git**; salin manual ke komputer/server lain.
Untuk membuat ulang dump dari database CI3 (opsi `--skip-tz-utc` wajib agar jam tidak bergeser):

```bash
mysqldump -uroot --no-create-info --skip-tz-utc --compact --complete-insert --default-character-set=utf8mb4 ci3_andira_fashion > database/data/klien_andira.sql
```

> Menjalankan seeder lagi akan mengosongkan lalu mengisi ulang tabel dari dump.

Arahkan document root web server ke folder `public`.

## Hak akses

| Level | Menu |
| --- | --- |
| Owner | Semua menu |
| Admin | Produksi, Barang (lihat daftar & stok), Penjualan |
| Gudang | Pembelian, Barang |
| Superadmin | Langganan, backup, mode perawatan (`/login-super`) |

## Struktur

- `app/Http/Controllers`: Produksi, Pembelian, Barang, Penjualan, Akun, Setting, Backup
- `app/Support`: helper CI3 (`helpers.php`), `DataTable`, `Stok`, `KodeAuto`, `Langganan`, `DbBackup`
- `resources/views/admin`: halaman per modul

## Tes

```bash
php artisan test
```

Tes memakai SQLite di memori, tidak menyentuh database MySQL.
