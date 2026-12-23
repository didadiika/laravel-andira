<?php

/*
|--------------------------------------------------------------------------
| Helper global hasil port dari CI3 (uang_helper, tanggal_helper,
| primarykey_helper, ip_helper, library Enkripsi_url).
| Nama fungsi dipertahankan agar view lama mudah dipindahkan.
|--------------------------------------------------------------------------
*/

use Illuminate\Support\Str;

/* ===================== URL "enkripsi" (Enkripsi_url CI3) ===================== */

if (! function_exists('enkripsi_url')) {
    /** Sama persis dengan Enkripsi_url::encode() CI3 (base64 url-safe). */
    function enkripsi_url($value): string|false
    {
        if (! $value) {
            return false;
        }
        $data = base64_encode((string) $value);

        return trim(str_replace(['+', '/', '='], ['-', '_', ''], $data));
    }
}

if (! function_exists('dekripsi_url')) {
    /** Sama persis dengan Enkripsi_url::decode() CI3. */
    function dekripsi_url($value): string|false
    {
        if (! $value) {
            return false;
        }
        $data = str_replace(['-', '_'], ['+', '/'], (string) $value);
        $mod4 = strlen($data) % 4;
        if ($mod4) {
            $data .= substr('====', $mod4);
        }

        return trim((string) base64_decode($data));
    }
}

/* ===================== Primary key ===================== */

if (! function_exists('id_primary')) {
    /** UUID 36 karakter untuk kolom PK char(36), pengganti id_primary() CI3. */
    function id_primary(): string
    {
        return (string) Str::uuid();
    }
}

if (! function_exists('get_client_ip')) {
    function get_client_ip(): string
    {
        return request()->ip() ?? 'UNKNOWN';
    }
}

/* ===================== Uang ===================== */

