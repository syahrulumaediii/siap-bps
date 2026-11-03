<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Concerns\ManagesAgenda;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreAgendaApiRequest;
use App\Http\Requests\Api\V1\UpdateAgendaApiRequest;
use App\Http\Resources\Api\V1\AgendaResource;
use App\Models\Agenda;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class AgendaApiController extends Controller
{
    use ApiResponse, ManagesAgenda;

    /**
     * GET /api/v1/agenda
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Agenda::class);

        $user = $request->user();
        $search = trim((string) ($request->query('cari') ?? $request->query('search', '')));
        $bulan = $request->integer('bulan');
        $tahun = $request->integer('tahun');
        $kegiatanId = $request->integer('kegiatan') ?: $request->integer('kegiatan_id');
        $statusLaporan = (string) $request->query('status_laporan', '');
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Agenda::query()
            ->with(['user', 'kegiatan', 'jenisKepentingan', 'kecamatan'])
            ->withCount('dokumentasi');

        // Pegawai hanya dapat melihat agendanya sendiri; admin dapat melihat semua atau memfilter user_id
        if (! $user->isAdmin() && ! $user->hasPermission('agenda.view-all')) {
            $query->where('user_id', $user->id);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        } elseif ($request->boolean('mine')) {
            $query->where('user_id', $user->id);
        }

        $query
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->whereHas(
                        'kegiatan',
                        fn (Builder $k) => $k->where('nama', 'like', "%{$search}%")
                    )
                        ->orWhere('no_surat_tugas', 'like', "%{$search}%")
                        ->orWhere('tujuan_lain', 'like', "%{$search}%")
                        ->orWhereHas(
                            'kecamatan',
                            fn (Builder $kec) => $kec->where('nama', 'like', "%{$search}%")
                        );
                });
            })
            ->when($kegiatanId > 0, fn (Builder $q) => $q->where('kegiatan_id', $kegiatanId))
            ->when($statusLaporan === 'belum', fn (Builder $q) => $q->tanpaLaporan())
            ->when($statusLaporan === 'sudah', fn (Builder $q) => $q->denganLaporan())
            ->when(
                $bulan > 0 || $tahun > 0,
                fn (Builder $q) => $this->terapkanFilterPeriode($q, $bulan, $tahun)
            )
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id');

        $paginator = $query->paginate($perPage);

        return $this->paginatedResponse($paginator, AgendaResource::class, 'Daftar agenda berhasil dimuat.');
    }

    /**
     * POST /api/v1/agenda
     */
    public function store(StoreAgendaApiRequest $request): JsonResponse
    {
        Gate::authorize('create', Agenda::class);

        $user = $request->user();
        $data = $request->validated();

        if (! $user->isAdmin()) {
            $data['user_id'] = $user->id;
        }

        $data['created_by'] = $user->id;

        $agenda = Agenda::query()->create($data);
        $agenda->load(['user', 'kegiatan', 'jenisKepentingan', 'kecamatan', 'dokumentasi']);

        return $this->successResponse(
            (new AgendaResource($agenda))->resolve(),
            'Agenda berhasil ditambahkan.',
            201
        );
    }

    /**
     * GET /api/v1/agenda/{agenda}
     */
    public function show(Agenda $agenda): JsonResponse
    {
        Gate::authorize('view', $agenda);

        $agenda->load(['user', 'kegiatan', 'jenisKepentingan', 'kecamatan', 'dokumentasi', 'sppd']);

        return $this->successResponse(
            (new AgendaResource($agenda))->resolve(),
            'Detail agenda berhasil dimuat.'
        );
    }

    /**
     * PUT /api/v1/agenda/{agenda}
     */
    public function update(UpdateAgendaApiRequest $request, Agenda $agenda): JsonResponse
    {
        Gate::authorize('update', $agenda);

        $user = $request->user();
        $data = $request->validated();

        if (! $user->isAdmin()) {
            $data['user_id'] = $agenda->user_id;
        }

        $agenda->update($data);
        $agenda->load(['user', 'kegiatan', 'jenisKepentingan', 'kecamatan', 'dokumentasi', 'sppd']);

        return $this->successResponse(
            (new AgendaResource($agenda))->resolve(),
            'Agenda berhasil diperbarui.'
        );
    }

    /**
     * DELETE /api/v1/agenda/{agenda}
     */
    public function destroy(Agenda $agenda): JsonResponse
    {
        Gate::authorize('delete', $agenda);

        $this->deleteAgendaWithDokumentasi($agenda);

        return $this->successResponse(null, 'Agenda berhasil dihapus.');
    }
}
