<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SppdResource;
use App\Models\Sppd;
use App\Services\ApprovalWorkflowService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SppdApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/sppd
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Sppd::class);

        $user = $request->user();
        $status = (string) $request->query('status', '');
        $search = trim((string) ($request->query('search') ?? $request->query('cari', '')));
        $bulan = $request->integer('bulan');
        $tahun = $request->integer('tahun');
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Sppd::query()
            ->with(['agenda.kegiatan', 'user', 'biaya', 'tandaTanganDigital'])
            ->withSum('biaya', 'jumlah');

        if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all') && ! $user->isPanelUser()) {
            $query->where(function ($sub) use ($user): void {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        } elseif ($request->boolean('mine')) {
            $query->where('user_id', $user->id);
        }

        if ($status !== '' && in_array($status, array_column(ApprovalStatus::cases(), 'value'), true)) {
            $query->where('status', $status);
        }

        if ($bulan > 0) {
            $query->whereMonth('tanggal_berangkat', $bulan);
        }

        if ($tahun > 0) {
            $query->whereYear('tanggal_berangkat', $tahun);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search): void {
                $sub->where('nomor_sppd', 'like', "%{$search}%")
                    ->orWhere('nomor_surat_tugas', 'like', "%{$search}%")
                    ->orWhere('kota_tujuan', 'like', "%{$search}%")
                    ->orWhere('maksud_perjalanan', 'like', "%{$search}%");
            });
        }

        $paginator = $query->latest('id')->paginate($perPage);

        return $this->paginatedResponse($paginator, SppdResource::class, 'Daftar SPPD berhasil dimuat.');
    }

    /**
     * GET /api/v1/sppd/{sppd}
     */
    public function show(Sppd $sppd): JsonResponse
    {
        Gate::authorize('view', $sppd);

        $sppd->load(['agenda.kegiatan', 'user', 'biaya', 'tandaTanganDigital']);

        return $this->successResponse(
            (new SppdResource($sppd))->resolve(),
            'Detail SPPD berhasil dimuat.'
        );
    }

    /**
     * POST /api/v1/sppd/{sppd}/submit
     */
    public function submit(Request $request, Sppd $sppd, ApprovalWorkflowService $workflow): JsonResponse
    {
        Gate::authorize('submit', $sppd);

        $catatan = $request->input('catatan');
        $workflow->submit('sppd', $sppd, $request->user(), $catatan);

        $sppd->refresh()->load(['agenda.kegiatan', 'user', 'biaya', 'tandaTanganDigital']);

        return $this->successResponse(
            (new SppdResource($sppd))->resolve(),
            'SPPD berhasil diajukan untuk verifikasi.'
        );
    }
}
