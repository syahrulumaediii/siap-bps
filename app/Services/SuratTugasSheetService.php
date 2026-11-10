<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Membaca (read-only) daftar nomor surat tugas dari Google Sheet "Surat Tugas ok".
 * Tidak pernah menulis ke sheet.
 */
class SuratTugasSheetService
{
    private const COL_TANGGAL = 1;

    private const COL_NOMOR = 6; // kolom G

    private const COL_NAMA = 8;

    private const COL_URAIAN = 14;

    /**
     * Ambil nomor surat tugas terbaru (urutan paling baru lebih dulu).
     *
     * @return array<int, array{nomor: string, tanggal: string, nama: string, uraian: string}>
     */
    public function terbaru(int $limit = 50, bool $refresh = false): array
    {
        $ttl = (int) config('services.surat_tugas_sheet.cache_seconds', 120);
        $key = 'surat_tugas_sheet.rows';

        if ($refresh) {
            Cache::forget($key);
        }

        $rows = Cache::remember($key, $ttl, fn (): array => $this->ambilSemua());

        return array_slice(array_reverse($rows), 0, $limit);
    }

    /**
     * @return array<int, array{nomor: string, tanggal: string, nama: string, uraian: string}>
     */
    private function ambilSemua(): array
    {
        $sheetId = config('services.surat_tugas_sheet.id');
        $gid = config('services.surat_tugas_sheet.gid');

        $response = Http::timeout(15)->get(
            "https://docs.google.com/spreadsheets/d/{$sheetId}/export",
            ['format' => 'csv', 'gid' => $gid]
        );

        if (! $response->successful()) {
            Log::warning('Gagal membaca sheet surat tugas', ['status' => $response->status()]);
            throw new \RuntimeException('Sheet surat tugas tidak dapat diakses.');
        }

        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $response->body());
        rewind($stream);

        $rows = [];

        try {
            while (($row = fgetcsv($stream, 0, ',', '"', '')) !== false) {
                $nomor = trim((string) ($row[self::COL_NOMOR] ?? ''));

                // Lewati header, baris petunjuk, dan baris tanpa nomor surat.
                if ($nomor === '' || ! preg_match('/^[A-Za-z]+-\d+\//', $nomor)) {
                    continue;
                }

                $rows[] = [
                    'nomor' => $nomor,
                    'tanggal' => trim((string) ($row[self::COL_TANGGAL] ?? '')),
                    'nama' => trim((string) ($row[self::COL_NAMA] ?? '')),
                    'uraian' => trim((string) ($row[self::COL_URAIAN] ?? '')),
                ];
            }
        } finally {
            fclose($stream);
        }

        return $rows;
    }
}

