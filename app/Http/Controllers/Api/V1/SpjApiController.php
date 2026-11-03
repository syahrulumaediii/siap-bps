<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Role;
use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\SpjResource;
use App\Models\Spj;
use App\Models\SpjDokumen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SpjApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/spj
     */
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Spj::class);

        $user = $request->user();
        $status = (string) $request->query('status', '');
        $jenisSpj = (string) $request->query('jenis_spj', '');
        $search = trim((string) ($request->query('search') ?? $request->query('cari', '')));
        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $query = Spj::query()
            ->with(['agenda.kegiatan', 'sppd.user', 'pembuat'])
            ->latest('id');

        if ($user->hasRole(Role::Pegawai) || $user->hasRole(Role::OperatorTim)) {
            $query->where(function ($q) use ($user): void {
                $q->where('created_by', $user->id)
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('user_id', $user->id))
                    ->orWhereHas('sppd', fn ($sq) => $sq->where('user_id', $user->id));
            });
        } elseif ($request->boolean('mine')) {
            $query->where('created_by', $user->id);
        }

        if ($status !== '' && in_array($status, Spj::ALL_STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($jenisSpj !== '') {
            $query->where('jenis_spj', $jenisSpj);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_spj', 'like', "%{$search}%")
                    ->orWhereHas('pembuat', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        $paginator = $query->paginate($perPage);

        return $this->paginatedResponse($paginator, SpjResource::class, 'Daftar SPJ berhasil dimuat.');
    }

    /**
     * GET /api/v1/spj/{spj}
     */
    public function show(Spj $spj): JsonResponse
    {
        Gate::authorize('view', $spj);

        $spj->load(['agenda.kegiatan', 'sppd.user', 'pembuat', 'dokumen', 'histories.prosesor']);

        return $this->successResponse(
            (new SpjResource($spj))->resolve(),
            'Detail SPJ berhasil dimuat.'
        );
    }

    /**
     * POST /api/v1/spj/{spj}/dokumen/{dokumen}
     */
    public function uploadDokumen(Request $request, Spj $spj, SpjDokumen $dokumen): JsonResponse
    {
        abort_unless((int) $dokumen->spj_id === (int) $spj->id, 404);
        Gate::authorize('update', $spj);

        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'file.required' => 'Berkas dokumen SPJ wajib dipilih.',
            'file.mimes' => 'Berkas dokumen SPJ harus berformat JPG, JPEG, PNG, atau PDF.',
            'file.max' => 'Ukuran berkas dokumen SPJ maksimal 5 MB.',
        ]);

        $file = $request->file('file');
        if ($dokumen->path) {
            Storage::disk('local')->delete($dokumen->path);
        }

        $ext = $file->getClientOriginalExtension() ?: 'pdf';
        $storedPath = $file->storeAs('spj_dokumen/'.$spj->id, Str::uuid().'.'.$ext, 'local');

        $dokumen->update([
            'nama_file' => basename($file->getClientOriginalName()),
            'path' => $storedPath,
            'tipe_file' => $file->getMimeType() ?? 'application/octet-stream',
            'ukuran' => (int) $file->getSize(),
        ]);

        $spj->load(['agenda.kegiatan', 'sppd.user', 'pembuat', 'dokumen', 'histories.prosesor']);

        return $this->successResponse(
            (new SpjResource($spj))->resolve(),
            'Dokumen SPJ berhasil diunggah.'
        );
    }
}
