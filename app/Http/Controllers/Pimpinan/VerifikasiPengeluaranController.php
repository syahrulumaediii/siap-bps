<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\PengeluaranRiil;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VerifikasiPengeluaranController extends Controller
{
    /**
     * Tampilkan antrean dan rekap verifikasi pengeluaran riil untuk Administrator & Pimpinan.
     */
    public function index(Request $request): View
    {
        Gate::authorize('pengeluaran.verify');

        $status = $request->query('status');
        $search = $request->query('search');
        $pegawaiId = $request->query('pegawai_id');
        $jenis = $request->query('jenis');

        $query = PengeluaranRiil::query()
            ->with(['sppd.pegawai', 'sppd.agenda.kegiatan', 'agenda.user', 'agenda.kegiatan', 'bukti', 'pembuat', 'verifikator'])
            ->latest('tanggal_pengeluaran')
            ->latest('id');

        if (! empty($status) && in_array($status, [
            PengeluaranRiil::STATUS_DRAFT,
            PengeluaranRiil::STATUS_DIAJUKAN,
            PengeluaranRiil::STATUS_DIVERIFIKASI,
            PengeluaranRiil::STATUS_REVISI,
            PengeluaranRiil::STATUS_DITOLAK,
        ], true)) {
            $query->where('status_verifikasi', $status);
        }

        if (! empty($pegawaiId)) {
            $query->where(function ($q) use ($pegawaiId): void {
                $q->whereHas('sppd', fn ($sq) => $sq->where('user_id', $pegawaiId))
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('user_id', $pegawaiId));
            });
        }

        if (! empty($jenis)) {
            $query->where('jenis_pengeluaran', $jenis);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search): void {
                $q->where('uraian', 'like', "%{$search}%")
                    ->orWhere('jenis_pengeluaran', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhereHas('sppd', function ($sq) use ($search): void {
                        $sq->where('nomor_surat_tugas', 'like', "%{$search}%")
                            ->orWhere('maksud_perjalanan', 'like', "%{$search}%")
                            ->orWhere('kota_tujuan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('agenda', function ($aq) use ($search): void {
                        $aq->where('no_surat_tugas', 'like', "%{$search}%")
                            ->orWhere('tujuan_lain', 'like', "%{$search}%")
                            ->orWhereHas('kegiatan', fn ($kq) => $kq->where('nama', 'like', "%{$search}%"));
                    })
                    ->orWhereHas('sppd.pegawai', fn ($pq) => $pq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('agenda.user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        $pengeluaranList = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => PengeluaranRiil::count(),
            'diajukan' => PengeluaranRiil::whereIn('status_verifikasi', [
                PengeluaranRiil::STATUS_DIAJUKAN,
                PengeluaranRiil::STATUS_DRAFT,
            ])->count(),
            'diverifikasi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DIVERIFIKASI)->count(),
            'revisi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_REVISI)->count(),
            'ditolak' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DITOLAK)->count(),
            'total_nominal_diverifikasi' => PengeluaranRiil::where('status_verifikasi', PengeluaranRiil::STATUS_DIVERIFIKASI)->sum('nominal'),
        ];

        $pegawaiList = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'nip']);

        return view('pimpinan.pengeluaran.verifikasi', [
            'pengeluaranList' => $pengeluaranList,
            'statusAktif' => $status,
            'search' => $search,
            'pegawaiId' => $pegawaiId,
            'jenisAktif' => $jenis,
            'jenisOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
            'pegawaiList' => $pegawaiList,
            'stats' => $stats,
        ]);
    }
}
