<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ManagesAgenda;
use App\Http\Requests\StoreAgendaRequest;
use App\Http\Requests\UpdateAgendaRequest;
use App\Models\Agenda;
use App\Models\Kegiatan;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AgendaController extends Controller
{
    use ManagesAgenda;

    /**
     * Display the authenticated employee's agendas.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Agenda::class);

        $search = trim((string) $request->query('cari', ''));
        $bulan = $this->filterBulan($request);
        $tahun = $this->filterTahun($request);
        $kegiatanId = $request->integer('kegiatan');
        $statusLaporan = $this->filterStatusLaporan($request);

        $agenda = Agenda::query()
            ->where('user_id', $request->user()->id)
            ->with(['kegiatan', 'jenisKepentingan', 'kecamatan'])
            ->withCount('dokumentasi')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->whereHas(
                        'kegiatan',
                        fn (Builder $kegiatan) => $kegiatan->where('nama', 'like', "%{$search}%")
                    )
                        ->orWhere('no_surat_tugas', 'like', "%{$search}%")
                        ->orWhere('tujuan_lain', 'like', "%{$search}%")
                        ->orWhereHas(
                            'kecamatan',
                            fn (Builder $kecamatan) => $kecamatan->where('nama', 'like', "%{$search}%")
                        );
                });
            })
            ->when($kegiatanId > 0, fn (Builder $query) => $query->where('kegiatan_id', $kegiatanId))
            ->when(
                $statusLaporan === 'belum',
                fn (Builder $query) => $query->tanpaLaporan()
            )
            ->when(
                $statusLaporan === 'sudah',
                fn (Builder $query) => $query->denganLaporan()
            )
            ->when(
                $bulan > 0 || $tahun > 0,
                fn (Builder $query) => $this->terapkanFilterPeriode($query, $bulan, $tahun)
            )
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pegawai.agenda.index', [
            'agenda' => $agenda,
            'search' => $search,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'kegiatanId' => $kegiatanId,
            'statusLaporan' => $statusLaporan,
            'daftarKegiatanFilter' => Kegiatan::query()->orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    /**
     * Show the form for creating an agenda.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', Agenda::class);

        return view('pegawai.agenda.create', [
            ...$this->agendaFormOptions(false),
            ...$this->agendaFormPrefill($request, false),
        ]);
    }

    /**
     * Store a new agenda for the authenticated employee.
     */
    public function store(StoreAgendaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Agenda::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['created_by'] = $request->user()->id;

        $agenda = Agenda::query()->create($data);

        return $this->redirectAfterAgendaSave($agenda, false, true);
    }

    /**
     * Display an agenda owned by the authenticated employee.
     */
    public function show(Request $request, Agenda $agenda): View
    {
        Gate::authorize('view', $agenda);

        $this->muatRelasiAgenda($agenda);

        return view('pegawai.agenda.show', [
            'agenda' => $agenda,
            'isAdmin' => false,
        ]);
    }

    /**
     * Show the form for editing an agenda.
     */
    public function edit(Agenda $agenda): View
    {
        Gate::authorize('update', $agenda);

        $agenda->loadMissing('dokumentasi');

        return view('pegawai.agenda.edit', [
            ...$this->agendaFormOptions(false),
            'agenda' => $agenda,
        ]);
    }

    /**
     * Update an agenda owned by the authenticated employee.
     */
    public function update(UpdateAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('update', $agenda);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $agenda->update($data);

        return $this->redirectAfterAgendaSave($agenda, false, false);
    }

    /**
     * Delete an agenda and all of its documentation files.
     */
    public function destroy(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('delete', $agenda);

        $this->deleteAgendaWithDokumentasi($agenda);

        return redirect()
            ->route('agenda.index')
            ->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * Load all relations required by the agenda detail page.
     */
    private function muatRelasiAgenda(Agenda $agenda): void
    {
        $agenda->pastikanPengeluaranDanKuitansiTersinkron();

        $agenda->loadMissing([
            'user.tim',
            'kegiatan.tim',
            'kegiatan.ketuaTim',
            'jenisKepentingan',
            'kecamatan',
            'createdBy',
            'dokumentasi',
            'pengeluaranRiil',
            'kuitansi',
        ]);
    }

    /**
     * Ambil filter bulan yang valid.
     */
    private function filterBulan(Request $request): int
    {
        $bulan = $request->integer('bulan');

        return $bulan >= 1 && $bulan <= 12 ? $bulan : 0;
    }

    /**
     * Ambil filter tahun yang valid.
     */
    private function filterTahun(Request $request): int
    {
        $tahun = $request->integer('tahun');

        if ($tahun < 2000 || $tahun > 2100) {
            return 0;
        }

        return $tahun;
    }

    /**
     * Ambil filter status laporan yang valid.
     */
    private function filterStatusLaporan(Request $request): string
    {
        $status = (string) $request->query('status_laporan', '');

        return match ($status) {
            'belum', 'belum_diisi' => 'belum',
            'sudah', 'sudah_diisi' => 'sudah',
            default => '',
        };
    }

    /**
     * Terapkan filter bulan/tahun berbasis irisan rentang tanggal.
     */
    private function terapkanFilterPeriode(Builder $query, int $bulan, int $tahun): Builder
    {
        if ($bulan > 0) {
            $tahun = $tahun > 0 ? $tahun : now()->year;
            $mulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $selesai = $mulai->copy()->endOfMonth();

            return $query->beririsanDengan(
                $mulai->toDateString(),
                $selesai->toDateString(),
            );
        }

        return $query->beririsanDengan(
            $tahun.'-01-01',
            $tahun.'-12-31',
        );
    }
}
