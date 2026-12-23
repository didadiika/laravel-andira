<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Pengganti pola make_datatables()/get_filtered_data()/get_all_data() di model CI3.
 * Format request/response mengikuti DataTables server-side.
 */
class DataTable
{
    /**
     * @param  array<int, string|Closure>  $kolomCari  kolom yang dicari (LIKE), atau Closure($q, $cari) untuk kondisi khusus
     * @param  array<int, ?string>  $kolomUrut  index kolom tabel => kolom DB (null = tidak bisa diurutkan)
     * @param  array<int, string>  $urutDefault  [kolom, arah] atau [kolom, arah, kolom2, arah2]
     * @param  Closure(object $baris, int $no): array  $baris  pembentuk satu baris tabel
     */
    public static function make(
        Request $request,
        EloquentBuilder|QueryBuilder $query,
        array $kolomCari,
        array $kolomUrut,
        array $urutDefault,
        Closure $baris,
    ): JsonResponse {
        $total = (clone $query)->count();

        $cari = trim((string) data_get($request->input('search'), 'value', ''));
        if ($cari !== '' && $kolomCari) {
            $query->where(function ($q) use ($kolomCari, $cari) {
                foreach ($kolomCari as $kolom) {
                    if ($kolom instanceof Closure) {
                        $q->orWhere(fn ($sub) => $kolom($sub, $cari));
                    } else {
                        $q->orWhere($kolom, 'like', '%'.$cari.'%');
                    }
                }
            });
        }

        $terfilter = (clone $query)->count();

        $order = $request->input('order.0');
        $kolom = is_array($order) ? ($kolomUrut[(int) ($order['column'] ?? -1)] ?? null) : null;
        if ($kolom) {
            $arah = strtolower((string) ($order['dir'] ?? 'asc')) === 'desc' ? 'desc' : 'asc';
            // Kolom berupa ekspresi SQL (diawali "(") diurutkan dengan orderByRaw
            str_starts_with($kolom, '(') ? $query->orderByRaw($kolom.' '.$arah) : $query->orderBy($kolom, $arah);
        } else {
            $query->orderBy($urutDefault[0], $urutDefault[1] ?? 'asc');
            if (isset($urutDefault[2])) {
                $query->orderBy($urutDefault[2], $urutDefault[3] ?? 'asc');
            }
        }

        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        if ($length !== -1) {
            $query->skip($start)->take($length > 0 ? $length : 10);
        }

        $data = [];
        $no = $start + 1;
        foreach ($query->get() as $r) {
            $data[] = $baris($r, $no++);
        }

        return response()->json([
            'draw' => (int) $request->input('draw', 0),
            'recordsTotal' => $total,
            'recordsFiltered' => $terfilter,
            'data' => $data,
        ]);
    }

    /** Atribut HTML aman dari array ['nama' => 'Budi'] -> nama="Budi". */
    public static function attr(array $attr): string
    {
        return collect($attr)->map(fn ($v, $k) => $k.'="'.e((string) $v).'"')->implode(' ');
    }
}
