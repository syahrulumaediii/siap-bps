<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\AgendaResource;
use App\Http\Resources\Api\V1\CutiResource;
use App\Http\Resources\Api\V1\NotificationResource;
use App\Models\Agenda;
use App\Models\Cuti;
use App\Models\JenisKepentingan;
use App\Models\Kecamatan;
use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardApiController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/v1/dashboard
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $sekarang = Carbon::now();
        $awalBulan = $sekarang->copy()->startOfMonth()->toDateString();
        $akhirBulan = $sekarang->copy()->endOfMonth()->toDateString();

        $agendaBulanIniQuery = Agenda::query()
            ->where('user_id', $user->id)
            ->whereDate('tanggal_mulai', '<=', $akhirBulan)
            ->whereDate('tanggal_selesai', '>=', $awalBulan);

        $totalAgendaBulanIni = (clone $agendaBulanIniQuery)->count();
        $sudahLaporBulanIni = (clone $agendaBulanIniQuery)->denganLaporan()->count();
        $belumLaporBulanIni = (clone $agendaBulanIniQuery)->tanpaLaporan()->count();

        $totalCutiTahunIni = Cuti::query()
            ->where('user_id', $user->id)
            ->whereYear('tanggal_mulai', $sekarang->year)
            ->count();

        $agendaTerdekat = Agenda::query()
            ->where('user_id', $user->id)
            ->whereDate('tanggal_selesai', '>=', $sekarang->toDateString())
            ->with(['kegiatan', 'jenisKepentingan', 'kecamatan'])
            ->withCount('dokumentasi')
            ->orderBy('tanggal_mulai')
            ->limit(5)
            ->get();

        $cutiTerdekat = Cuti::query()
            ->where('user_id', $user->id)
            ->whereDate('tanggal_selesai', '>=', $sekarang->toDateString())
            ->orderBy('tanggal_mulai')
            ->limit(3)
            ->get();

        $notifikasiTerbaru = $user->notifications()
            ->latest()
            ->limit(5)
            ->get();

        return $this->successResponse([
            'ringkasan' => [
                'bulan_label' => $sekarang->translatedFormat('F Y'),
                'agenda_bulan_ini' => $totalAgendaBulanIni,
                'agenda_sudah_lapor' => $sudahLaporBulanIni,
                'agenda_belum_lapor' => $belumLaporBulanIni,
                'cuti_tahun_ini' => $totalCutiTahunIni,
                'notifikasi_belum_dibaca' => $user->unreadNotifications()->count(),
            ],
            'agenda_terdekat' => AgendaResource::collection($agendaTerdekat)->resolve(),
            'cuti_terdekat' => CutiResource::collection($cutiTerdekat)->resolve(),
            'notifikasi_terbaru' => NotificationResource::collection($notifikasiTerbaru)->resolve(),
        ], 'Ringkasan dashboard berhasil dimuat.');
    }

    /**
     * GET /api/v1/master/options
     */
    public function masterOptions(): JsonResponse
    {
        $kegiatan = Kegiatan::query()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama', 'kode', 'warna']);

        $jenisKepentingan = JenisKepentingan::query()
            ->where('is_active', true)
            ->orderBy('nama')
            ->get(['id', 'nama']);

        $kecamatan = Kecamatan::query()
            ->orderBy('nama')
            ->get(['id', 'nama']);

        return $this->successResponse([
            'kegiatan' => $kegiatan,
            'jenis_kepentingan' => $jenisKepentingan,
            'kecamatan' => $kecamatan,
        ], 'Data master referensi berhasil dimuat.');
    }
}
