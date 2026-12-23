<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;

abstract class Controller
{
    /** Isian form sebagai string ('' bila tidak dikirim), karena kolom teks lama NOT NULL. */
    protected function teks(Request $request, string $nama): string
    {
        $nilai = $request->input($nama);

        return is_scalar($nilai) ? (string) $nilai : '';
    }

    /** Isian angka berformat ribuan ("1.250.000") menjadi integer. */
    protected function angka(Request $request, string $nama): int
    {
        return (int) uangPecah($this->teks($request, $nama));
    }

    /** Isian tanggal d-m-Y menjadi Y-m-d. */
    protected function tanggal(Request $request, string $nama = 'tanggal'): string
    {
        $request->validate([$nama => ['required', 'date_format:d-m-Y']]);

        return tgl_pecah($request->input($nama));
    }

    /**
     * Periode laporan dari isian tgl1/bln1/thn1 dan tgl2/bln2/thn2.
     *
     * @return array{dari: string, sampai: string}
     */
    protected function periode(Request $request): array
    {
        return ['dari' => $this->tanggalPecahan($request, 1), 'sampai' => $this->tanggalPecahan($request, 2)];
    }

    /** Tanggal 29-31 pada bulan yang lebih pendek dibulatkan ke akhir bulan. */
    protected function tanggalPecahan(Request $request, int $ke): string
    {
        $request->validate([
            "tgl$ke" => ['required', 'integer', 'between:1,31'],
            "bln$ke" => ['required', 'integer', 'between:1,12'],
            "thn$ke" => ['required', 'integer', 'between:1970,9999'],
        ]);
        $bln = $request->integer("bln$ke");
        $thn = $request->integer("thn$ke");
        $tgl = min($request->integer("tgl$ke"), (int) date('t', mktime(0, 0, 0, $bln, 1, $thn)));

        return sprintf('%04d-%02d-%02d', $thn, $bln, $tgl);
    }

    /**
     * JSON dengan Content-Type text/html seperti echo json_encode() CI3:
     * JavaScript lama memanggil JSON.parse(response) sendiri.
     */
    protected function jsonTeks(mixed $data): Response
    {
        return response((string) json_encode($data));
    }

    /**
     * Daftar id dari JSON checkbox "Hapus Yang Dipilih".
     *
     * @return array<int, int>
     */
    protected function idTerpilih(Request $request, string $nama): array
    {
        $id = json_decode($this->teks($request, $nama), true);

        return is_array($id) ? array_values(array_filter(array_map(fn ($v) => is_scalar($v) ? (int) $v : 0, $id))) : [];
    }
}
