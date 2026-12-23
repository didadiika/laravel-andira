<?php

namespace App\Support;

use App\Models\Hosting;
use App\Models\SistemSetting;
use Illuminate\Support\Facades\Cache;

/**
 * Pengganti logika BaseController CI3 (cek masa berlaku hosting)
 * dan cek mode maintenance dari tabel sistem_setting.
 */
class Langganan
{
    /*
     * Kedua cek di bawah dijalankan middleware pada SETIAP request (termasuk AJAX
     * DataTables), jadi hasilnya di-cache. Cache dibuang otomatis saat Superadmin
     * memperpanjang langganan / mengubah mode perawatan (lihat SettingController).
     * Bila tabel diubah langsung lewat phpMyAdmin, perubahan terbaca paling lambat
     * setelah CACHE_MENIT, atau segera dengan `php artisan cache:clear`.
     */
    private const CACHE_MENIT = 10;

    private const KUNCI_MASA = 'langganan:masa_berlaku';

    private const KUNCI_MAINTENANCE = 'langganan:maintenance';

    public static function lupakanCache(): void
    {
        Cache::forget(self::KUNCI_MASA);
        Cache::forget(self::KUNCI_MAINTENANCE);
    }

    /** Tanggal masa berlaku (Y-m-d) dari baris terakhir tabel hosting, atau null. */
    public static function masaBerlaku(): ?string
    {
        // Disimpan sebagai string ('' = tidak ada data) agar null tidak dianggap "belum di-cache".
        $masa = Cache::remember(self::KUNCI_MASA, now()->addMinutes(self::CACHE_MENIT), fn () => (string) (
            Hosting::query()->orderByDesc('id_hosting')->first()?->getRawOriginal('masa_berlaku') ?? ''
        ));

        return $masa === '' ? null : $masa;
    }

    /**
     * Sisa hari langganan.
     * $bulatkanAtas = true  -> ceil  (dipakai BaseController untuk memutus sesi)
     * $bulatkanAtas = false -> floor (dipakai halaman login untuk peringatan)
     */
    public static function sisaHari(bool $bulatkanAtas = true): int
    {
        $masa = strtotime((string) self::masaBerlaku());
        $sisa = ($masa ?: 0) - time();
        $hari = $sisa / 86400;

        return (int) ($bulatkanAtas ? ceil($hari) : floor($hari));
    }

    public static function habis(): bool
    {
        return self::sisaHari(true) <= 0;
    }

    public static function maintenanceAktif(): bool
    {
        $status = Cache::remember(self::KUNCI_MAINTENANCE, now()->addMinutes(self::CACHE_MENIT),
            fn () => (string) SistemSetting::query()->orderByDesc('id')->value('maintenance'));

        return $status === 'On';
    }
}
