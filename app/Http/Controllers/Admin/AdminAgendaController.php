<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Concerns\ManagesAgenda;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAgendaRequest;
use App\Http\Requests\UpdateAgendaRequest;
use App\Models\Agenda;
use App\Models\JenisKepentingan;
use App\Models\Kegiatan;
use App\Models\Tim;
use App\Models\User;
use App\Notifications\AgendaChangedNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminAgendaController extends Controller
{
    use ManagesAgenda;

    /**
     * Display all employee agendas.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Agenda::class);

        $search = trim((string) $request->query('cari', ''));
        $pegawaiId = $request->integer('pegawai');
        $timId = $request->integer('tim');
        $kegiatanId = $request->integer('kegiatan');
        $jenisKepentinganId = $request->integer('jenis_kepentingan');
        $bulan = $this->filterBulan($request);
        $tahun = $this->filterTahun($request);
        $statusLaporan = $this->filterStatusLaporan($request);

        $agenda = Agenda::query()
            ->with(['user.tim', 'kegiatan.tim', 'jenisKepentingan', 'kecamatan'])
            ->withCount('dokumentasi')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $subQuery) use ($search): void {
                    $subQuery->where('no_surat_tugas', 'like', "%{$search}%")
                        ->orWhere('tujuan_lain', 'like', "%{$search}%")
                        ->orWhereHas(
                            'user',
                            fn (Builder $user) => $user
                                ->where('name', 'like', "%{$search}%")
                                ->orWhere('nip', 'like', "%{$search}%")
                        )
                        ->orWhereHas(
                            'kegiatan',
                            fn (Builder $kegiatan) => $kegiatan->where('nama', 'like', "%{$search}%")
                        )
                        ->orWhereHas(
                            'kecamatan',
                            fn (Builder $kecamatan) => $kecamatan->where('nama', 'like', "%{$search}%")
                        );
                });
            })
            ->when($pegawaiId > 0, fn (Builder $query) => $query->where('user_id', $pegawaiId))
            ->when(
                $timId > 0,
                fn (Builder $query) => $query->whereHas(
                    'user',
                    fn (Builder $user) => $user->where('tim_id', $timId)
                )
            )
            ->when($kegiatanId > 0, fn (Builder $query) => $query->where('kegiatan_id', $kegiatanId))
            ->when(
                $jenisKepentinganId > 0,
                fn (Builder $query) => $query->where('jenis_kepentingan_id', $jenisKepentinganId)
            )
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

        return view('admin.agenda.index', [
            ...$this->agendaFormOptions(true),
            'agenda' => $agenda,
            'search' => $search,
            'pegawaiId' => $pegawaiId,
            'timId' => $timId,
            'kegiatanId' => $kegiatanId,
            'jenisKepentinganId' => $jenisKepentinganId,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'statusLaporan' => $statusLaporan,
            'daftarPegawaiFilter' => User::query()
                ->where('role', Role::Pegawai->value)
                ->orderBy('name')
                ->get(['id', 'name', 'nip']),
            'daftarTimFilter' => Tim::query()->orderBy('nama')->get(['id', 'nama']),
            'daftarKegiatanFilter' => Kegiatan::query()->orderBy('nama')->get(['id', 'nama']),
            'daftarJenisKepentinganFilter' => JenisKepentingan::query()
                ->orderBy('nama')
                ->get(['id', 'nama']),
        ]);
    }

    /**
     * Show the form for creating an agenda on behalf of an employee.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', Agenda::class);

        return view('admin.agenda.create', [
            ...$this->agendaFormOptions(true),
            ...$this->agendaFormPrefill($request, true),
        ]);
    }

    /**
     * Store an agenda for any employee.
     */
    public function store(StoreAgendaRequest $request): RedirectResponse
    {
        Gate::authorize('create', Agenda::class);

        $data = $request->validated();
        $data['created_by'] = $request->user()->id;

        $agenda = Agenda::query()->create($data);

        if ((int) $agenda->user_id !== (int) $request->user()->id) {
            $agenda->user?->notify(new AgendaChangedNotification($agenda, 'dibuat'));
        }

        return $this->redirectAfterAgendaSave($agenda, true, true);
    }

    /**
     * Display the detail of any employee agenda.
     */
    public function show(Agenda $agenda): View
    {
        Gate::authorize('view', $agenda);

        $this->muatRelasiAgenda($agenda);

        return view('admin.agenda.show', [
            'agenda' => $agenda,
            'isAdmin' => true,
        ]);
    }

    /**
     * Show the form for editing any employee agenda.
     */
    public function edit(Agenda $agenda): View
    {
        Gate::authorize('update', $agenda);

        $agenda->loadMissing('dokumentasi');

        return view('admin.agenda.edit', [
            ...$this->agendaFormOptions(true, (int) $agenda->user_id),
            'agenda' => $agenda,
        ]);
    }

    /**
     * Update any employee agenda.
     */
    public function update(UpdateAgendaRequest $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('update', $agenda);

        $agenda->update($request->validated());

        if ((int) $agenda->user_id !== (int) $request->user()->id) {
            $agenda->user?->notify(new AgendaChangedNotification($agenda, 'diubah'));
        }

        return $this->redirectAfterAgendaSave($agenda, true, false);
    }

    /**
     * Delete any employee agenda and its documentation files.
     */
    public function destroy(Agenda $agenda): RedirectResponse
    {
        Gate::authorize('delete', $agenda);

        $this->deleteAgendaWithDokumentasi($agenda);

        return redirect()
            ->route('admin.agenda.index')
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
