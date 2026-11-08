<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKecamatanRequest;
use App\Http\Requests\UpdateKecamatanRequest;
use App\Models\Kecamatan;
use App\Services\MasterDataUsageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KecamatanController extends Controller
{
    /**
     * Display a paginated list of districts.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));

        $kecamatan = Kecamatan::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('kode')
            ->paginate(15)
            ->withQueryString();

        return view('admin.kecamatan.index', [
            'kecamatan' => $kecamatan,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a district.
     */
    public function create(): View
    {
        return view('admin.kecamatan.create');
    }

    /**
     * Store a new district.
     */
    public function store(StoreKecamatanRequest $request): RedirectResponse
    {
        Kecamatan::query()->create($request->validated());

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a district.
     */
    public function edit(Kecamatan $kecamatan): View
    {
        return view('admin.kecamatan.edit', [
            'kecamatan' => $kecamatan,
        ]);
    }

    /**
     * Update a district.
     */
    public function update(UpdateKecamatanRequest $request, Kecamatan $kecamatan): RedirectResponse
    {
        $kecamatan->update($request->validated());

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil diperbarui.');
    }

    /**
     * Remove a district when it has not been used by an agenda.
     */
    public function destroy(Kecamatan $kecamatan, MasterDataUsageService $usageService): RedirectResponse
    {
        if ($usageService->isKecamatanInUse($kecamatan)) {
            return redirect()
                ->route('admin.kecamatan.index')
                ->with('error', 'Kecamatan tidak dapat dihapus karena sudah digunakan pada agenda.');
        }

        $kecamatan->delete();

        return redirect()
            ->route('admin.kecamatan.index')
            ->with('success', 'Data kecamatan berhasil dihapus.');
    }
}
