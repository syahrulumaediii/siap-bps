<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\CutiResource;
use App\Models\Cuti;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CutiApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/cuti-saya
     */
    public function saya(Request $request): JsonResponse
    {
        $user = $request->user();
        $tahun = $request->integer('tahun');
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Cuti::query()
            ->where('user_id', $user->id)
            ->with('user')
            ->when($tahun > 0, fn ($q) => $q->whereYear('tanggal_mulai', $tahun))
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id');

        $paginator = $query->paginate($perPage);

        return $this->paginatedResponse($paginator, CutiResource::class, 'Daftar cuti berhasil dimuat.');
    }
}
