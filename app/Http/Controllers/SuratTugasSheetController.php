<?php

namespace App\Http\Controllers;

use App\Services\SuratTugasSheetService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class SuratTugasSheetController extends Controller
{
    /**
     * Daftar nomor surat tugas terbaru dari Google Sheet (read-only).
     */
    public function __invoke(Request $request, SuratTugasSheetService $service): JsonResponse
    {
        try {
            $data = $service->terbaru(50, $request->boolean('refresh'));
        } catch (Throwable) {
            return response()->json([
                'data' => [],
                'message' => 'Gagal mengambil nomor surat tugas dari Google Sheet.',
            ], 502);
        }

        return response()->json(['data' => $data]);
    }
}

