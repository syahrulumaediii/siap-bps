<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisKepentinganRequest;
use App\Http\Requests\UpdateJenisKepentinganRequest;
use App\Models\JenisKepentingan;
use App\Services\MasterDataUsageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JenisKepentinganController extends Controller
{
    /**
     * Display a paginated list of importance types.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));

        $jenisKepentingan = JenisKepentingan::query()
            ->when($search !== '', fn ($query) => $query->where('nama', 'like', "%{$search}%"))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jenis-kepentingan.index', [
            'jenisKepentingan' => $jenisKepentingan,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating an importance type.
     */
    public function create(): View
    {
        return view('admin.jenis-kepentingan.create');
    }

    /**
     * Store a new importance type.
     */
    public function store(StoreJenisKepentinganRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        JenisKepentingan::query()->create($data);

        return redirect()
            ->route('admin.jenis-kepentingan.index')
            ->with('success', 'Data jenis kepentingan berhasil ditambahkan.');
    }

    /**
     * Show the form for editing an importance type.
     */
    public function edit(JenisKepentingan $jenisKepentingan): View
    {
        return view('admin.jenis-kepentingan.edit', [
            'jenisKepentingan' => $jenisKepentingan,
        ]);
    }

    /**
     * Update an importance type.
     */
    public function update(UpdateJenisKepentinganRequest $request, JenisKepentingan $jenisKepentingan): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $jenisKepentingan->update($data);

        return redirect()
            ->route('admin.jenis-kepentingan.index')
            ->with('success', 'Data jenis kepentingan berhasil diperbarui.');
    }

    /**
     * Toggle the active status of an importance type.
     */
    public function toggleStatus(JenisKepentingan $jenisKepentingan): RedirectResponse
    {
        $jenisKepentingan->update([
            'is_active' => ! $jenisKepentingan->is_active,
        ]);

        return redirect()
            ->route('admin.jenis-kepentingan.index')
            ->with('success', 'Status jenis kepentingan berhasil diperbarui.');
    }

    /**
     * Remove an importance type when it has not been used by an agenda.
     */
    public function destroy(JenisKepentingan $jenisKepentingan, MasterDataUsageService $usageService): RedirectResponse
    {
        if ($usageService->isJenisKepentinganInUse($jenisKepentingan)) {
            return redirect()
                ->route('admin.jenis-kepentingan.index')
                ->with('error', 'Jenis kepentingan tidak dapat dihapus karena sudah digunakan pada agenda.');
        }

        $jenisKepentingan->delete();

        return redirect()
            ->route('admin.jenis-kepentingan.index')
            ->with('success', 'Data jenis kepentingan berhasil dihapus.');
    }
}
