<?php

namespace App\Http\Controllers;

use App\Models\Cuti;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CutiSayaController extends Controller
{
    /**
     * Display the authenticated employee's leave records.
     */
    public function index(Request $request): View
    {
        $bulan = $request->integer('bulan');
        $bulan = $bulan >= 1 && $bulan <= 12 ? $bulan : 0;

        $tahun = $request->integer('tahun');
        $tahun = $tahun >= 2000 && $tahun <= 2100 ? $tahun : 0;

        $cuti = Cuti::query()
            ->where('user_id', $request->user()->id)
            ->when(
                $bulan > 0 || $tahun > 0,
                fn (Builder $query) => $this->terapkanFilterPeriode($query, $bulan, $tahun)
            )
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('cuti-saya.index', [
            'cuti' => $cuti,
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]);
    }

    /**
     * Terapkan filter bulan/tahun pada cuti milik pengguna.
     */
    private function terapkanFilterPeriode(Builder $query, int $bulan, int $tahun): Builder
    {
        if ($bulan > 0) {
            $tahun = $tahun > 0 ? $tahun : now()->year;
            $mulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $selesai = $mulai->copy()->endOfMonth();

            return $query
                ->whereDate('tanggal_mulai', '<=', $selesai->toDateString())
                ->whereDate('tanggal_selesai', '>=', $mulai->toDateString());
        }

        return $query
            ->whereDate('tanggal_mulai', '<=', $tahun.'-12-31')
            ->whereDate('tanggal_selesai', '>=', $tahun.'-01-01');
    }
}
