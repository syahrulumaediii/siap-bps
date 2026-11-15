<?php

namespace App\Http\Controllers;

use App\Services\ArsipSuratService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class ArsipSuratTugasController extends Controller
{
    /**
     * Daftar Surat Tugas aktif dari API Arsip Surat (SI-TERBIT).
     */
    public function __invoke(Request $request, ArsipSuratService $service): JsonResponse
    {
        $search = trim((string) $request->query('search', $request->query('q', '')));
        $tahun = $request->filled('tahun') ? (int) $request->query('tahun') : null;
        $divisi = $request->filled('divisi') ? trim((string) $request->query('divisi')) : null;
        $perPage = (int) $request->query('per_page', 25);
        $page = (int) $request->query('page', 1);

        try {
            $result = $service->cariSuratTugas($search, $tahun, $divisi, $perPage, $page);
        } catch (Throwable $e) {
            return response()->json([
                'data' => [],
                'meta' => [],
                'message' => $e->getMessage() ?: 'Gagal mengambil nomor surat tugas dari Arsip Surat.',
            ], 502);
        }

        return response()->json($result);
    }
}

