<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Mengambil data Surat Tugas dari RESTful API aplikasi Arsip Surat (SI-TERBIT).
 */
class ArsipSuratService
{
    /**
     * Cari dan ambil daftar Surat Tugas aktif dari API Arsip Surat.
     *
     * @return array{data: array<int, array<string, mixed>>, meta: array<string, mixed>}
     */
    public function cariSuratTugas(
        string $search = '',
        ?int $tahun = null,
        ?string $divisi = null,
        int $perPage = 25,
        int $page = 1,
    ): array {
        $baseUrl = rtrim((string) config('services.arsip.url'), '/');
        $token = (string) config('services.arsip.token');
        $timeout = (int) config('services.arsip.timeout', 5);

        if ($baseUrl === '' || $token === '') {
            throw new RuntimeException('Konfigurasi API Arsip Surat (ARSIP_API_URL / ARSIP_API_TOKEN) belum diisi.');
        }

        $query = array_filter([
            'search' => $search !== '' ? $search : null,
            'tahun' => $tahun,
            'divisi' => $divisi !== null && $divisi !== '' ? $divisi : null,
            'per_page' => min(max($perPage, 1), 100),
            'page' => max($page, 1),
        ], static fn (mixed $value): bool => $value !== null);

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout($timeout)
            ->get("{$baseUrl}/surat-tugas", $query);

        if (! $response->successful()) {
            $status = $response->status();
            Log::warning('Gagal mengambil Surat Tugas dari API Arsip Surat', [
                'status' => $status,
                'body' => $response->body(),
            ]);

            $message = match ($status) {
                401 => 'Token API Arsip Surat tidak valid atau ditolak.',
                503 => 'Token API belum dikonfigurasi pada server Arsip Surat.',
                default => $response->json('message') ?: 'Gagal mengambil data dari API Arsip Surat.',
            };

            throw new RuntimeException($message);
        }

        $items = collect($response->json('data', []))
            ->map(function (array $item): array {
                $peserta = collect($item['peserta'] ?? [])
                    ->map(static fn (array $p): array => [
                        'nama' => (string) ($p['nama'] ?? ''),
                        'nip' => (string) ($p['nip'] ?? ''),
                        'jabatan' => (string) ($p['jabatan'] ?? ''),
                    ])
                    ->values()
                    ->all();

                $namaPeserta = collect($peserta)
                    ->pluck('nama')
                    ->filter()
                    ->implode(', ');

                return [
                    'id' => $item['id'] ?? null,
                    'nomor' => (string) ($item['nomor'] ?? ''),
                    'tahun' => $item['tahun'] ?? null,
                    'tanggal' => (string) ($item['tanggal'] ?? ''),
                    'teks_tanggal' => (string) ($item['teks_tanggal'] ?? $item['tanggal'] ?? ''),
                    'perihal' => (string) ($item['perihal'] ?? ''),
                    'uraian' => (string) ($item['uraian'] ?? $item['perihal'] ?? ''),
                    'tujuan' => (string) ($item['tujuan'] ?? ''),
                    'divisi' => (string) ($item['divisi'] ?? ''),
                    'divisi_label' => (string) ($item['divisi_label'] ?? ''),
                    'nama' => $namaPeserta,
                    'jumlah_peserta' => (int) ($item['jumlah_peserta'] ?? count($peserta)),
                    'peserta' => $peserta,
                    'sudah_unggah_ttd' => (bool) ($item['sudah_unggah_ttd'] ?? false),
                    'url_detail' => (string) ($item['url_detail'] ?? ''),
                ];
            })
            ->values()
            ->all();

        return [
            'data' => $items,
            'meta' => (array) $response->json('meta', []),
        ];
    }
}

