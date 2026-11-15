<?php

namespace App\Http\Controllers;

use App\Exports\PengeluaranRiilExport;
use App\Http\Requests\StorePengeluaranRiilRequest;
use App\Http\Requests\UpdatePengeluaranRiilRequest;
use App\Http\Requests\VerifikasiPengeluaranRequest;
use App\Models\Agenda;
use App\Models\BuktiPengeluaran;
use App\Models\Kuitansi;
use App\Models\PengeluaranRiil;
use App\Services\AuditLogger;
use App\Services\PdfExportService;
use App\Services\PengeluaranRiilWordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PengeluaranRiilController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly PengeluaranRiilWordService $wordService,
    ) {}

    /**
     * Resolusi target konteks: Agenda.
     *
     * @return array{0: Agenda, 1: null}
     */
    private function resolveTarget(Request $request): array
    {
        $routeAgenda = $request->route('agenda');
        if ($routeAgenda instanceof Agenda) {
            return [$routeAgenda, null];
        }
        if (! empty($routeAgenda)) {
            /** @var Agenda $agenda */
            $agenda = Agenda::findOrFail($routeAgenda);
            return [$agenda, null];
        }

        abort(404, 'Agenda kegiatan tidak ditemukan.');
    }

    /**
     * Redirect kembali ke halaman daftar pengeluaran riil.
     */
    private function redirectToIndex(Request $request, ?Agenda $agenda, mixed $sppd, string $message): RedirectResponse
    {
        return redirect()
            ->route('agenda.pengeluaran.index', $agenda)
            ->with('success', $message);
    }

    /**
     * Tampilkan daftar pengeluaran riil dan kuitansi pada Agenda.
     */
    public function index(Request $request): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('viewAny', [PengeluaranRiil::class, $agenda]);

        $agenda->pastikanPengeluaranDanKuitansiTersinkron();
        $agenda->loadMissing([
            'user',
            'kegiatan',
            'kecamatan',
        ]);

        $pengeluaranRiil = PengeluaranRiil::query()
            ->with(['bukti', 'pembuat', 'verifikator'])
            ->where('agenda_id', $agenda->id)
            ->get()
            ->sortBy('tanggal_pengeluaran');

        $kuitansiList = Kuitansi::query()
            ->with(['pembuat'])
            ->where('agenda_id', $agenda->id)
            ->get()
            ->sortByDesc('tanggal');

        return view('pegawai.pengeluaran.index', [
            'agenda' => $agenda,
            'sppd' => null,
            'pengeluaranRiil' => $pengeluaranRiil,
            'kuitansiList' => $kuitansiList,
        ]);
    }

    /**
     * Tampilkan formulir penambahan pengeluaran riil baru.
     */
    public function create(Request $request): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('create', [PengeluaranRiil::class, $target]);

        return view('pegawai.pengeluaran.create', [
            'agenda' => $agenda,
            'sppd' => $sppd,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
        ]);
    }

    /**
     * Simpan data pengeluaran riil baru beserta bukti file privat.
     */
    public function store(StorePengeluaranRiilRequest $request): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('create', [PengeluaranRiil::class, $target]);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $storedPaths = [];

        $user = $request->user();
        $isAdmin = $user->isAdmin() || $user->isSuperAdmin();

        try {
            DB::transaction(function () use ($agenda, $sppd, $target, $validated, $files, $isAdmin, &$storedPaths): void {
                /** @var PengeluaranRiil $pengeluaran */
                $pengeluaran = $target->pengeluaranRiil()->create([
                    'agenda_id' => $agenda?->id,
                    'tanggal_pengeluaran' => $validated['tanggal_pengeluaran'],
                    'jenis_pengeluaran' => $validated['jenis_pengeluaran'],
                    'uraian' => $validated['uraian'],
                    'nominal' => $validated['nominal'],
                    'lokasi' => $validated['lokasi'] ?? null,
                    'status_verifikasi' => $isAdmin
                        ? PengeluaranRiil::STATUS_DIVERIFIKASI
                        : PengeluaranRiil::STATUS_DRAFT,
                    'verified_by' => $isAdmin ? Auth::id() : null,
                    'verified_at' => $isAdmin ? now() : null,
                    'created_by' => Auth::id(),
                ]);

                $folderSub = $agenda ? 'agenda_' . $agenda->id : 'sppd_' . ($sppd?->id ?? '1');

                foreach ($files as $file) {
                    $mime = $file->getMimeType() ?? 'application/octet-stream';
                    $ekstensi = match ($mime) {
                        'image/jpeg', 'image/jpg', 'image/pjpeg' => 'jpg',
                        'image/png' => 'png',
                        'application/pdf' => 'pdf',
                        default => $file->getClientOriginalExtension() ?: 'bin',
                    };

                    $namaSimpan = (string) Str::uuid() . '.' . $ekstensi;
                    $path = $file->storeAs(
                        'bukti_pengeluaran/' . $folderSub,
                        $namaSimpan,
                        'dokumentasi'
                    );

                    if ($path === false) {
                        throw new RuntimeException('Gagal menyimpan file bukti ke direktori privat.');
                    }

                    $storedPaths[] = $path;

                    $pengeluaran->bukti()->create([
                        'nama_file' => basename($file->getClientOriginalName()),
                        'path' => $path,
                        'tipe_file' => $mime,
                        'ukuran' => (int) $file->getSize(),
                    ]);
                }

                $this->auditLogger->catat(
                    'pengeluaran',
                    'tambah',
                    $pengeluaran,
                    null,
                    $pengeluaran->toArray(),
                );
            });
        } catch (Throwable $e) {
            if ($storedPaths !== []) {
                Storage::disk('dokumentasi')->delete($storedPaths);
            }

            throw $e;
        }

        if ($agenda) {
            app(\App\Services\AgendaPengeluaranSyncService::class)->sinkronkanNominalKuitansi($agenda);
        }

        return $this->redirectToIndex($request, $agenda, $sppd, 'Pengeluaran riil berhasil dicatat.');
    }

    /**
     * Tampilkan formulir edit pengeluaran riil.
     */
    public function edit(Request $request, $param, PengeluaranRiil $pengeluaran): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('update', $pengeluaran);

        $pengeluaran->loadMissing('bukti');

        return view('pegawai.pengeluaran.edit', [
            'agenda' => $agenda,
            'sppd' => $sppd,
            'pengeluaran' => $pengeluaran,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
        ]);
    }

    /**
     * Perbarui data pengeluaran riil dan tambahkan file bukti baru jika ada.
     */
    public function update(UpdatePengeluaranRiilRequest $request, $param, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('update', $pengeluaran);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $nilaiLama = $pengeluaran->toArray();
        $storedPaths = [];

        $user = $request->user();
        $isAdmin = $user->isAdmin() || $user->isSuperAdmin();

        try {
            DB::transaction(function () use ($pengeluaran, $agenda, $sppd, $validated, $files, $nilaiLama, $isAdmin, &$storedPaths): void {
                $statusVerifikasi = $pengeluaran->status_verifikasi;
                if (! $isAdmin && in_array($pengeluaran->status_verifikasi, [
                    PengeluaranRiil::STATUS_DRAFT,
                    PengeluaranRiil::STATUS_REVISI,
                    PengeluaranRiil::STATUS_DITOLAK,
                ], true)) {
                    $statusVerifikasi = PengeluaranRiil::STATUS_DIAJUKAN;
                } elseif ($isAdmin && $pengeluaran->status_verifikasi === PengeluaranRiil::STATUS_DRAFT) {
                    $statusVerifikasi = PengeluaranRiil::STATUS_DIVERIFIKASI;
                }

                $pengeluaran->update([
                    'tanggal_pengeluaran' => $validated['tanggal_pengeluaran'],
                    'jenis_pengeluaran' => $validated['jenis_pengeluaran'],
                    'uraian' => $validated['uraian'],
                    'nominal' => $validated['nominal'],
                    'lokasi' => $validated['lokasi'] ?? null,
                    'status_verifikasi' => $statusVerifikasi,
                ]);

                $folderSub = $agenda ? 'agenda_' . $agenda->id : 'sppd_' . ($sppd?->id ?? '1');

                foreach ($files as $file) {
                    $mime = $file->getMimeType() ?? 'application/octet-stream';
                    $ekstensi = match ($mime) {
                        'image/jpeg', 'image/jpg', 'image/pjpeg' => 'jpg',
                        'image/png' => 'png',
                        'application/pdf' => 'pdf',
                        default => $file->getClientOriginalExtension() ?: 'bin',
                    };

                    $namaSimpan = (string) Str::uuid() . '.' . $ekstensi;
                    $path = $file->storeAs(
                        'bukti_pengeluaran/' . $folderSub,
                        $namaSimpan,
                        'dokumentasi'
                    );

                    if ($path === false) {
                        throw new RuntimeException('Gagal menyimpan file bukti ke direktori privat.');
                    }

                    $storedPaths[] = $path;

                    $pengeluaran->bukti()->create([
                        'nama_file' => basename($file->getClientOriginalName()),
                        'path' => $path,
                        'tipe_file' => $mime,
                        'ukuran' => (int) $file->getSize(),
                    ]);
                }

                $this->auditLogger->catat(
                    'pengeluaran',
                    'ubah',
                    $pengeluaran,
                    $nilaiLama,
                    $pengeluaran->fresh()->toArray(),
                );
            });
        } catch (Throwable $e) {
            if ($storedPaths !== []) {
                Storage::disk('dokumentasi')->delete($storedPaths);
            }

            throw $e;
        }

        if ($agenda) {
            app(\App\Services\AgendaPengeluaranSyncService::class)->sinkronkanNominalKuitansi($agenda);
        }

        return $this->redirectToIndex($request, $agenda, $sppd, 'Pengeluaran riil berhasil diperbarui.');
    }

    /**
     * Hapus pengeluaran riil beserta bukti fisiknya.
     */
    public function destroy(Request $request, $param, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('delete', $pengeluaran);

        $nilaiLama = $pengeluaran->toArray();

        foreach ($pengeluaran->bukti as $bukti) {
            Storage::disk('dokumentasi')->delete($bukti->path);
        }

        $pengeluaran->delete();

        $this->auditLogger->catat(
            'pengeluaran',
            'hapus',
            $pengeluaran,
            $nilaiLama,
            null,
        );

        if ($agenda) {
            app(\App\Services\AgendaPengeluaranSyncService::class)->sinkronkanNominalKuitansi($agenda);
        }

        return $this->redirectToIndex($request, $agenda, $sppd, 'Pengeluaran riil berhasil dihapus.');
    }

    /**
     * Verifikasi satu pengeluaran riil (setujui / revisi / tolak).
     */
    public function verifikasi(VerifikasiPengeluaranRequest $request, $param, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        Gate::authorize('verify', $pengeluaran);

        $validated = $request->validated();
        $nilaiLama = $pengeluaran->toArray();

        $pengeluaran->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'catatan_verifikator' => $validated['catatan_verifikator'] ?? null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $aksiAudit = match ($validated['status_verifikasi']) {
            PengeluaranRiil::STATUS_DIVERIFIKASI => 'verifikasi',
            PengeluaranRiil::STATUS_REVISI => 'revisi',
            PengeluaranRiil::STATUS_DITOLAK => 'tolak',
            default => 'verifikasi',
        };

        $this->auditLogger->catat(
            'pengeluaran',
            'verifikasi',
            $pengeluaran,
            $nilaiLama,
            $pengeluaran->fresh()->toArray(),
        );

        return redirect()
            ->back()
            ->with('success', 'Status verifikasi pengeluaran riil berhasil diperbarui.');
    }

    /**
     * Unduh file bukti fisik pengeluaran secara privat.
     */
    public function downloadBukti(Request $request, $param, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): StreamedResponse
    {
        abort_unless((int) $bukti->pengeluaran_riil_id === (int) $pengeluaran->id, 404);
        Gate::authorize('view', $pengeluaran);

        abort_unless(
            Storage::disk('dokumentasi')->exists($bukti->path),
            404,
            'Berkas bukti tidak ditemukan pada media penyimpanan privat.'
        );

        $this->auditLogger->catat(
            'pengeluaran',
            'unduh dokumen',
            $bukti,
            null,
            ['file' => $bukti->nama_file],
        );

        return Storage::disk('dokumentasi')->download($bukti->path, $bukti->nama_file);
    }

    /**
     * Hapus satu berkas bukti fisik dari pengeluaran riil.
     */
    public function destroyBukti(Request $request, $param, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): RedirectResponse
    {
        abort_unless((int) $bukti->pengeluaran_riil_id === (int) $pengeluaran->id, 404);
        Gate::authorize('update', $pengeluaran);

        Storage::disk('dokumentasi')->delete($bukti->path);
        $bukti->delete();

        return redirect()
            ->back()
            ->with('success', 'Berkas bukti berhasil dihapus.');
    }

    /**
     * Unduh dokumen Word Daftar Pengeluaran Riil.
     */
    public function unduhWord(Request $request): BinaryFileResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('viewAny', [PengeluaranRiil::class, $target]);

        $filePath = $this->wordService->generateDaftarPengeluaran($target);
        $fileName = 'Daftar_Pengeluaran_Riil_' . ($agenda ? 'Agenda_' . $agenda->id : 'SPPD_' . Str::slug($sppd->nomor_sppd ?: (string) $sppd->id)) . '.docx';

        $this->auditLogger->catat(
            'pengeluaran',
            'unduh dokumen',
            $target,
            null,
            ['jenis' => 'daftar_pengeluaran_riil_word'],
        );

        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Unduh berkas PDF Daftar Pengeluaran Riil.
     */
    public function unduhPdf(Request $request, PdfExportService $pdfService): Response
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('viewAny', [PengeluaranRiil::class, $target]);

        $this->auditLogger->catat(
            'pengeluaran',
            'unduh dokumen',
            $target,
            null,
            ['jenis' => 'daftar_pengeluaran_riil_pdf'],
        );

        return $pdfService->pengeluaranRiil($target);
    }

    /**
     * Ekspor daftar pengeluaran riil ke berkas Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('viewAny', [PengeluaranRiil::class, $target]);

        $pengeluaran = $target->pengeluaranRiil()->oldest('tanggal_pengeluaran')->get();
        $fileName = 'Pengeluaran_Riil_' . ($agenda ? 'Agenda_' . $agenda->id : 'SPPD_' . Str::slug($sppd->nomor_sppd ?: (string) $sppd->id)) . '.xlsx';

        return Excel::download(new PengeluaranRiilExport($pengeluaran), $fileName);
    }
}
