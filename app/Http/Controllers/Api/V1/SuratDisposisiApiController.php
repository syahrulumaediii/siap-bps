<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateDisposisiStatusRequest;
use App\Http\Resources\Api\V1\DisposisiResource;
use App\Http\Resources\Api\V1\SuratResource;
use App\Models\Disposisi;
use App\Models\Surat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SuratDisposisiApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/surat
     */
    public function suratIndex(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Surat::class);

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Surat::query()
            ->forUser($request->user())
            ->filter($request->all())
            ->with(['pembuat'])
            ->withCount('disposisi')
            ->latest('tanggal_surat')
            ->latest('id');

        if ($request->filled('jenis')) {
            $query->where('jenis', (string) $request->query('jenis'));
        }

        $paginator = $query->paginate($perPage);

        return $this->paginatedResponse($paginator, SuratResource::class, 'Daftar surat berhasil dimuat.');
    }

    /**
     * GET /api/v1/disposisi-saya
     */
    public function disposisiSaya(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Disposisi::class);

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Disposisi::query()
            ->untukUser($request->user())
            ->with(['surat', 'pemberi', 'penerima']);

        if ($request->filled('status')) {
            $query->where('status', (string) $request->query('status'));
        }

        if ($request->filled('q') || $request->filled('search')) {
            $keyword = trim((string) ($request->query('q') ?? $request->query('search')));
            $query->where(function ($q) use ($keyword): void {
                $q->where('instruksi', 'like', "%{$keyword}%")
                    ->orWhereHas('surat', function ($s) use ($keyword): void {
                        $s->where('nomor_surat', 'like', "%{$keyword}%")
                            ->orWhere('perihal', 'like', "%{$keyword}%")
                            ->orWhere('pengirim', 'like', "%{$keyword}%");
                    });
            });
        }

        $paginator = $query->latest('id')->paginate($perPage);

        return $this->paginatedResponse($paginator, DisposisiResource::class, 'Daftar disposisi berhasil dimuat.');
    }

    /**
     * PATCH /api/v1/disposisi/{disposisi}/status
     */
    public function updateDisposisiStatus(UpdateDisposisiStatusRequest $request, Disposisi $disposisi): JsonResponse
    {
        Gate::authorize('updateStatus', $disposisi);

        $statusBaru = (string) $request->input('status');
        $catatan = $request->input('catatan');
        $user = $request->user();

        match ($statusBaru) {
            Disposisi::STATUS_DIBACA => $disposisi->tandaiDibaca($user),
            Disposisi::STATUS_DIPROSES => $disposisi->proses($user),
            Disposisi::STATUS_SELESAI => $disposisi->selesaikan($catatan, $user),
            Disposisi::STATUS_DITOLAK => $disposisi->tolak((string) $catatan, $user),
            default => null,
        };

        $disposisi->refresh()->load(['surat', 'pemberi', 'penerima']);

        return $this->successResponse(
            (new DisposisiResource($disposisi))->resolve(),
            "Status disposisi diperbarui menjadi {$disposisi->statusLabel()}."
        );
    }
}
