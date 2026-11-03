<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Exports\SpjListExport;
use App\Http\Requests\StoreSpjRequest;
use App\Http\Requests\UpdateSpjRequest;
use App\Http\Requests\UpdateSpjStatusRequest;
use App\Http\Requests\UploadSpjDokumenRequest;
use App\Models\Agenda;
use App\Models\Spj;
use App\Models\SpjDokumen;
use App\Models\Sppd;
use App\Services\AuditLogger;
use App\Services\PdfExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SpjController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Tampilkan daftar SPJ sesuai hak akses role.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Spj::class);

        $user = $request->user();
        $status = $request->query('status');
        $jenisSpj = $request->query('jenis_spj');
        $search = $request->query('search');

        $query = Spj::query()
            ->with(['agenda', 'sppd.user', 'pembuat', 'currentHandler'])
            ->latest('id');

        // Batasi untuk pegawai non-admin/keuangan hanya melihat SPJ miliknya atau terkait agendanya
        if ($user->hasRole(Role::Pegawai) || $user->hasRole(Role::OperatorTim)) {
            $query->where(function ($q) use ($user): void {
                $q->where('created_by', $user->id)
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('user_id', $user->id))
                    ->orWhereHas('sppd', fn ($sq) => $sq->where('user_id', $user->id));
            });
        }

        if (! empty($status) && in_array($status, Spj::ALL_STATUSES, true)) {
            $query->where('status', $status);
        }

        if (! empty($jenisSpj)) {
            $query->where('jenis_spj', $jenisSpj);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_spj', 'like', "%{$search}%")
                    ->orWhereHas('pembuat', fn ($pq) => $pq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('nama_kegiatan', 'like', "%{$search}%"));
            });
        }

        $spjList = $query->paginate(15)->withQueryString();

        return view('spj.index', [
            'spjList' => $spjList,
            'statusAktif' => $status,
            'jenisSpjAktif' => $jenisSpj,
            'search' => $search,
            'semuaStatus' => Spj::ALL_STATUSES,
            'semuaJenisSpj' => Spj::JENIS_SPJ,
        ]);
    }

    /**
     * Tampilkan formulir pembuatan SPJ baru.
     */
    public function create(Request $request): View
    {
        Gate::authorize('create', Spj::class);

        $user = $request->user();
        $sppdId = $request->query('sppd_id');
        $agendaId = $request->query('agenda_id');

        $sppdTerpilih = null;
        if ($sppdId) {
            $sppdTerpilih = Sppd::with(['agenda', 'biaya', 'pengeluaranRiil'])->find($sppdId);
        }

        $agendaTerpilih = null;
        if ($agendaId) {
            $agendaTerpilih = Agenda::find($agendaId);
        } elseif ($sppdTerpilih) {
            $agendaTerpilih = $sppdTerpilih->agenda;
        }

        // Daftar agenda yang dapat dipilih
        $agendaQuery = Agenda::query()->latest('tanggal_mulai');
        if ($user->hasRole(Role::Pegawai)) {
            $agendaQuery->where('user_id', $user->id);
        }
        $agendaOptions = $agendaQuery->take(30)->get();

        // Estimasi nominal
        $nominalDefault = 0;
        if ($sppdTerpilih) {
            $nominalDefault = $sppdTerpilih->totalPengeluaranRiil() > 0
                ? $sppdTerpilih->totalPengeluaranRiil()
                : $sppdTerpilih->totalBiaya();
        }

        return view('spj.create', [
            'agendaOptions' => $agendaOptions,
            'sppdTerpilih' => $sppdTerpilih,
            'agendaTerpilih' => $agendaTerpilih,
            'nominalDefault' => $nominalDefault,
            'jenisSpjOptions' => Spj::JENIS_SPJ,
        ]);
    }

    /**
     * Simpan dokumen SPJ baru ke database.
     */
    public function store(StoreSpjRequest $request): RedirectResponse
    {
        Gate::authorize('create', Spj::class);

        $validated = $request->validated();
        $user = $request->user();

        /** @var Spj $spj */
        $spj = DB::transaction(function () use ($validated, $user): Spj {
            $spj = Spj::create([
                'agenda_id' => $validated['agenda_id'],
                'sppd_id' => $validated['sppd_id'] ?? null,
                'nomor_spj' => $validated['nomor_spj'] ?? null,
                'jenis_spj' => $validated['jenis_spj'],
                'total_diajukan' => $validated['total_diajukan'],
                'status' => Spj::STATUS_DRAFT,
                'created_by' => $user->id,
                'current_handler_id' => $user->id,
            ]);

            // Inisialisasi berkas kelengkapan dokumen standar
            $spj->inisialisasiChecklistDokumen();

            // Catat riwayat status pertama
            $spj->histories()->create([
                'status' => Spj::STATUS_DRAFT,
                'catatan' => 'SPJ dibuat dalam status draft.',
                'diproses_oleh' => $user->id,
                'processed_at' => now(),
            ]);

            $this->auditLogger->catat(
                'spj',
                'tambah',
                $spj,
                null,
                $spj->toArray(),
            );

            return $spj;
        });

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', 'Dokumen SPJ berhasil dibuat. Silakan lengkapi dokumen dan ajukan untuk diperiksa.');
    }

    /**
     * Tampilkan detail pelacakan tracking, berkas checklist, dan riwayat status SPJ.
     */
    public function show(Spj $spj): View
    {
        Gate::authorize('view', $spj);

        $spj->loadMissing([
            'agenda.user',
            'sppd.biaya',
            'sppd.pengeluaranRiil',
            'sppd.kuitansi',
            'pembuat',
            'currentHandler',
            'histories.prosesor',
            'dokumen',
            'approvalHistories.actedBy',
        ]);

        return view('spj.show', [
            'spj' => $spj,
            'dokumenList' => $spj->dokumen,
            'histories' => $spj->histories->sortByDesc('id'),
        ]);
    }

    /**
     * Tampilkan form edit SPJ.
     */
    public function edit(Spj $spj): View
    {
        Gate::authorize('update', $spj);

        $agendaOptions = Agenda::query()->latest('tanggal_mulai')->take(30)->get();

        return view('spj.edit', [
            'spj' => $spj,
            'agendaOptions' => $agendaOptions,
            'jenisSpjOptions' => Spj::JENIS_SPJ,
        ]);
    }

    /**
     * Perbarui data SPJ.
     */
    public function update(UpdateSpjRequest $request, Spj $spj): RedirectResponse
    {
        Gate::authorize('update', $spj);

        $validated = $request->validated();
        $nilaiLama = $spj->toArray();

        $spj->update([
            'agenda_id' => $validated['agenda_id'],
            'sppd_id' => $validated['sppd_id'] ?? null,
            'nomor_spj' => $validated['nomor_spj'] ?? null,
            'jenis_spj' => $validated['jenis_spj'],
            'total_diajukan' => $validated['total_diajukan'],
        ]);

        $this->auditLogger->catat(
            'spj',
            'ubah',
            $spj,
            $nilaiLama,
            $spj->fresh()->toArray(),
        );

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', 'Informasi SPJ berhasil diperbarui.');
    }

    /**
     * Hapus data SPJ.
     */
    public function destroy(Spj $spj): RedirectResponse
    {
        Gate::authorize('delete', $spj);

        $nilaiLama = $spj->toArray();

        // Hapus berkas fisik yang tersimpan
        foreach ($spj->dokumen as $dok) {
            if ($dok->path) {
                Storage::disk('dokumentasi')->delete($dok->path);
            }
        }

        $spj->delete();

        $this->auditLogger->catat(
            'spj',
            'hapus',
            $spj,
            $nilaiLama,
            null,
        );

        return redirect()
            ->route('spj.index')
            ->with('success', 'Dokumen SPJ berhasil dihapus.');
    }

    /**
     * Ajukan SPJ untuk diperiksa verifikator.
     */
    public function ajukan(Request $request, Spj $spj): RedirectResponse
    {
        Gate::authorize('submit', $spj);

        $spj->transisiKe(
            Spj::STATUS_DIAJUKAN,
            $request->input('catatan', 'SPJ diajukan oleh pegawai pelaksana.'),
            $request->user()
        );

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', 'SPJ berhasil diajukan untuk pemeriksaan verifikator.');
    }

    /**
     * Perbarui status SPJ (workflow transisi berwenang).
     */
    public function updateStatus(UpdateSpjStatusRequest $request, Spj $spj): RedirectResponse
    {
        $validated = $request->validated();
        $targetStatus = $validated['status'];
        $user = $request->user();

        // Verifikasi izin transisi berdasarkan status target
        match ($targetStatus) {
            Spj::STATUS_DOKUMEN_DIPERIKSA,
            Spj::STATUS_PERLU_REVISI,
            Spj::STATUS_DIVERIFIKASI => Gate::authorize('verify', $spj),
            Spj::STATUS_DISETUJUI => Gate::authorize('approve', $spj),
            Spj::STATUS_PROSES_PENCAIRAN,
            Spj::STATUS_DICAIRKAN => Gate::authorize('disburse', $spj),
            Spj::STATUS_DITOLAK => $user->can('verify', $spj) || $user->can('approve', $spj)
                ? true
                : Gate::authorize('verify', $spj),
            Spj::STATUS_DIBATALKAN => Gate::authorize('update', $spj),
            default => abort(403, 'Aksi transisi tidak diizinkan.'),
        };

        $totalDisetujui = isset($validated['total_disetujui']) && $validated['total_disetujui'] !== null
            ? (float) $validated['total_disetujui']
            : null;

        $spj->transisiKe(
            $targetStatus,
            $validated['catatan'] ?? null,
            $user,
            $validated['tanggal_pencairan'] ?? null,
            $totalDisetujui
        );

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', "Status SPJ berhasil diperbarui menjadi {$spj->labelStatus()}.");
    }

    /**
     * Unggah berkas dokumen checklist SPJ.
     */
    public function uploadDokumen(UploadSpjDokumenRequest $request, Spj $spj, SpjDokumen $dokumen): RedirectResponse
    {
        abort_unless((int) $dokumen->spj_id === (int) $spj->id, 404);
        Gate::authorize('view', $spj);

        $file = $request->file('berkas');
        $mime = $file->getMimeType() ?? 'application/octet-stream';
        $ekstensi = match ($mime) {
            'image/jpeg', 'image/jpg', 'image/pjpeg' => 'jpg',
            'image/png' => 'png',
            'application/pdf' => 'pdf',
            default => $file->getClientOriginalExtension() ?: 'bin',
        };

        // Hapus file lama jika ada
        if ($dokumen->path && Storage::disk('dokumentasi')->exists($dokumen->path)) {
            Storage::disk('dokumentasi')->delete($dokumen->path);
        }

        $namaSimpan = (string) Str::uuid().'.'.$ekstensi;
        $path = $file->storeAs('spj/'.$spj->id, $namaSimpan, 'dokumentasi');

        $dokumen->update([
            'nama_file' => basename($file->getClientOriginalName()),
            'path' => $path,
            'tipe_file' => $mime,
            'ukuran' => (int) $file->getSize(),
        ]);

        $this->auditLogger->catat(
            'spj',
            'upload_dokumen',
            $spj,
            null,
            ['jenis_dokumen' => $dokumen->jenis_dokumen, 'file' => $dokumen->nama_file],
        );

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', "Berkas '{$dokumen->jenis_dokumen}' berhasil diunggah.");
    }

    /**
     * Unduh berkas dokumen SPJ dari media penyimpanan privat.
     */
    public function downloadDokumen(Spj $spj, SpjDokumen $dokumen): StreamedResponse
    {
        abort_unless((int) $dokumen->spj_id === (int) $spj->id, 404);
        Gate::authorize('downloadDokumen', $spj);

        abort_unless(
            $dokumen->path && Storage::disk('dokumentasi')->exists($dokumen->path),
            404,
            'Berkas dokumen tidak ditemukan di penyimpanan privat.'
        );

        $this->auditLogger->catat(
            'spj',
            'unduh dokumen',
            $spj,
            null,
            ['file' => $dokumen->nama_file],
        );

        return Storage::disk('dokumentasi')->download($dokumen->path, $dokumen->nama_file);
    }

    /**
     * Hapus berkas dari checklist dokumen SPJ.
     */
    public function destroyDokumen(Spj $spj, SpjDokumen $dokumen): RedirectResponse
    {
        abort_unless((int) $dokumen->spj_id === (int) $spj->id, 404);
        Gate::authorize('update', $spj);

        if ($dokumen->path) {
            Storage::disk('dokumentasi')->delete($dokumen->path);
        }

        $dokumen->update([
            'nama_file' => null,
            'path' => null,
            'tipe_file' => null,
            'ukuran' => null,
        ]);

        return redirect()
            ->route('spj.show', $spj)
            ->with('success', "Berkas '{$dokumen->jenis_dokumen}' berhasil dihapus.");
    }

    /**
     * Unduh resume pertanggungjawaban SPJ ke berkas PDF.
     */
    public function unduhPdf(Spj $spj, PdfExportService $pdfService): Response
    {
        Gate::authorize('view', $spj);

        return $pdfService->detailSpj($spj);
    }

    /**
     * Ekspor daftar SPJ ke berkas Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        Gate::authorize('viewAny', Spj::class);

        $user = $request->user();
        $status = $request->query('status');
        $jenisSpj = $request->query('jenis_spj');
        $search = $request->query('search');

        $query = Spj::query()
            ->with(['agenda', 'sppd.user', 'pembuat', 'currentHandler'])
            ->latest('id');

        if ($user->hasRole(Role::Pegawai) || $user->hasRole(Role::OperatorTim)) {
            $query->where(function ($q) use ($user): void {
                $q->where('created_by', $user->id)
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('user_id', $user->id))
                    ->orWhereHas('sppd', fn ($sq) => $sq->where('user_id', $user->id));
            });
        }

        if (! empty($status) && in_array($status, Spj::ALL_STATUSES, true)) {
            $query->where('status', $status);
        }

        if (! empty($jenisSpj)) {
            $query->where('jenis_spj', $jenisSpj);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search): void {
                $q->where('nomor_spj', 'like', "%{$search}%")
                    ->orWhereHas('pembuat', fn ($pq) => $pq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('agenda', fn ($aq) => $aq->where('nama_kegiatan', 'like', "%{$search}%"));
            });
        }

        $spjCollection = $query->get();
        $fileName = 'Daftar_SPJ_'.date('Ymd_His').'.xlsx';

        return Excel::download(new SpjListExport($spjCollection), $fileName);
    }
}
