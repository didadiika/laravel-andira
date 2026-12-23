<?php

namespace App\Console\Commands;

use App\Support\Nota;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/** Hanya membaca database; tidak ada nota yang diubah. */
class PeriksaNota extends Command
{
    protected $signature = 'nota:periksa';

    protected $description = 'Daftar nota yang totalnya tidak cocok dengan isi barang dan ongkirnya (hanya baca)';

    public function handle(): int
    {
        $baris = DB::table('penjualan')->leftJoin('pelanggan', 'penjualan.id_pelanggan', '=', 'pelanggan.id_plg')
            ->where('penjualan.status_data', 'Aktif')
            ->select('penjualan.*', 'pelanggan.nama')->selectSub(Nota::isi(), 'isi')
            ->selectSub(DB::table('pembayaran')->whereColumn('pembayaran.id_penjualan', 'penjualan.id_penjualan')->selectRaw('sum(nominal)'), 'dibayar')
            ->orderBy('penjualan.tanggal')->orderBy('penjualan.no_nota')->get()
            ->filter(fn ($r) => Nota::nilaiBarang($r) !== (int) $r->isi)
            ->map(fn ($r) => [
                $r->no_nota, tgl_db($r->tanggal), trim($r->nama.' - '.$r->nama_pelanggan, ' -'), $r->status,
                (int) $r->total, (int) $r->isi, (int) $r->ongkir, (int) $r->total - (int) $r->isi, (int) $r->dibayar,
                ...$this->saran($r),
            ])->values();

        if ($baris->isEmpty()) {
            $this->info('Semua total nota cocok.');

            return self::SUCCESS;
        }

        $judul = ['No Nota', 'Tanggal', 'Pelanggan', 'Status', 'Total Tersimpan', 'Jumlah Barang', 'Ongkir', 'Selisih', 'Sudah Dibayar', 'Saran Total', 'Keterangan'];
        $this->table(array_slice($judul, 0, 10), $baris->map(fn ($b) => array_slice($b, 0, 10))->all());

        // Pemisah titik koma dan BOM agar langsung rapi di Excel berbahasa Indonesia.
        $file = storage_path('app/private/nota-tidak-cocok.csv');
        $f = fopen($file, 'w');
        fwrite($f, "\u{FEFF}");
        foreach ([$judul, ...$baris] as $b) {
            fputcsv($f, $b, ';', '"', '');
        }
        fclose($f);
        $this->info($baris->count()." nota tidak cocok. Daftar lengkap: $file");

        return self::SUCCESS;
    }

    /**
     * Form Update Resi di aplikasi CI3 mengurangi total sebesar ongkir setiap kali disimpan,
     * jadi kekurangan yang persis kelipatan ongkir berarti total aslinya adalah jumlah barang.
     *
     * @return array{int|string, string}
     */
    private function saran(object $r): array
    {
        $kurang = (int) $r->isi - (int) $r->total;
        $kali = $r->ongkir > 0 ? $kurang / $r->ongkir : 0;

        if (! in_array($kali, [1, 2, 3], false) || $kurang <= 0) {
            return ['', 'Perlu dicek manual, penyebab selisih tidak bisa dipastikan dari data'];
        }
        $ket = "Total terpotong ongkir {$kali}x oleh Update Resi di aplikasi lama";
        if ($r->status === 'Selesai' && (int) $r->dibayar < (int) $r->isi + (int) $r->ongkir) {
            $ket .= '. Pembayaran tercatat kurang '.uang((int) $r->isi + (int) $r->ongkir - (int) $r->dibayar).' dari barang + ongkir';
        }

        return [(int) $r->isi, $ket];
    }
}
