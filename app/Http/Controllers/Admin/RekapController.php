<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RekapFilterRequest;
use App\Services\RekapService;
use Illuminate\View\View;

class RekapController extends Controller
{
    /**
     * Display recap by activity.
     */
    public function kegiatan(RekapFilterRequest $request, RekapService $rekapService): View
    {
        $filter = $request->filters();

        return view('admin.rekap.kegiatan', [
            ...$rekapService->getRekapKegiatan($filter),
            'filter' => $filter,
            'opsiFilter' => $rekapService->getOpsiFilter(),
        ]);
    }

    /**
     * Display recap by employee.
     */
    public function pegawai(RekapFilterRequest $request, RekapService $rekapService): View
    {
        $filter = $request->filters();

        return view('admin.rekap.pegawai', [
            ...$rekapService->getRekapPegawai($filter),
            'filter' => $filter,
            'opsiFilter' => $rekapService->getOpsiFilter(),
        ]);
    }

    /**
     * Display the monthly employee schedule matrix.
     */
    public function periode(RekapFilterRequest $request, RekapService $rekapService): View
    {
        $filter = $request->filters();

        if ($filter['bulan'] === null) {
            $filter['bulan'] = (int) now()->month;
        }

        return view('admin.rekap.periode', [
            ...$rekapService->getRekapPeriode($filter),
            'filter' => $filter,
            'opsiFilter' => $rekapService->getOpsiFilter(),
        ]);
    }

    /**
     * Display recap grouped by destination.
     */
    public function tujuan(RekapFilterRequest $request, RekapService $rekapService): View
    {
        $filter = $request->filters();

        return view('admin.rekap.tujuan', [
            ...$rekapService->getRekapTujuan($filter),
            'filter' => $filter,
            'opsiFilter' => $rekapService->getOpsiFilter(),
        ]);
    }

    /**
     * Display recap grouped by importance type.
     */
    public function jenisKepentingan(RekapFilterRequest $request, RekapService $rekapService): View
    {
        $filter = $request->filters();

        return view('admin.rekap.jenis-kepentingan', [
            ...$rekapService->getRekapJenisKepentingan($filter),
            'filter' => $filter,
            'opsiFilter' => $rekapService->getOpsiFilter(),
        ]);
    }
}
