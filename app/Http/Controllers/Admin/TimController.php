<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTimRequest;
use App\Http\Requests\UpdateTimRequest;
use App\Models\Tim;
use App\Models\User;
use App\Services\MasterDataUsageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimController extends Controller
{
    /**
     * Display a paginated list of teams.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));

        $tim = Tim::query()
            ->with(['kepalaTim'])
            ->withCount([
                'users' => fn ($query) => $query->withTrashed(),
                'kegiatan' => fn ($query) => $query->withTrashed(),
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tim.index', [
            'tim' => $tim,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a team.
     */
    public function create(): View
    {
        return view('admin.tim.create', [
            'pegawaiOptions' => $this->pegawaiOptions(),
        ]);
    }

    /**
     * Store a new team.
     */
    public function store(StoreTimRequest $request): RedirectResponse
    {
        Tim::query()->create($request->validated());

        return redirect()
            ->route('admin.tim.index')
            ->with('success', 'Data tim berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a team.
     */
    public function edit(Tim $tim): View
    {
        return view('admin.tim.edit', [
            'tim' => $tim,
            'pegawaiOptions' => $this->pegawaiOptions(),
        ]);
    }

    /**
     * Update a team.
     */
    public function update(UpdateTimRequest $request, Tim $tim): RedirectResponse
    {
        $tim->update($request->validated());

        return redirect()
            ->route('admin.tim.index')
            ->with('success', 'Data tim berhasil diperbarui.');
    }

    /**
     * Remove a team when it is not referenced by employees or activities.
     */
    public function destroy(Tim $tim, MasterDataUsageService $usageService): RedirectResponse
    {
        if ($usageService->isTimInUse($tim)) {
            return redirect()
                ->route('admin.tim.index')
                ->with('error', 'Tim tidak dapat dihapus karena masih digunakan oleh pegawai atau kegiatan.');
        }

        $tim->delete();

        return redirect()
            ->route('admin.tim.index')
            ->with('success', 'Data tim berhasil dihapus.');
    }

    /**
     * Daftar pegawai aktif untuk pilihan Kepala Tim.
     *
     * @return Collection<int, User>
     */
    private function pegawaiOptions(): Collection
    {
        return User::query()
            ->aktif()
            ->where('role', Role::Pegawai->value)
            ->orderBy('name')
            ->get(['id', 'name', 'nip', 'jabatan']);
    }
}
