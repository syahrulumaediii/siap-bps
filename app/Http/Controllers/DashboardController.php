<?php

namespace App\Http\Controllers;

use App\Services\RekapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the dashboard that matches the authenticated user's role.
     */
    public function __invoke(Request $request, RekapService $rekapService): View|RedirectResponse
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($request->user()->isPanelUser()) {
            return redirect()->route('panel.dashboard');
        }

        $user = $request->user();
        $ringkasan = $rekapService->getRingkasanDashboardPegawai($user);

        return view('dashboard.index', [
            'user' => $user,
            'today' => now(),
            'greeting' => $this->greeting(),
            'agendaBulanIniCount' => $ringkasan['agenda_bulan_berjalan'],
            'hariKegiatanBulanIniCount' => $ringkasan['total_hari_kegiatan_bulan_berjalan'],
            'hariCutiTahunIniCount' => $ringkasan['total_hari_cuti_tahun_berjalan'],
            'agendaTanpaLaporanCount' => $ringkasan['agenda_belum_laporan'],
            'agendaTerdekat' => $rekapService->getAgendaTerdekatPegawai($user),
            'cutiTerdekat' => $rekapService->getCutiTerdekatPegawai($user),
        ]);
    }

    /**
     * Build a time-aware Indonesian greeting.
     */
    private function greeting(): string
    {
        return match (true) {
            now()->hour < 11 => 'pagi',
            now()->hour < 15 => 'siang',
            now()->hour < 18 => 'sore',
            default => 'malam',
        };
    }
}
