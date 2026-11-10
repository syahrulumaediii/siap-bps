<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Models\Agenda;
use App\Models\ApprovalHistory;
use App\Models\Cuti;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelDashboardController extends Controller
{
    /**
     * Display the approval and verification dashboard.
     */
    public function __invoke(Request $request): View
    {
        $hariIni = now()->toDateString();

        return view('panel.dashboard', [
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
