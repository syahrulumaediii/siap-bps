<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKegiatanRequest;
use App\Http\Requests\UpdateKegiatanRequest;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use App\Services\MasterDataUsageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    /**
     * Display a paginated list of activities.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $timId = $request->integer('tim');
        $tahun = $request->integer('tahun');
        $statusAktif = $this->allowedStatus($request);

        $kegiatan = Kegiatan::query()
            ->with(['tim', 'ketuaTim'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->when($timId > 0, fn ($query) => $query->where('tim_id', $timId))
            ->when($tahun > 0, fn ($query) => $query->where('tahun', $tahun))
            ->when($statusAktif !== '', fn ($query) => $query->where('is_active', $statusAktif === 'aktif'))
            ->orderByDesc('tahun')
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kegiatan.index', [
            'kegiatan' => $kegiatan,
            'daftarTim' => $this->teamOptions(),
            'tahunOptions' => $this->yearOptions(),
            'search' => $search,
            'timId' => $timId,
            'tahun' => $tahun,
            'statusAktif' => $statusAktif,
        ]);
    }

    /**
     * Show the form for creating an activity.
     */
    public function create(): View
    {
        return view('admin.kegiatan.create', $this->formData());
    }

    /**
     * Store a new activity.
     */
    public function store(StoreKegiatanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Kegiatan::query()->create($data);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Data kegiatan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an activity.
     */
    public function edit(Kegiatan $kegiatan): View
    {
        return view('admin.kegiatan.edit', [
            'kegiatan' => $kegiatan,
            ...$this->formData($kegiatan),
        ]);
    }

    /**
     * Update an activity.
     */
    public function update(UpdateKegiatanRequest $request, Kegiatan $kegiatan): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $kegiatan->update($data);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Data kegiatan berhasil diperbarui.');
    }

    /**
     * Toggle the active status of an activity.
     */
    public function toggleStatus(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->update([
            'is_active' => ! $kegiatan->is_active,
        ]);

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Status kegiatan berhasil diperbarui.');
    }

    /**
     * Soft delete an activity when it has not been used by an agenda.
     */
    public function destroy(Kegiatan $kegiatan, MasterDataUsageService $usageService): RedirectResponse
    {
        if ($usageService->isKegiatanInUse($kegiatan)) {
            return redirect()
                ->route('admin.kegiatan.index')
                ->with('error', 'Kegiatan tidak dapat dihapus karena sudah digunakan pada agenda.');
        }

        $kegiatan->delete();

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Data kegiatan berhasil dihapus.');
    }

    /**
     * Get shared create/edit form data.
     *
     * @return array<string, mixed>
     */
    private function formData(?Kegiatan $kegiatan = null): array
    {
        return [
            'daftarTim' => $this->teamOptions(),
            'daftarKetua' => $this->employeeOptions($kegiatan?->ketua_tim_id),
            'tahunSekarang' => now()->year,
        ];
    }

    /**
     * Get teams for filters and forms.
     *
     * @return Collection<int, Tim>
     */
    private function teamOptions(): Collection
    {
        return Tim::query()->orderBy('nama')->get();
    }

    /**
     * Get active employees for the team leader dropdown.
     *
     * @return Collection<int, User>
     */
    private function employeeOptions(?int $includeUserId = null): Collection
    {
        return User::query()
            ->where('role', Role::Pegawai->value)
            ->where(function ($query) use ($includeUserId): void {
                $query->where('is_active', true);

                if ($includeUserId !== null) {
                    $query->orWhereKey($includeUserId);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'nip']);
    }

    /**
     * Get available activity years for the filter.
     *
     * @return \Illuminate\Support\Collection<int, int>
     */
    private function yearOptions(): \Illuminate\Support\Collection
    {
        return Kegiatan::query()
            ->select('tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');
    }

    /**
     * Get a validated active-status filter value.
     */
    private function allowedStatus(Request $request): string
    {
        $status = (string) $request->query('status', '');

        return in_array($status, ['aktif', 'nonaktif'], true) ? $status : '';
    }
}
