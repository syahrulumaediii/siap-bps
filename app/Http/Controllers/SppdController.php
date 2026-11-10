<?php

namespace App\Http\Controllers;

use App\Enums\ApprovalStatus;
use App\Enums\Role;
use App\Exports\SppdListExport;
use App\Http\Requests\StoreSppdRequest;
use App\Http\Requests\UpdateSppdRequest;
use App\Models\Agenda;
use App\Models\Sppd;
use App\Models\SppdBiaya;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\PdfExportService;
use App\Services\SppdWordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class SppdController extends Controller
{
    /**
     * Display a listing of the SPPD documents.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Sppd::class);

        $user = $request->user();
        $status = (string) $request->query('status', '');
        $search = (string) $request->query('search', '');
        $bulan = (string) $request->query('bulan', '');
        $tahun = (string) $request->query('tahun', '');

        $baseCountQuery = Sppd::query();
        if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all') && ! $user->isPanelUser()) {
            $baseCountQuery->where(function ($sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        $totalSemua = (clone $baseCountQuery)->count();
        $totalDiajukan = (clone $baseCountQuery)->where('status', ApprovalStatus::Diajukan)->count();
        $totalDisetujui = (clone $baseCountQuery)->where('status', ApprovalStatus::Disetujui)->count();

        $daftarStatus = array_values(array_filter(
            ApprovalStatus::cases(),
            fn (ApprovalStatus $item): bool => $item !== ApprovalStatus::Draft
        ));

        $query = Sppd::query()
            ->with(['agenda.kegiatan', 'user', 'createdBy'])
            ->withSum('biaya', 'jumlah');

        // Batasi pegawai biasa hanya dapat melihat SPPD miliknya atau yang dibuatnya
        if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all') && ! $user->isPanelUser()) {
            $query->where(function ($sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        if ($status !== '' && in_array($status, array_column(ApprovalStatus::cases(), 'value'), true)) {
            $query->where('status', $status);
        }

        if ($bulan !== '') {
            $query->whereMonth('tanggal_berangkat', (int) $bulan);
        }

        if ($tahun !== '') {
            $query->whereYear('tanggal_berangkat', (int) $tahun);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('nomor_surat_tugas', 'like', "%{$search}%")
                    ->orWhere('kota_tujuan', 'like', "%{$search}%")
                    ->orWhere('maksud_perjalanan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%");
                    });
            });
        }

        $sppdList = $query->latest('id')->paginate(15)->withQueryString();

        return view('sppd.index', [
            'sppdList' => $sppdList,
            'status' => $status,
            'search' => $search,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'daftarStatus' => $daftarStatus,
            'totalSemua' => $totalSemua,
            'totalDiajukan' => $totalDiajukan,
            'totalDisetujui' => $totalDisetujui,
        ]);
    }

    /**
     * Show the form for creating a new SPPD.
     */
    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $agendaId = $request->query('agenda_id');
        $agenda = null;

        if ($agendaId) {
            $agenda = Agenda::query()->with(['user', 'kegiatan', 'kecamatan', 'sppd'])->findOrFail($agendaId);

            if ($agenda->sppd) {
                return redirect()
                    ->route('sppd.show', $agenda->sppd)
                    ->with('info', 'Agenda ini sudah memiliki SPPD.');
            }
        }

        Gate::authorize('create', [Sppd::class, $agenda]);

        // Daftar agenda yang dapat dipilih (yang belum memiliki SPPD)
        $agendaQuery = Agenda::query()
            ->with(['kegiatan', 'user'])
            ->whereDoesntHave('sppd');

        if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all')) {
            $agendaQuery->where(function ($sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        $daftarAgenda = $agendaQuery->latest('tanggal_mulai')->limit(50)->get();

        // Pejabat pemberi tugas (pimpinan atau admin)
        $daftarPejabat = User::query()
            ->aktif()
            ->whereIn('role', [Role::Admin->value, Role::Pimpinan->value])
            ->orderBy('name')
            ->get();

        // Pegawai yang bisa dipilih
        $daftarPegawai = ($user->isAdmin() || $user->hasPermission('sppd.view-all'))
            ? User::query()->aktif()->orderBy('name')->get()
            : collect([$user]);

        return view('sppd.create', [
            'agendaTerpilih' => $agenda,
            'daftarAgenda' => $daftarAgenda,
            'daftarPejabat' => $daftarPejabat,
            'daftarPegawai' => $daftarPegawai,
            'jenisBiayaStandar' => SppdBiaya::JENIS_BIAYA,
        ]);
    }

    /**
     * Store a newly created SPPD in storage.
     */
    public function store(StoreSppdRequest $request, ApprovalWorkflowService $workflow): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();
        $langsungDisetujui = $user->isAdmin() || $user->isSuperAdmin();

        $sppd = DB::transaction(function () use ($validated, $user, $langsungDisetujui, $workflow) {
            $sppd = Sppd::query()->create([
                'agenda_id' => $validated['agenda_id'],
                'nomor_surat_tugas' => $validated['nomor_surat_tugas'] ?? null,
                'user_id' => $validated['user_id'],
                'pejabat_pemberi_tugas_id' => $validated['pejabat_pemberi_tugas_id'] ?? null,
                'kota_asal' => $validated['kota_asal'],
                'kota_tujuan' => $validated['kota_tujuan'],
                'tanggal_berangkat' => $validated['tanggal_berangkat'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'alat_angkut' => $validated['alat_angkut'] ?? null,
                'maksud_perjalanan' => $validated['maksud_perjalanan'],
                'tingkat_biaya' => $validated['tingkat_biaya'] ?? null,
                'status' => $langsungDisetujui ? ApprovalStatus::Disetujui : ApprovalStatus::Diajukan,
                'submitted_at' => now(),
                'approved_at' => $langsungDisetujui ? now() : null,
                'created_by' => $user->id,
            ]);

            if (! empty($validated['biaya']) && is_array($validated['biaya'])) {
                foreach ($validated['biaya'] as $item) {
                    if (empty($item['jenis_biaya']) || ! isset($item['volume']) || ! isset($item['tarif'])) {
                        continue;
                    }

                    $sppd->biaya()->create([
                        'jenis_biaya' => $item['jenis_biaya'],
                        'volume' => (float) $item['volume'],
                        'satuan' => $item['satuan'] ?? null,
                        'tarif' => (float) $item['tarif'],
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);
                }
            }

            if ($langsungDisetujui) {
                $workflow->setujuiLangsungOlehAdmin('sppd', $sppd, $user);
            } else {
                // Otomatis ajukan untuk verifikasi administrator saat dibuat oleh pegawai
                $workflow->submit('sppd', $sppd, $user, 'Pengajuan SPPD baru.');
            }

            return $sppd;
        });

        return redirect()
            ->route('sppd.show', $sppd)
            ->with('success', $langsungDisetujui ? 'Data SPPD berhasil dibuat dan langsung disetujui.' : 'Data SPPD berhasil dibuat dan diajukan untuk verifikasi.');
    }

    /**
     * Display the specified SPPD.
     */
    public function show(Sppd $sppd, ApprovalWorkflowService $workflow): View
    {
        Gate::authorize('view', $sppd);

        $sppd->load([
            'agenda.kegiatan',
            'agenda.kecamatan',
            'user.tim',
            'pejabatPemberiTugas',
            'createdBy',
            'biaya',
            'kuitansi',
        ]);

        $status = $workflow->getStatusSaatIni('sppd', $sppd);
        $langkah = $workflow->langkahSaatIni('sppd', $sppd);
        $riwayat = $workflow->getRiwayat('sppd', $sppd);
        $pengguna = request()->user();

        $dapatBertindak = ($langkah !== null) && (
            $pengguna->isAdmin()
            || $pengguna->isSuperAdmin()
            || ($pengguna->role === $langkah->role_penyetuju && $sppd->user_id !== $pengguna->id && $sppd->created_by !== $pengguna->id)
        );

        return view('sppd.show', [
            'sppd' => $sppd,
            'status' => $status,
            'langkah' => $langkah,
            'riwayat' => $riwayat,
            'dapatBertindak' => $dapatBertindak,
        ]);
    }

    /**
     * Show the form for editing the specified SPPD.
     */
    public function edit(Sppd $sppd): View
    {
        Gate::authorize('update', $sppd);

        $sppd->load(['agenda.kegiatan', 'user', 'biaya']);

        $daftarPejabat = User::query()
            ->aktif()
            ->whereIn('role', [Role::Admin->value, Role::Pimpinan->value])
            ->orderBy('name')
            ->get();

        return view('sppd.edit', [
            'sppd' => $sppd,
            'daftarPejabat' => $daftarPejabat,
            'jenisBiayaStandar' => SppdBiaya::JENIS_BIAYA,
        ]);
    }

    /**
     * Update the specified SPPD in storage.
     */
    public function update(UpdateSppdRequest $request, Sppd $sppd): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $sppd) {
            $sppd->update([
                'nomor_surat_tugas' => $validated['nomor_surat_tugas'] ?? null,
                'pejabat_pemberi_tugas_id' => $validated['pejabat_pemberi_tugas_id'] ?? null,
                'kota_asal' => $validated['kota_asal'],
                'kota_tujuan' => $validated['kota_tujuan'],
                'tanggal_berangkat' => $validated['tanggal_berangkat'],
                'tanggal_kembali' => $validated['tanggal_kembali'],
                'alat_angkut' => $validated['alat_angkut'] ?? null,
                'maksud_perjalanan' => $validated['maksud_perjalanan'],
                'tingkat_biaya' => $validated['tingkat_biaya'] ?? null,
            ]);

            // Sync rincian biaya
            $sppd->biaya()->delete();

            if (! empty($validated['biaya']) && is_array($validated['biaya'])) {
                foreach ($validated['biaya'] as $item) {
                    if (empty($item['jenis_biaya']) || ! isset($item['volume']) || ! isset($item['tarif'])) {
                        continue;
                    }

                    $sppd->biaya()->create([
                        'jenis_biaya' => $item['jenis_biaya'],
                        'volume' => (float) $item['volume'],
                        'satuan' => $item['satuan'] ?? null,
                        'tarif' => (float) $item['tarif'],
                        'keterangan' => $item['keterangan'] ?? null,
                    ]);
                }
            }
        });

        return redirect()
            ->route('sppd.show', $sppd)
            ->with('success', 'Data SPPD berhasil diperbarui.');
    }

    /**
     * Remove the specified SPPD from storage.
     */
    public function destroy(Sppd $sppd): RedirectResponse
    {
        Gate::authorize('delete', $sppd);

        $sppd->delete();

        return redirect()
            ->route('sppd.index')
            ->with('success', 'Data SPPD berhasil dihapus.');
    }

    /**
     * Submit an SPPD into its approval workflow.
     */
    public function ajukan(
        Sppd $sppd,
        Request $request,
        ApprovalWorkflowService $workflow
    ): RedirectResponse {
        Gate::authorize('submit', $sppd);

        $catatan = $request->input('catatan');
        $workflow->submit('sppd', $sppd, $request->user(), $catatan);

        return redirect()
            ->route('sppd.show', $sppd)
            ->with('success', 'SPPD berhasil diajukan untuk verifikasi.');
    }

    /**
     * Download the SPPD Word document.
     */
    public function unduhWord(Sppd $sppd, SppdWordService $wordService): BinaryFileResponse
    {
        Gate::authorize('download', $sppd);

        $path = $wordService->generateSppdWord($sppd);
        $nomor = $sppd->nomor_surat_tugas ?: $sppd->agenda?->no_surat_tugas;
        $namaFile = 'SPPD-' . Str::slug($nomor ?: 'agenda-' . $sppd->agenda_id) . '-' . Str::slug($sppd->user?->name ?: 'pegawai') . '.docx';

        return response()->download($path, $namaFile, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Download the SPPD as PDF.
     */
    public function unduhPdf(Sppd $sppd, PdfExportService $pdfService): Response
    {
        Gate::authorize('download', $sppd);

        return $pdfService->sppd($sppd);
    }

    /**
     * Export the filtered list of SPPDs to Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('viewAny', Sppd::class);

        $user = $request->user();
        $status = (string) $request->query('status', '');
        $search = (string) $request->query('search', '');
        $bulan = (string) $request->query('bulan', '');
        $tahun = (string) $request->query('tahun', '');

        $query = Sppd::query()
            ->with(['agenda.kegiatan', 'user', 'createdBy', 'pejabatPemberiTugas', 'biaya'])
            ->withSum('biaya', 'jumlah');

        if (! $user->isAdmin() && ! $user->hasPermission('sppd.view-all') && ! $user->isPanelUser()) {
            $query->where(function ($sub) use ($user) {
                $sub->where('user_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        if ($status !== '' && in_array($status, array_column(ApprovalStatus::cases(), 'value'), true)) {
            $query->where('status', $status);
        }

        if ($bulan !== '') {
            $query->whereMonth('tanggal_berangkat', (int) $bulan);
        }

        if ($tahun !== '') {
            $query->whereYear('tanggal_berangkat', (int) $tahun);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('nomor_surat_tugas', 'like', "%{$search}%")
                    ->orWhere('kota_tujuan', 'like', "%{$search}%")
                    ->orWhere('maksud_perjalanan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%");
                    });
            });
        }

        $sppdCollection = $query->latest('id')->get();
        $fileName = 'Daftar_SPPD_' . date('Ymd_His') . '.xlsx';

        return Excel::download(new SppdListExport($sppdCollection), $fileName);
    }
}
