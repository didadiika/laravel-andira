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

> Seeder hanya mengisi database kosong. Kalau tabelnya sudah berisi data, seeder dilewati.

### Memakai database CI3 yang sudah ada

Backup dulu, arahkan `.env` ke database lama, lalu jalankan (tanpa `--seed`):

```bash
mysqldump -uUSER -p --routines --triggers NAMA_DB_LAMA > backup-db-lama.sql
php artisan migrate --force
```

Tabel yang sudah ada dilewati, tabel yang kurang dibuat, lalu tabel lama diubah ke InnoDB dan utf8mb4 tanpa
mengubah isinya. Kalau ada kolom yang kurang, migrate berhenti dan menyebutkan nama kolomnya.
`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `migrate:rollback`, dan `db:wipe` ditolak agar data tidak terhapus.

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
