<?php

namespace App\Http\Controllers;

use App\Support\DbBackup;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Auto backup database (migrasi controller Backup CI3).
 * Dipanggil AJAX POST /backup dari header halaman (saat dibuka lalu tiap 5 menit).
 *
 * Aturan sama seperti CI3, bila backup_setting.switch = 'On':
 *  - per hari disimpan 2 file: backup pertama hari itu (tetap) + backup terakhir (diganti terus)
 *  - backup lebih tua dari day_backup hari dihapus
 * Perbedaan: file disimpan di storage/app/backup-auto-db/{Y-m-d} (TIDAK bisa diakses dari web),
 * dan dibatasi paling cepat 1x tiap 4 menit agar banyak tab terbuka tidak membebani server.
 */
class BackupController extends Controller
{
    private const JEDA_DETIK = 240;

    public function index()
    {
        $setting = DB::table('backup_setting')->orderByDesc('id')->first();
        if (! $setting || $setting->switch !== 'On') {
            return response()->json(['status' => 'off']);
        }

        // Satu proses backup dalam satu waktu + jeda minimal antar backup
        $kunci = Cache::lock('auto-backup-db', 300);
        if (! $kunci->get()) {
            return response()->json(['status' => 'sedang-berjalan']);
        }

        try {
            if (Cache::has('auto-backup-db:terakhir')) {
                return response()->json(['status' => 'dilewati']);
            }

            $hariIni = date('Y-m-d');
            $hariIniList = DB::table('backup_db')->whereRaw('DATE(date_time) = ?', [$hariIni])->orderBy('date_time')->get();

            // Sudah ada 2 backup hari ini: hapus semua kecuali yang pertama, lalu buat yang baru
            if ($hariIniList->count() > 1) {
                foreach ($hariIniList->slice(1) as $r) {
                    $this->hapusBackup($r);
                }
            }
            $this->buatBackup($hariIni);

            // Hapus backup yang lebih tua dari batas hari
            $batas = date('Y-m-d H:i:s', time() - ((int) $setting->day_backup * 86400));
            foreach (DB::table('backup_db')->where('date_time', '<', $batas)->get() as $r) {
                $this->hapusBackup($r);
            }

            Cache::put('auto-backup-db:terakhir', now()->toDateTimeString(), self::JEDA_DETIK);

            return response()->json(['status' => 'ok']);
        } finally {
            $kunci->release();
        }
    }

    private function buatBackup(string $tanggal): void
    {
        $folder = storage_path('app/backup-auto-db/'.$tanggal);
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }
        $nama = 'backup-'.date('ymdHis').'-db.zip';
        DbBackup::buat($folder.DIRECTORY_SEPARATOR.$nama);

        DB::table('backup_db')->insert([
            'id_backup' => id_primary(),
            'date_time' => now(),
            'folder' => $folder,
            'nama_file' => $nama,
            'link_file' => $folder.DIRECTORY_SEPARATOR.$nama,
        ]);
    }

    private function hapusBackup(object $r): void
    {
        if ($r->link_file && is_file($r->link_file)) {
            @unlink($r->link_file);
        }
        if ($r->folder && is_dir($r->folder) && count(glob($r->folder.'/*') ?: []) === 0) {
            @rmdir($r->folder);
        }
        DB::table('backup_db')->where('id_backup', $r->id_backup)->delete();
    }
}
