<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Cuti;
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

        if ($request->user()->isPimpinan() || $request->user()->isPanelUser()) {
            return redirect()->route('pimpinan.dashboard');
        }

        $user = $request->user();
        $ringkasan = $rekapService->getRingkasanDashboardPegawai($user);
        $pengingatAgenda = \App\Services\AgendaReminderService::sinkronkanNotifikasiPegawai($user);

        $isKepalaTim = $user->isKepalaTim();
        $timDipimpin = $isKepalaTim ? $user->timDipimpin()->with(['users', 'kegiatan'])->get() : collect();
        $anggotaTimIds = $isKepalaTim ? $user->anggotaTimIds() : [];

        $ajuanCutiPending = $isKepalaTim && ! empty($anggotaTimIds)
            ? Cuti::query()
                ->whereIn('user_id', $anggotaTimIds)
                ->where('status', Cuti::STATUS_MENUNGGU)
                ->with(['user.tim'])
                ->orderBy('tanggal_mulai')
                ->take(5)
                ->get()
            : collect();

        $ajuanCutiPendingCount = $isKepalaTim && ! empty($anggotaTimIds)
            ? Cuti::query()
                ->whereIn('user_id', $anggotaTimIds)
                ->where('status', Cuti::STATUS_MENUNGGU)
                ->count()
            : 0;

        $agendaTimHariIni = $isKepalaTim && ! empty($anggotaTimIds)
            ? Agenda::query()
                ->whereIn('user_id', $anggotaTimIds)
                ->whereDate('tanggal_mulai', '<=', now()->toDateString())
                ->whereDate('tanggal_selesai', '>=', now()->toDateString())
                ->with(['user', 'kegiatan'])
                ->take(5)
                ->get()
            : collect();

        return view('pegawai.dashboard.index', [
            'user' => $user,
            'today' => now(),
            'greeting' => $this->greeting(),
            'isKepalaTim' => $isKepalaTim,
            'timDipimpin' => $timDipimpin,
            'anggotaTimCount' => count($anggotaTimIds),
            'ajuanCutiPending' => $ajuanCutiPending,
            'ajuanCutiPendingCount' => $ajuanCutiPendingCount,
            'agendaTimHariIni' => $agendaTimHariIni,
            'agendaBulanIniCount' => $ringkasan['agenda_bulan_berjalan'],
            'hariKegiatanBulanIniCount' => $ringkasan['total_hari_kegiatan_bulan_berjalan'],
            'hariCutiTahunIniCount' => $ringkasan['total_hari_cuti_tahun_berjalan'],
            'agendaTanpaLaporanCount' => $ringkasan['agenda_belum_laporan'],
            'agendaTerdekat' => $rekapService->getAgendaTerdekatPegawai($user),
            'cutiTerdekat' => $rekapService->getCutiTerdekatPegawai($user),
            'agendaHariIni' => $pengingatAgenda['hari_ini'],
            'agendaBesok' => $pengingatAgenda['besok'],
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
