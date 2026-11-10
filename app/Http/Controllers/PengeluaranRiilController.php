<?php

namespace App\Http\Controllers;

use App\Exports\PengeluaranRiilExport;
use App\Http\Requests\StorePengeluaranRiilRequest;
use App\Http\Requests\UpdatePengeluaranRiilRequest;
use App\Http\Requests\VerifikasiPengeluaranRequest;
use App\Models\BuktiPengeluaran;
use App\Models\PengeluaranRiil;
use App\Models\Sppd;
use App\Services\AuditLogger;
use App\Services\PdfExportService;
use App\Services\PengeluaranRiilWordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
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
     * Tampilkan daftar pengeluaran riil dan kuitansi pada SPPD.
     */
    public function index(Sppd $sppd): View
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $sppd]);

        $sppd->loadMissing([
            'pegawai',
            'agenda',
            'biaya',
            'pengeluaranRiil.bukti',
            'pengeluaranRiil.pembuat',
            'pengeluaranRiil.verifikator',
            'kuitansi.pembuat',
        ]);

        return view('pengeluaran.index', [
            'sppd' => $sppd,
            'pengeluaranRiil' => $sppd->pengeluaranRiil->sortBy('tanggal_pengeluaran'),
            'kuitansiList' => $sppd->kuitansi->sortByDesc('tanggal'),
        ]);
    }

    /**
     * Tampilkan formulir penambahan pengeluaran riil baru.
     */
    public function create(Sppd $sppd): View
    {
        Gate::authorize('create', [PengeluaranRiil::class, $sppd]);

        return view('pengeluaran.create', [
            'sppd' => $sppd,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
        ]);
    }

    /**
     * Simpan data pengeluaran riil baru beserta bukti file privat.
     */
    public function store(StorePengeluaranRiilRequest $request, Sppd $sppd): RedirectResponse
    {
        Gate::authorize('create', [PengeluaranRiil::class, $sppd]);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $storedPaths = [];

        $user = $request->user();
        $isAdmin = $user->isAdmin() || $user->isSuperAdmin();

        try {
            DB::transaction(function () use ($sppd, $validated, $files, $isAdmin, &$storedPaths): void {
                /** @var PengeluaranRiil $pengeluaran */
                $pengeluaran = $sppd->pengeluaranRiil()->create([
                    'tanggal_pengeluaran' => $validated['tanggal_pengeluaran'],
                    'jenis_pengeluaran' => $validated['jenis_pengeluaran'],
                    'uraian' => $validated['uraian'],
                    'nominal' => $validated['nominal'],
                    'lokasi' => $validated['lokasi'] ?? null,
                    'status_verifikasi' => $isAdmin
                        ? PengeluaranRiil::STATUS_DIVERIFIKASI
                        : PengeluaranRiil::STATUS_DIAJUKAN,
                    'verified_by' => $isAdmin ? Auth::id() : null,
                    'verified_at' => $isAdmin ? now() : null,
                    'created_by' => Auth::id(),
                ]);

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
                        'bukti_pengeluaran/' . $sppd->id,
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Pengeluaran riil berhasil dicatat.');
    }

    /**
     * Tampilkan formulir edit pengeluaran riil.
     */
    public function edit(Sppd $sppd, PengeluaranRiil $pengeluaran): View
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
        Gate::authorize('update', $pengeluaran);

        $pengeluaran->loadMissing('bukti');

        return view('pengeluaran.edit', [
            'sppd' => $sppd,
            'pengeluaran' => $pengeluaran,
            'jenisPengeluaranOptions' => PengeluaranRiil::JENIS_PENGELUARAN,
        ]);
    }

    /**
     * Perbarui data pengeluaran riil dan tambahkan file bukti baru jika ada.
     */
    public function update(UpdatePengeluaranRiilRequest $request, Sppd $sppd, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
        Gate::authorize('update', $pengeluaran);

        $validated = $request->validated();
        $files = array_values($request->file('bukti', []));
        $nilaiLama = $pengeluaran->toArray();
        $storedPaths = [];

        $user = $request->user();
        $isAdmin = $user->isAdmin() || $user->isSuperAdmin();

        try {
            DB::transaction(function () use ($pengeluaran, $sppd, $validated, $files, $nilaiLama, $isAdmin, &$storedPaths): void {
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
                        'bukti_pengeluaran/' . $sppd->id,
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Pengeluaran riil berhasil diperbarui.');
    }

    /**
     * Hapus pengeluaran riil beserta bukti fisiknya.
     */
    public function destroy(Sppd $sppd, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Pengeluaran riil berhasil dihapus.');
    }

    /**
     * Verifikasi satu pengeluaran riil (setujui / revisi / tolak).
     */
    public function verifikasi(VerifikasiPengeluaranRequest $request, Sppd $sppd, PengeluaranRiil $pengeluaran): RedirectResponse
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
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
            $aksiAudit,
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
    public function downloadBukti(Sppd $sppd, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): StreamedResponse
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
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
    public function destroyBukti(Sppd $sppd, PengeluaranRiil $pengeluaran, BuktiPengeluaran $bukti): RedirectResponse
    {
        abort_unless((int) $pengeluaran->sppd_id === (int) $sppd->id, 404);
        abort_unless((int) $bukti->pengeluaran_riil_id === (int) $pengeluaran->id, 404);
        Gate::authorize('update', $pengeluaran);

        Storage::disk('dokumentasi')->delete($bukti->path);
        $bukti->delete();

        return redirect()
            ->back()
            ->with('success', 'Berkas bukti berhasil dihapus.');
    }

    /**
     * Unduh dokumen Word Daftar Pengeluaran Riil untuk SPPD ini.
     */
    public function unduhWord(Sppd $sppd): BinaryFileResponse
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $sppd]);

        $filePath = $this->wordService->generateDaftarPengeluaran($sppd);
        $fileName = 'Daftar_Pengeluaran_Riil_SPPD_' . Str::slug($sppd->nomor_sppd ?: (string) $sppd->id) . '.docx';

        $this->auditLogger->catat(
            'pengeluaran',
            'unduh dokumen',
            $sppd,
            null,
            ['jenis' => 'daftar_pengeluaran_riil_word'],
        );

        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Unduh berkas PDF Daftar Pengeluaran Riil untuk SPPD ini.
     */
    public function unduhPdf(Sppd $sppd, PdfExportService $pdfService): Response
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $sppd]);

        $this->auditLogger->catat(
            'pengeluaran',
            'unduh dokumen',
            $sppd,
            null,
            ['jenis' => 'daftar_pengeluaran_riil_pdf'],
        );

        return $pdfService->pengeluaranRiil($sppd);
    }

    /**
     * Ekspor daftar pengeluaran riil SPPD ke berkas Excel.
     */
    public function exportExcel(Sppd $sppd): BinaryFileResponse
    {
        Gate::authorize('viewAny', [PengeluaranRiil::class, $sppd]);

        $pengeluaran = $sppd->pengeluaranRiil()->oldest('tanggal_pengeluaran')->get();
        $fileName = 'Pengeluaran_Riil_SPPD_' . Str::slug($sppd->nomor_sppd ?: (string) $sppd->id) . '.xlsx';

        return Excel::download(new PengeluaranRiilExport($pengeluaran), $fileName);
    }
}
