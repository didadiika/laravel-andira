<?php

namespace App\Support;

use App\Models\Hosting;
use App\Models\SistemSetting;

/**
 * Pengganti logika BaseController CI3 (cek masa berlaku hosting)
 * dan cek mode maintenance dari tabel sistem_setting.
 */
class Langganan
{
    /** Tanggal masa berlaku (Y-m-d) dari baris terakhir tabel hosting, atau null. */
    public static function masaBerlaku(): ?string
    {
        // Dibaca langsung (tabel satu baris) agar perubahan di database langsung berlaku.
        return Hosting::query()->orderByDesc('id_hosting')->first()?->getRawOriginal('masa_berlaku');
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
        return SistemSetting::query()->orderByDesc('id')->value('maintenance') === 'On';
    }
}
