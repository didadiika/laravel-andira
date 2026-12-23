<?php

namespace App\Http\Controllers;

use App\Support\DataTable;
use App\Support\Langganan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Migrasi controller Setting CI3 (menu Superadmin): langganan, backup, mode perawatan. */
class SettingController extends Controller
{
    /* ============================== LANGGANAN ============================== */

    public function langganan()
    {
        return view('superadmin.setting.langganan');
    }

    public function langgananTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('hosting'),
            ['provider', 'email', fn ($q, $c) => $q->where('masa_berlaku', 'like', '%'.substr($c, 6, 4).'-'.substr($c, 3, 2).'-'.substr($c, 0, 2).'%')],
            [null, 'provider', 'email', 'masa_berlaku', null],
            ['id_hosting', 'asc'],
            fn ($r, $no) => [
                $no,
                e((string) $r->provider),
                e((string) $r->email),
                tgl_db($r->masa_berlaku),
                '<a href="javascript:;" class="btn btn-xs btn-primary item_renew" data="'.e($r->id_hosting).'">Perpanjang 1 Bulan</a>',
            ],
        );
    }

    /** Perpanjang masa berlaku 1 bulan (tanggal 31 -> akhir bulan berikutnya, tidak meloncat bulan). */
    public function langgananRenew(Request $request)
    {
        $h = DB::table('hosting')->where('id_hosting', $request->input('id'))->first();
        if ($h) {
            DB::table('hosting')->where('id_hosting', $h->id_hosting)->update([
                'masa_berlaku' => Carbon::parse($h->masa_berlaku)->addMonthNoOverflow()->toDateString(),
            ]);
            Langganan::lupakanCache();
        }

        return $request->ajax() ? response()->json(['status' => 'ok']) : redirect()->to('setting/langganan');
    }

    /* ============================== BACKUP ============================== */

    public function backup()
    {
        return view('superadmin.setting.setting-backup');
    }

    public function backupTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('backup_setting'),
            ['switch', 'day_backup'],
            [null, 'switch', 'day_backup', null],
            ['id', 'asc'],
            fn ($r, $no) => [
                $no,
                e((string) $r->switch),
                e((string) $r->day_backup),
                $r->switch === 'On'
                    ? '<a href="javascript:;" class="btn btn-xs btn-danger item_off" data="'.e($r->id).'">Matikan</a>'
                    : '<a href="javascript:;" class="btn btn-xs btn-primary item_on" data="'.e($r->id).'">Hidupkan</a>',
            ],
        );
    }

    public function backupOn(Request $request)
    {
        return $this->ubah($request, 'backup_setting', ['switch' => 'On'], 'setting/setting-backup');
    }

    public function backupOff(Request $request)
    {
        return $this->ubah($request, 'backup_setting', ['switch' => 'Off'], 'setting/setting-backup');
    }

    /* ============================== MODE PERAWATAN ============================== */

    public function maintenance()
    {
        return view('superadmin.setting.setting-maintenance');
    }

    public function maintenanceTampil(Request $request)
    {
        return DataTable::make(
            $request,
            DB::table('sistem_setting'),
            ['maintenance'],
            [null, 'maintenance', null],
            ['id', 'asc'],
            fn ($r, $no) => [
                $no,
                e((string) $r->maintenance),
                $r->maintenance === 'On'
                    ? '<a href="javascript:;" class="btn btn-xs btn-primary item_off" data="'.e($r->id).'">Masuk Mode Normal</a>'
                    : '<a href="javascript:;" class="btn btn-xs btn-warning item_on" data="'.e($r->id).'">Masuk Mode Maintenance</a>',
            ],
        );
    }

    public function maintenanceOn(Request $request)
    {
        return $this->ubah($request, 'sistem_setting', ['maintenance' => 'On'], 'setting/setting-maintenance');
    }

    public function maintenanceOff(Request $request)
    {
        return $this->ubah($request, 'sistem_setting', ['maintenance' => 'Off'], 'setting/setting-maintenance');
    }

    private function ubah(Request $request, string $tabel, array $data, string $kembali)
    {
        DB::table($tabel)->where('id', $request->input('id'))->update($data);
        Langganan::lupakanCache();

        return $request->ajax() ? response()->json(['status' => 'ok']) : redirect()->to($kembali);
    }
}