if (! function_exists('uangRp')) {
    function uangRp($angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('uang')) {
    function uang($angka): string
    {
        $angka = (float) $angka;
        if ($angka < 0) {
            return '('.number_format(abs($angka), 0, ',', '.').')';
        }

        return number_format($angka, 0, ',', '.');
    }
}

if (! function_exists('uangDecimal')) {
    function uangDecimal($angka): string
    {
        $angka = (float) $angka;
        if ($angka < 0) {
            return '('.number_format(abs($angka), 0, ',', '.').')';
        }

        return number_format($angka, 2, ',', '.');
    }
}

if (! function_exists('uangPecah')) {
    /** Buang titik ribuan. Menerima string atau array (mis. harga[]) seperti str_replace di CI3. */
    function uangPecah($uang): string|array
    {
        return is_array($uang)
            ? array_map(fn ($u) => str_replace('.', '', (string) $u), $uang)
            : str_replace('.', '', (string) $uang);
    }
}

if (! function_exists('uangPecahDecimal')) {
    function uangPecahDecimal($uang): string
    {
        return str_replace(',', '.', str_replace('.', '', (string) $uang));
    }
}

if (! function_exists('uangRpBiasa')) {
    function uangRpBiasa($uangRp): string
    {
        $bagian = explode(' ', (string) $uangRp, 2);

        return str_replace('.', '', $bagian[1] ?? $bagian[0]);
    }
}

if (! function_exists('terbilang')) {
    function terbilang($x): string
    {
        $x = (int) $x;
        $angka = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan', 'sepuluh', 'sebelas'];

        if ($x < 12) {
            return ' '.$angka[max($x, 0)];
        } elseif ($x < 20) {
            return terbilang($x - 10).' belas';
        } elseif ($x < 100) {
            return terbilang(intdiv($x, 10)).' puluh'.terbilang($x % 10);
        } elseif ($x < 200) {
            return 'seratus'.terbilang($x - 100);
        } elseif ($x < 1000) {
            return terbilang(intdiv($x, 100)).' ratus'.terbilang($x % 100);
        } elseif ($x < 2000) {
            return 'seribu'.terbilang($x - 1000);
        } elseif ($x < 1000000) {
            return terbilang(intdiv($x, 1000)).' ribu'.terbilang($x % 1000);
        } elseif ($x < 1000000000) {
            return terbilang(intdiv($x, 1000000)).' juta'.terbilang($x % 1000000);
        } elseif ($x < 1000000000000) {
            return terbilang(intdiv($x, 1000000000)).' milyar'.terbilang($x % 1000000000);
        }

        return '';
    }
}

/* ===================== Tanggal ===================== */

if (! function_exists('nama_bulan')) {
    function nama_bulan($bl): string
    {
        $daftar = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        return $daftar[(int) $bl] ?? (string) $bl;
    }
}

if (! function_exists('month_to_bulan')) {
    function month_to_bulan($bl): string
    {
        return nama_bulan($bl);
    }
}

if (! function_exists('tgl_db')) {
    /** Y-m-d -> d-m-Y */
    function tgl_db($tgl): string
    {
        [$thn, $bln, $hr] = array_pad(explode('-', (string) $tgl), 3, '');

        return $hr.'-'.$bln.'-'.$thn;
    }
}

if (! function_exists('tgl_pecah')) {
    /** d-m-Y -> Y-m-d */
    function tgl_pecah($tgl): string
    {
        [$hr, $bln, $thn] = array_pad(explode('-', (string) $tgl), 3, '');

        return $thn.'-'.$bln.'-'.$hr;
    }
}

if (! function_exists('tgl_pecah_miring')) {
    /** d/m/Y -> Y-m-d */
    function tgl_pecah_miring($tgl): string
    {
        [$hr, $bln, $thn] = array_pad(explode('/', (string) $tgl), 3, '');

        return $thn.'-'.$bln.'-'.$hr;
    }
}

if (! function_exists('tgl_indo')) {
    /** Y-m-d -> "d NamaBulan Y" */
    function tgl_indo($tgl): string
    {
        if (empty($tgl)) {
            return '';
        }
        [$th, $bl, $tg] = array_pad(explode('-', substr((string) $tgl, 0, 10)), 3, '');

        return $tg.' '.nama_bulan($bl).' '.$th;
    }
}

if (! function_exists('tgl_indo_time')) {
    /** Y-m-d H:i:s -> "d NamaBulan Y H:i:s" */
    function tgl_indo_time($tgl): string
    {
        [$tanggal, $waktu] = array_pad(explode(' ', (string) $tgl, 2), 2, '');

        return trim(tgl_indo($tanggal).' '.$waktu);
    }
}

if (! function_exists('tgl_indo_time_baru')) {
    /** Y-m-d H:i:s -> d-m-Y */
    function tgl_indo_time_baru($tgl): string
    {
        return tgl_db(explode(' ', (string) $tgl)[0]);
    }
}

if (! function_exists('tglPecah')) {
    /** Y-m-d H:i:s -> d-m-Y */
    function tglPecah($tanggal): string
    {
        return tgl_db(explode(' ', (string) $tanggal)[0]);
    }
}

if (! function_exists('convertTanggal')) {
    /** m/d/Y -> Y-m-d */
    function convertTanggal($tgl): string
    {
        [$b, $t, $th] = array_pad(explode('/', (string) $tgl), 3, '');

        return $th.'-'.$b.'-'.$t;
    }
}

if (! function_exists('tglRange')) {
    /** (Y-m-d, Y-m-d) -> "m/d/Y - m/d/Y" (format daterangepicker) */
    function tglRange($tglmulai, $tglselesai): string
    {
        [$thn, $bln, $tgl] = array_pad(explode('-', (string) $tglmulai), 3, '');
        $tmulai = $bln.'/'.$tgl.'/'.$thn;
        [$thn, $bln, $tgl] = array_pad(explode('-', (string) $tglselesai), 3, '');
        $tselesai = $bln.'/'.$tgl.'/'.$thn;

        return $tmulai.' - '.$tselesai;
    }
}

if (! function_exists('tglEdit')) {
    function tglEdit($tgl, $bln, $thn): string
    {
        $akhir = (int) date('t', mktime(0, 0, 0, (int) $bln, 1, (int) $thn));
        $html = '';
        for ($t = 1; $t <= $akhir; $t++) {
            $sel = ((int) $t === (int) $tgl) ? ' selected' : '';
            $html .= "<option value='{$t}'{$sel}>{$t}</option>";
        }

        return $html;
    }
}

if (! function_exists('blnEdit')) {
    function blnEdit($bln): string
    {
        $html = '';
        for ($b = 1; $b <= 12; $b++) {
            $sel = ($b === (int) $bln) ? ' selected' : '';
            $html .= "<option value='{$b}'{$sel}>".nama_bulan($b).'</option>';
        }

        return $html;
    }
}

if (! function_exists('thnEdit')) {
    function thnEdit($awal, $akhir, $thn): string
    {
        $html = '';
        for ($t = (int) $awal; $t <= (int) $akhir; $t++) {
            $sel = ($t === (int) $thn) ? ' selected' : '';
            $html .= "<option value='{$t}'{$sel}>{$t}</option>";
        }

        return $html;
    }
}

if (! function_exists('getWeeks')) {
    function getWeeks($date, $hari_akhir_pekan): int
    {
        $cut = substr((string) $date, 0, 8);
        $first = strtotime($cut.'00'); // sama seperti CI3
        $elapsed = (strtotime((string) $date) - $first) / 86400;
        $weeks = 1;
        for ($i = 1; $i <= $elapsed; $i++) {
            $day = strtolower(date('l', strtotime($cut.str_pad((string) $i, 2, '0', STR_PAD_LEFT))));
            if ($day === strtolower($hari_akhir_pekan)) {
                $weeks++;
            }
        }

        return $weeks;
    }
}

/* ===================== Kompatibilitas view CI3 ===================== */
/*
 | View modul transaksi dipindahkan dari CI3 nyaris apa adanya agar perilaku
 | JavaScript-nya tidak berubah. Helper di bawah meniru fungsi CI3 yang
 | dipakai view tersebut.
 */

if (! function_exists('base_url')) {
    /** Sama seperti base_url() CI3: base_url() -> "http://host/", base_url('a/b') -> "http://host/a/b". */
    function base_url(string $path = ''): string
    {
        if ($path === '') {
            return rtrim(url('/'), '/').'/';
        }

        // Pertahankan slash di akhir seperti base_url() CI3,
        // karena url() Laravel membuangnya (mis. base_url('invoice/hapus/').id).
        return url($path).(str_ends_with($path, '/') ? '/' : '');
    }
}

if (! function_exists('html_escape')) {
    function html_escape($v): string
    {
        return e((string) $v);
    }
}
