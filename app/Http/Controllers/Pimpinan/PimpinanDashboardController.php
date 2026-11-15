<?php

namespace App\Http\Controllers\Pimpinan;

use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\Cuti;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PimpinanDashboardController extends Controller
{
    /**
     * Display the approval and verification dashboard for Pimpinan.
     */
    public function __invoke(Request $request): View
    {
        $hariIni = now()->toDateString();

        return view('pimpinan.dashboard', [
            'user' => $request->user(),
            'agendaHariIni' => Agenda::query()
                ->whereDate('tanggal_mulai', '<=', $hariIni)
                ->whereDate('tanggal_selesai', '>=', $hariIni)
                ->count(),
            'sedangCuti' => Cuti::query()
                ->disetujui()
                ->whereDate('tanggal_mulai', '<=', $hariIni)
                ->whereDate('tanggal_selesai', '>=', $hariIni)
                ->distinct()
                ->count('user_id'),
            'menungguPersetujuan' => ApprovalHistory::query()
                ->whereIn('status', [
                    ApprovalStatus::Diajukan->value,
                    ApprovalStatus::Diperiksa->value,
                ])
                ->whereIn('modul', ['agenda', 'sppd'])
                ->count(),
            'riwayatTerbaru' => ApprovalHistory::query()
                ->with(['actedBy:id,name,nip,role'])
                ->latest('id')
                ->limit(8)
                ->get(),
        ]);
    }
}

