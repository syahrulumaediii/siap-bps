<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use App\Services\RekapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the administrator dashboard with operational statistics and charts.
     */
    public function __invoke(Request $request, RekapService $rekapService): View
    {
        $today = now();
        $tahunGrafik = $this->tahunGrafik($request);
        $ringkasan = $rekapService->getRingkasanDashboardAdmin();

        $activeUserCount = User::query()->aktif()->count();
        $adminCount = User::query()->aktif()->where('role', Role::Admin->value)->count();
        $employeeCount = User::query()->aktif()->where('role', Role::Pegawai->value)->count();

        return view('admin.dashboard.index', [
            'user' => $request->user(),
            'today' => $today,
            'greeting' => $this->greeting(),
            'activeUserCount' => $activeUserCount,
            'adminCount' => $adminCount,
            'employeeCount' => $employeeCount,
            'teamCount' => Tim::query()->count(),
            'kecamatanCount' => Kecamatan::query()->count(),
            'activeKegiatanCount' => Kegiatan::query()->aktif()->count(),
            'activeJenisKepentinganCount' => JenisKepentingan::query()->aktif()->count(),
            'agendaBulanIniCount' => $ringkasan['agenda_bulan_berjalan'],
            'agendaHariIniCount' => $ringkasan['agenda_hari_ini'],
            'pegawaiCutiHariIniCount' => $ringkasan['pegawai_cuti_hari_ini'],
            'agendaTanpaLaporanCount' => $ringkasan['agenda_belum_laporan'],
            'totalHariKegiatanBulanIniCount' => $ringkasan['total_hari_kegiatan_bulan_berjalan'],
            'agendaTerdekat' => $rekapService->getAgendaTerdekatAdmin(),
            'cutiTerdekat' => $rekapService->getCutiTerdekatAdmin(),
            'agendaTanpaLaporanTerbaru' => $rekapService->getAgendaTanpaLaporanTerbaruAdmin(),
            'tahunGrafik' => $tahunGrafik,
            'tahunGrafikOptions' => $this->tahunGrafikOptions($tahunGrafik),
            'grafikAgendaPerBulan' => $rekapService->getGrafikAgendaPerBulan($tahunGrafik),
            'grafikAgendaPerTim' => $rekapService->getGrafikAgendaPerTim($tahunGrafik),
            'recentEmployees' => User::query()
                ->with('tim')
                ->where('role', Role::Pegawai->value)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(5)
                ->get(),
            'recentActivities' => Kegiatan::query()
                ->with(['tim', 'ketuaTim'])
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->take(5)
                ->get(),
            'usingDefaultPassword' => Hash::check('admin123', $request->user()->password),
        ]);
    }

    /**
     * Resolve the chart year without allowing an invalid year to break the page.
     */
    private function tahunGrafik(Request $request): int
    {
        $tahun = filter_var($request->query('tahun'), FILTER_VALIDATE_INT);

        if (! is_int($tahun) || $tahun < 2020 || $tahun > 2100) {
            return (int) now()->year;
        }

        return $tahun;
    }

    /**
     * Build available chart years, including the selected year.
     *
     * @return array<int, int>
     */
    private function tahunGrafikOptions(int $tahunTerpilih): array
    {
        $tahun = range((int) now()->year + 1, 2020);

        if (! in_array($tahunTerpilih, $tahun, true)) {
            $tahun[] = $tahunTerpilih;
            rsort($tahun);
        }

        return $tahun;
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
