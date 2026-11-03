<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\PengeluaranRiil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VerifikasiPengeluaranController extends Controller
{
    /**
     * Tampilkan antrean dan rekap verifikasi pengeluaran riil untuk verifikator & admin keuangan.
     */
    public function index(Request $request): View
    {
        Gate::authorize('pengeluaran.verify');

        $status = $request->query('status');
        $search = $request->query('search');

        $query = PengeluaranRiil::query()
            ->with(['sppd.pegawai', 'sppd.agenda', 'bukti', 'pembuat', 'verifikator'])
            ->latest('tanggal_pengeluaran');

        if (! empty($status) && in_array($status, [
            PengeluaranRiil::STATUS_DRAFT,
            PengeluaranRiil::STATUS_DIAJUKAN,
            PengeluaranRiil::STATUS_DIVERIFIKASI,
            PengeluaranRiil::STATUS_REVISI,
            PengeluaranRiil::STATUS_DITOLAK,
        ], true)) {
            $query->where('status_verifikasi', $status);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search): void {
                $q->where('uraian', 'like', "%{$search}%")
                    ->orWhere('jenis_pengeluaran', 'like', "%{$search}%")
                    ->orWhereHas('sppd', function ($sq) use ($search): void {
                        $sq->where('nomor_sppd', 'like', "%{$search}%")
                            ->orWhere('maksud_perjalanan', 'like', "%{$search}%")
                            ->orWhereHas('pegawai', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                    });
            });
        }

        $pengeluaranList = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => PengeluaranRiil::count(),
            'diajukan' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DIAJUKAN)->count(),
            'diverifikasi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DIVERIFIKASI)->count(),
            'revisi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_REVISI)->count(),
            'total_nominal_diverifikasi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DIVERIFIKASI)->sum('nominal'),
        ];

        return view('panel.pengeluaran.verifikasi', [
            'pengeluaranList' => $pengeluaranList,
            'statusAktif' => $status,
            'search' => $search,
            'stats' => $stats,
        ]);
    }
}
