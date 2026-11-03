<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePengaturanLaporanRequest;
use App\Models\PengaturanLaporan;
use App\Services\LaporanWordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengaturanLaporanController extends Controller
{
    /**
     * Show the single report setting form.
     */
    public function edit(LaporanWordService $laporanWordService): View
    {
        return view('admin.pengaturan-laporan.edit', [
            'pengaturan' => $laporanWordService->getPengaturanLaporan(),
        ]);
    }

    /**
     * Save the single report setting record.
     */
    public function update(UpdatePengaturanLaporanRequest $request): RedirectResponse
    {
        $pengaturan = PengaturanLaporan::query()->first()
            ?? new PengaturanLaporan;

        $pengaturan->fill($request->validated());
        $pengaturan->save();

        return redirect()
            ->route('admin.pengaturan-laporan.edit')
            ->with('success', 'Pengaturan laporan berhasil diperbarui.');
    }
}
