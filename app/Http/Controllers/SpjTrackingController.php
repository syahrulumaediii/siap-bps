<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Spj;
use App\Models\Tim;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SpjTrackingController extends Controller
{
    /**
     * Dashboard pemantauan dan pelacakan SPJ (seperti pelacakan paket).
     */
    public function dashboard(Request $request): View
    {
        Gate::authorize('viewAny', Spj::class);

        $user = $request->user();
        $status = $request->query('status');
        $pegawaiId = $request->query('pegawai_id');
        $timId = $request->query('tim_id');
        $bulan = $request->query('bulan');
        $tahun = $request->query('tahun', now()->format('Y'));
        $jenisSpj = $request->query('jenis_spj');

        // Base query yang disesuaikan dengan role
        $baseQuery = Spj::query()->with(['agenda', 'sppd.user', 'pembuat.tim', 'currentHandler']);

        if ($user->hasRole(Role::Pegawai) || $user->hasRole(Role::OperatorTim)) {
            $baseQuery->where(function ($q) use ($user): void {
                $q->where('created_by', $user->id)
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('user_id', $user->id))
                    ->orWhereHas('sppd', fn ($sq) => $sq->where('user_id', $user->id));
            });
        }

        // 1. Data 6 Kartu Rekapitulasi Status
        $stats = [
            'draft' => (clone $baseQuery)->where('status', Spj::STATUS_DRAFT)->count(),
            'diajukan' => (clone $baseQuery)->where('status', Spj::STATUS_DIAJUKAN)->count(),
            'perlu_revisi' => (clone $baseQuery)->where('status', Spj::STATUS_PERLU_REVISI)->count(),
            'diverifikasi' => (clone $baseQuery)->where('status', Spj::STATUS_DIVERIFIKASI)->count(),
            'proses_pencairan' => (clone $baseQuery)->where('status', Spj::STATUS_PROSES_PENCAIRAN)->count(),
            'dicairkan' => (clone $baseQuery)->where('status', Spj::STATUS_DICAIRKAN)->count(),
            'total_cair_nominal' => (clone $baseQuery)->where('status', Spj::STATUS_DICAIRKAN)->sum('total_disetujui'),
        ];

        // 2. Query Utama dengan Filter
        $filteredQuery = clone $baseQuery;

        if (! empty($status)) {
            $filteredQuery->where('status', $status);
        }

        if (! empty($pegawaiId)) {
            $filteredQuery->where('created_by', $pegawaiId);
        }

        if (! empty($timId)) {
            $filteredQuery->whereHas('pembuat', fn ($pq) => $pq->where('tim_id', $timId));
        }

        if (! empty($bulan)) {
            $filteredQuery->whereMonth('created_at', $bulan);
        }

        if (! empty($tahun)) {
            $filteredQuery->whereYear('created_at', $tahun);
        }

        if (! empty($jenisSpj)) {
            $filteredQuery->where('jenis_spj', $jenisSpj);
        }

        // 3. Tabel 1: SPJ Terbaru
        $spjTerbaru = (clone $filteredQuery)->latest('id')->take(10)->get();

        // 4. Tabel 2: SPJ yang Menunggu Tindakan Saya
        $menungguTindakanQuery = clone $baseQuery;
        if ($user->hasRole(Role::Verifikator)) {
            $menungguTindakanQuery->whereIn('status', [Spj::STATUS_DIAJUKAN, Spj::STATUS_DOKUMEN_DIPERIKSA])
                ->where('created_by', '!=', $user->id);
        } elseif ($user->hasRole(Role::AdminKeuangan)) {
            $menungguTindakanQuery->whereIn('status', [Spj::STATUS_DIVERIFIKASI, Spj::STATUS_DISETUJUI, Spj::STATUS_PROSES_PENCAIRAN]);
        } elseif ($user->hasRole(Role::Pimpinan)) {
            $menungguTindakanQuery->where('status', Spj::STATUS_DIVERIFIKASI);
        } elseif ($user->hasRole(Role::Pegawai)) {
            $menungguTindakanQuery->where('status', Spj::STATUS_PERLU_REVISI)->where('created_by', $user->id);
        }
        $spjMenungguTindakan = $menungguTindakanQuery->latest('id')->take(10)->get();

        // 5. Tabel 3: SPJ yang Perlu Revisi
        $spjPerluRevisi = (clone $filteredQuery)
            ->where('status', Spj::STATUS_PERLU_REVISI)
            ->latest('updated_at')
            ->take(10)
            ->get();

        // 6. Tabel 4: SPJ yang Melewati Batas Waktu Proses (> 3 hari belum selesai / tertahan)
        $tigaHariLalu = Carbon::now()->subDays(3);
        $spjMelewatiBatas = (clone $filteredQuery)
            ->whereNotIn('status', [Spj::STATUS_DRAFT, Spj::STATUS_DICAIRKAN, Spj::STATUS_DITOLAK, Spj::STATUS_DIBATALKAN])
            ->where('updated_at', '<', $tigaHariLalu)
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('spj.tracking', [
            'stats' => $stats,
            'spjTerbaru' => $spjTerbaru,
            'spjMenungguTindakan' => $spjMenungguTindakan,
            'spjPerluRevisi' => $spjPerluRevisi,
            'spjMelewatiBatas' => $spjMelewatiBatas,
            'statusAktif' => $status,
            'pegawaiAktif' => $pegawaiId,
            'timAktif' => $timId,
            'bulanAktif' => $bulan,
            'tahunAktif' => $tahun,
            'jenisSpjAktif' => $jenisSpj,
            'daftarPegawai' => User::query()->aktif()->orderBy('name')->get(['id', 'name', 'nip']),
            'daftarTim' => Tim::query()->orderBy('nama')->get(['id', 'nama']),
            'semuaStatus' => Spj::ALL_STATUSES,
            'semuaJenisSpj' => Spj::JENIS_SPJ,
        ]);
    }
}
