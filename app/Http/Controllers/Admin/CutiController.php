<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCutiRequest;
use App\Http\Requests\UpdateCutiRequest;
use App\Models\Cuti;
use App\Models\User;
use App\Notifications\CutiStatusNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CutiController extends Controller
{
    /**
     * Daftar jenis cuti awal yang tersedia pada form.
     */
    private const JENIS_CUTI = [
        'Cuti Tahunan',
        'Cuti Sakit',
        'Cuti Alasan Penting',
        'Cuti Melahirkan',
        'Lainnya',
    ];

    /**
     * Display all employee leave records.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('cari', ''));
        $jenisCuti = trim((string) $request->query('jenis_cuti', ''));
        $bulan = $this->filterBulan($request);
        $tahun = $this->filterTahun($request);

        $cuti = Cuti::query()
            ->with(['user', 'createdBy'])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereHas('user', function (Builder $user) use ($search): void {
                    $user->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->when($jenisCuti !== '', fn (Builder $query) => $query->where('jenis_cuti', $jenisCuti))
            ->when(
                $bulan > 0 || $tahun > 0,
                fn (Builder $query) => $this->terapkanFilterPeriode($query, $bulan, $tahun)
            )
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.cuti.index', [
            'cuti' => $cuti,
            'search' => $search,
            'jenisCuti' => $jenisCuti,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'daftarJenisCuti' => self::JENIS_CUTI,
        ]);
    }

    /**
     * Show the form for creating a leave record.
     */
    public function create(): View
    {
        return view('admin.cuti.create', [
            'pegawaiOptions' => $this->pegawaiOptions(),
            'daftarJenisCuti' => self::JENIS_CUTI,
        ]);
    }

    /**
     * Store a new leave record.
     */
    public function store(StoreCutiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $data['status'] = Cuti::STATUS_DISETUJUI;
        $data['disetujui_oleh'] = $request->user()->id;
        $data['disetujui_pada'] = now();

        $cuti = Cuti::query()->create($data);

        $cuti->user?->notify(new CutiStatusNotification($cuti, 'dibuat'));

        return redirect()
            ->route('admin.cuti.index')
            ->with('success', 'Data cuti berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a leave record.
     */
    public function edit(Cuti $cuti): View
    {
        return view('admin.cuti.edit', [
            'cuti' => $cuti,
            'pegawaiOptions' => $this->pegawaiOptions((int) $cuti->user_id),
            'daftarJenisCuti' => self::JENIS_CUTI,
        ]);
    }

    /**
     * Update a leave record.
     */
    public function update(UpdateCutiRequest $request, Cuti $cuti): RedirectResponse
    {
        $cuti->update($request->validated());

        $cuti->user?->notify(new CutiStatusNotification($cuti, 'diubah'));

        return redirect()
            ->route('admin.cuti.index')
            ->with('success', 'Data cuti berhasil diperbarui.');
    }

    /**
     * Delete a leave record.
     */
    public function destroy(Cuti $cuti): RedirectResponse
    {
        $user = $cuti->user;
        $user?->notify(new CutiStatusNotification($cuti, 'dihapus'));

        $cuti->delete();

        return redirect()
            ->route('admin.cuti.index')
            ->with('success', 'Data cuti berhasil dihapus.');
    }

    /**
     * Get searchable employee options.
     *
     * @return array<int, array{value: string, label: string, nip: string, search: string}>
     */
    private function pegawaiOptions(?int $includeUserId = null): array
    {
        return User::query()
            ->where('role', Role::Pegawai->value)
            ->where(function ($query) use ($includeUserId): void {
                $query->where('is_active', true);

                if ($includeUserId !== null) {
                    $query->orWhereKey($includeUserId);
                }
            })
            ->orderBy('name')
            ->get(['id', 'name', 'nip'])
            ->map(fn (User $user): array => [
                'value' => (string) $user->id,
                'label' => $user->name.' - '.$user->nip,
                'nip' => (string) $user->nip,
                'search' => $user->name.' '.$user->nip,
            ])
            ->values()
            ->all();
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
     * Terapkan filter bulan/tahun pada rentang cuti.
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
