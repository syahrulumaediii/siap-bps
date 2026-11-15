<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PengeluaranRiilExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePengeluaranRiilRequest;
use App\Http\Requests\UpdatePengeluaranRiilRequest;
use App\Http\Requests\VerifikasiPengeluaranRequest;
use App\Models\Agenda;
use App\Models\BuktiPengeluaran;
use App\Models\Kuitansi;
use App\Models\PengeluaranRiil;
use App\Services\AgendaPengeluaranSyncService;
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

class AdminPengeluaranRiilController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly PengeluaranRiilWordService $wordService,
    ) {}

    /**
     * Resolusi Agenda dari parameter rute.
     */
    private function resolveAgenda(Request $request): Agenda
    {
        $routeAgenda = $request->route('agenda');
        if ($routeAgenda instanceof Agenda) {
            return $routeAgenda;
        }

        if (! empty($routeAgenda)) {
            return Agenda::findOrFail($routeAgenda);
        }

        abort(404, 'Agenda kegiatan tidak ditemukan.');
    }

    /**
     * Tampilkan daftar pengeluaran riil dan kuitansi agenda untuk admin.
     */
    public function index(Request $request): View
    {
        $agenda = $this->resolveAgenda($request);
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

        return view('admin.pengeluaran.index', [
            'agenda' => $agenda,
            'pengeluaranRiil' => $pengeluaranRiil,
            'kuitansiList' => $kuitansiList,
            'isAdmin' => true,
        ]);
    }

    /**
     * Tampilkan formulir penambahan pengeluaran riil baru (Admin).
     */
    public function create(Request $request): View
    {
        $agenda = $this->resolveAgenda($request);
        Gate::authorize('create', [PengeluaranRiil::class, $agenda]);

        return view('admin.pengeluaran.create', [
            'agenda' => $agenda,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
            'isAdmin' => true,
        ]);
    }

    /**
     * Simpan data pengeluaran riil baru (Admin).
     */
    public function store(StorePengeluaranRiilRequest $request): RedirectResponse
    {
        $agenda = $this->resolveAgenda($request);
        Gate::authorize('create', [PengeluaranRiil::class, $agenda]);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $storedPaths = [];

        try {
            DB::transaction(function () use ($agenda, $validated, $files, &$storedPaths): void {
                /** @var PengeluaranRiil $pengeluaran */
                $pengeluaran = $agenda->pengeluaranRiil()->create([
                    'agenda_id' => $agenda->id,
                    'tanggal_pengeluaran' => $validated['tanggal_pengeluaran'],
                    'jenis_pengeluaran' => $validated['jenis_pengeluaran'],
                    'uraian' => $validated['uraian'],
                    'nominal' => $validated['nominal'],
                    'lokasi' => $validated['lokasi'] ?? null,
                    'status_verifikasi' => PengeluaranRiil::STATUS_DIVERIFIKASI,
                    'verified_by' => Auth::id(),
                    'verified_at' => now(),
                    'created_by' => Auth::id(),
                ]);

                $folderSub = 'agenda_' . $agenda->id;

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

                    $storedPaths[] = $path;

                    $pengeluaran->bukti()->create([
                        'nama_file' => $file->getClientOriginalName(),
                        'path' => $path,
                        'mime_type' => $mime,
                        'ukuran' => $file->getSize(),
                    ]);
                }

                $this->auditLogger->catat(
                    'pengeluaran',
                    'tambah',
                    $pengeluaran,
                    null,
                    $pengeluaran->toArray()
                );
            });
        } catch (Throwable $e) {
            foreach ($storedPaths as $p) {
                Storage::disk('dokumentasi')->delete($p);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan pengeluaran riil: ' . $e->getMessage());
        }

        AgendaPengeluaranSyncService::sinkronkanNominalKuitansi($agenda);

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', 'Pengeluaran riil berhasil dicatat dan diverifikasi.');
    }

    /**
     * Tampilkan formulir edit pengeluaran riil (Admin).
     */
    public function edit(Request $request, Agenda $agenda, PengeluaranRiil $pengeluaran): View
    {
        Gate::authorize('update', $pengeluaran);

        $pengeluaran->loadMissing(['bukti', 'pembuat', 'verifikator']);

        return view('admin.pengeluaran.edit', [
            'agenda' => $agenda,
            'pengeluaran' => $pengeluaran,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
            'isAdmin' => true,
        ]);
    }

    /**
     * Perbarui data pengeluaran riil (Admin).
     */
    public function update(UpdatePengeluaranRiilRequest $request, Agenda $agenda, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        Gate::authorize('update', $pengeluaran);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $oldData = $pengeluaran->toArray();
        $storedPaths = [];

        try {
            DB::transaction(function () use ($agenda, $pengeluaran, $validated, $files, $oldData, &$storedPaths): void {
                $pengeluaran->update([
                    'tanggal_pengeluaran' => $validated['tanggal_pengeluaran'],
                    'jenis_pengeluaran' => $validated['jenis_pengeluaran'],
                    'uraian' => $validated['uraian'],
                    'nominal' => $validated['nominal'],
                    'lokasi' => $validated['lokasi'] ?? null,
                ]);

                $folderSub = 'agenda_' . $agenda->id;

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

                    $storedPaths[] = $path;

                    $pengeluaran->bukti()->create([
                        'nama_file' => $file->getClientOriginalName(),
                        'path' => $path,
                        'mime_type' => $mime,
                        'ukuran' => $file->getSize(),
                    ]);
                }

                $this->auditLogger->catat(
                    'pengeluaran',
                    'ubah',
                    $pengeluaran,
                    $oldData,
                    $pengeluaran->fresh()->toArray()
                );
            });
        } catch (Throwable $e) {
            foreach ($storedPaths as $p) {
                Storage::disk('dokumentasi')->delete($p);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui pengeluaran riil: ' . $e->getMessage());
        }

        AgendaPengeluaranSyncService::sinkronkanNominalKuitansi($agenda);

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', 'Data pengeluaran riil berhasil diperbarui.');
    }

    /**
     * Hapus data pengeluaran riil (Admin).
     */
    public function destroy(Request $request, Agenda $agenda, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        Gate::authorize('delete', $pengeluaran);

        $oldData = $pengeluaran->toArray();

        try {
            DB::transaction(function () use ($agenda, $pengeluaran, $oldData): void {
                foreach ($pengeluaran->bukti as $b) {
                    if (Storage::disk('dokumentasi')->exists($b->path)) {
                        Storage::disk('dokumentasi')->delete($b->path);
                    }
                    $b->delete();
                }

                $pengeluaran->delete();

                $this->auditLogger->catat(
                    'pengeluaran',
                    'hapus',
                    $pengeluaran,
                    $oldData,
                    null
                );
            });
        } catch (Throwable $e) {
            return back()->with('error', 'Gagal menghapus pengeluaran riil: ' . $e->getMessage());
        }

        AgendaPengeluaranSyncService::sinkronkanNominalKuitansi($agenda);

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', 'Pengeluaran riil berhasil dihapus.');
    }

    /**
     * Verifikasi status pengeluaran riil (Admin).
     */
    public function verifikasi(VerifikasiPengeluaranRequest $request, Agenda $agenda, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        Gate::authorize('verify', $pengeluaran);

        $action = $request->input('action');
        $catatan = $request->input('catatan');
        $oldData = $pengeluaran->toArray();

        $status = match ($action) {
            'setujui' => PengeluaranRiil::STATUS_DIVERIFIKASI,
            'tolak' => PengeluaranRiil::STATUS_DITOLAK,
            'revisi' => PengeluaranRiil::STATUS_REVISI,
            default => throw new RuntimeException('Aksi verifikasi tidak valid.'),
        };

        $pengeluaran->update([
            'status_verifikasi' => $status,
            'catatan_verifikator' => $catatan,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $this->auditLogger->catat(
            'pengeluaran',
            'verifikasi',
            $pengeluaran,
            $oldData,
            $pengeluaran->fresh()->toArray()
        );

        AgendaPengeluaranSyncService::sinkronkanNominalKuitansi($agenda);

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', "Status pengeluaran riil berhasil diubah menjadi: {$status}.");
    }

    /**
     * Unduh file bukti pengeluaran privat (Admin).
     */
    public function downloadBukti(Request $request, Agenda $agenda, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): StreamedResponse|BinaryFileResponse
    {
        Gate::authorize('view', $pengeluaran);

        if ((int) $bukti->pengeluaran_riil_id !== (int) $pengeluaran->id) {
            abort(404, 'Bukti pengeluaran tidak cocok.');
        }

        if (! Storage::disk('dokumentasi')->exists($bukti->path)) {
            abort(404, 'Berkas fisik bukti pengeluaran tidak ditemukan di storage.');
        }

        return Storage::disk('dokumentasi')->download($bukti->path, $bukti->nama_file);
    }

    /**
     * Hapus berkas bukti pengeluaran (Admin).
     */
    public function destroyBukti(Request $request, Agenda $agenda, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): RedirectResponse
    {
        Gate::authorize('update', $pengeluaran);

        if ((int) $bukti->pengeluaran_riil_id !== (int) $pengeluaran->id) {
            abort(404, 'Bukti tidak ditemukan.');
        }

        if (Storage::disk('dokumentasi')->exists($bukti->path)) {
            Storage::disk('dokumentasi')->delete($bukti->path);
        }

        $bukti->delete();

        return redirect()
            ->route('admin.agenda.pengeluaran.edit', [$agenda, $pengeluaran])
            ->with('success', 'Berkas bukti berhasil dihapus.');
    }

    /**
     * Unduh berkas resmi Daftar Pengeluaran Riil dalam format Word (.docx).
     */
    public function unduhWord(Request $request, Agenda $agenda): BinaryFileResponse
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $agenda]);

        $filePath = $this->wordService->generate($agenda);
        $fileName = 'Daftar_Pengeluaran_Riil_Agenda_' . $agenda->id . '.docx';

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Unduh berkas resmi Daftar Pengeluaran Riil dalam format PDF.
     */
    public function unduhPdf(Request $request, Agenda $agenda, PdfExportService $pdfService): Response
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $agenda]);

        return $pdfService->exportPengeluaranRiilPdf($agenda);
    }

    /**
     * Ekspor rekap pengeluaran riil kegiatan ke Excel (.xlsx).
     */
    public function exportExcel(Request $request, Agenda $agenda): BinaryFileResponse
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $agenda]);

        $filename = 'Pengeluaran_Riil_Agenda_' . $agenda->id . '.xlsx';

        return Excel::download(new PengeluaranRiilExport($agenda, null), $filename);
    }
}
