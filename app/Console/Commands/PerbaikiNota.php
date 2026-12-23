<?php

namespace App\Console\Commands;

use App\Support\Nota;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Mengoreksi total nota sesuai kolom Saran Total di daftar nota:periksa.
 * Tanpa --tulis hanya menampilkan rencananya.
 */
class PerbaikiNota extends Command
{
    protected $signature = 'nota:perbaiki
        {--tulis : Simpan perubahan ke database}
        {--batalkan= : Kembalikan total lama dari file cadangan}';

    protected $description = 'Koreksi total nota sesuai Saran Total dari nota:periksa (pratinjau, kecuali diberi --tulis)';

    public function handle(): int
    {
        $batal = $this->option('batalkan');
        $file = $batal ?: storage_path('app/private/nota-tidak-cocok.csv');
        if (! is_file($file)) {
            $this->error("File $file tidak ditemukan.".($batal ? '' : ' Jalankan php artisan nota:periksa dulu.'));

            return self::FAILURE;
        }

        return DB::transaction(function () use ($file, $batal) {
            [$rencana, $lewat] = $batal ? $this->rencanaBatal($file) : $this->rencanaKoreksi($file);

            foreach ($lewat as $pesan) {
                $this->warn($pesan);
            }
            if ($rencana === []) {
                $this->info('Tidak ada nota yang perlu diubah.');

                return self::SUCCESS;
            }

            $this->table(['No Nota', 'Total Sekarang', 'Total Baru'], array_map(fn ($r) => [$r['no_nota'], uang($r['lama']), uang($r['baru'])], $rencana));
            $jumlah = count($rencana).' nota, selisih seluruhnya '.uang(array_sum(array_column($rencana, 'baru')) - array_sum(array_column($rencana, 'lama')));

            if (! $this->option('tulis')) {
                $this->info("Pratinjau: $jumlah. Belum ada yang diubah. Tambahkan --tulis untuk menyimpan.");

                return self::SUCCESS;
            }

            if (! $batal && ! $this->simpanCadangan($rencana)) {
                $this->error('Cadangan gagal disimpan, jadi tidak ada yang diubah.');

                return self::FAILURE;
            }
            foreach ($rencana as $r) {
                DB::table('penjualan')->where('id_penjualan', $r['id'])->update(['total' => $r['baru']]);
            }
            $this->info("Tersimpan: $jumlah.");

            return self::SUCCESS;
        });
    }

    /** Hanya nota yang nilainya masih sama persis dengan yang ada di daftar. */
    private function rencanaKoreksi(string $file): array
    {
        $rencana = $lewat = [];
        foreach ($this->baca($file) as $b) {
            if (($b['Saran Total'] ?? '') === '') {
                continue;
            }
            $nota = DB::table('penjualan')->where('no_nota', $b['No Nota'])->where('status_data', 'Aktif')
                ->select('penjualan.*')->selectSub(Nota::isi(), 'isi')->lockForUpdate()->get();
            $r = $nota->first();

            if ($nota->count() !== 1) {
                $lewat[] = "Nota {$b['No Nota']} dilewati: ditemukan {$nota->count()} nota dengan nomor ini.";
            } elseif ((int) $r->total === (int) $b['Saran Total'] && (int) $r->isi === (int) $b['Jumlah Barang']) {
                $lewat[] = "Nota {$b['No Nota']} dilewati: totalnya sudah benar.";
            } elseif ([(int) $r->total, (int) $r->isi, (int) $r->ongkir] !== [(int) $b['Total Tersimpan'], (int) $b['Jumlah Barang'], (int) $b['Ongkir']]
                || Nota::saranTotal($r) !== (int) $b['Saran Total']) {
                $lewat[] = "Nota {$b['No Nota']} dilewati: nilainya sudah berubah sejak daftar dibuat.";
            } else {
                $rencana[] = ['id' => $r->id_penjualan, 'no_nota' => $r->no_nota, 'lama' => (int) $r->total, 'baru' => (int) $b['Saran Total']];
            }
        }

        return [$rencana, $lewat];
    }

    /** Hanya nota yang totalnya belum berubah lagi sejak dikoreksi. */
    private function rencanaBatal(string $file): array
    {
        $rencana = $lewat = [];
        foreach ($this->baca($file) as $b) {
            $r = DB::table('penjualan')->where('id_penjualan', $b['id'] ?? 0)->lockForUpdate()->first();
            if (! $r || $r->no_nota !== $b['no_nota'] || (int) $r->total !== (int) $b['baru']) {
                $lewat[] = 'Nota '.($b['no_nota'] ?? '?').' dilewati: totalnya sudah berubah sejak dikoreksi.';
            } else {
                $rencana[] = ['id' => $r->id_penjualan, 'no_nota' => $r->no_nota, 'lama' => (int) $r->total, 'baru' => (int) $b['lama']];
            }
        }

        return [$rencana, $lewat];
    }

    private function simpanCadangan(array $rencana): bool
    {
        $file = storage_path('app/private/cadangan-total-nota-'.now()->format('Ymd-His-u').'.csv');
        $isi = implode("\n", array_map(fn ($b) => implode(';', $b), [array_keys($rencana[0]), ...$rencana]))."\n";
        if (@file_put_contents($file, $isi) !== strlen($isi)) {
            return false;
        }
        $this->info("Total lama dicadangkan ke: $file");
        $this->line("Untuk membatalkan: php artisan nota:perbaiki --batalkan=$file --tulis");

        return true;
    }

    /** @return list<array<string, string>> */
    private function baca(string $file): array
    {
        $f = fopen($file, 'r');
        if (fread($f, 3) !== "\u{FEFF}") {
            rewind($f);
        }
        $judul = fgetcsv($f, null, ';', '"', '') ?: [];
        $baris = [];
        while (($b = fgetcsv($f, null, ';', '"', '')) !== false) {
            if (count($b) === count($judul)) {
                $baris[] = array_combine($judul, $b);
            }
        }
        fclose($f);

        return $baris;
    }
}
