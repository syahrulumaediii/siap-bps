<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKuitansiRequest;
use App\Http\Requests\UpdateKuitansiRequest;
use App\Models\Agenda;
use App\Models\Kuitansi;
use App\Services\AuditLogger;
use App\Services\KuitansiWordService;
use App\Services\PdfExportService;
use App\Support\Terbilang;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminKuitansiController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly KuitansiWordService $wordService,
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
     * Tampilkan formulir pembuatan kuitansi pembayaran baru (Admin).
     */
    public function create(Request $request): View
    {
        $agenda = $this->resolveAgenda($request);
        Gate::authorize('create', [Kuitansi::class, $agenda]);

        $agenda->loadMissing(['user', 'kegiatan', 'kecamatan', 'pengeluaranRiil']);
        $nominalDefault = $agenda->totalPengeluaranRiil();
        $penerimaDefault = $agenda->user?->name ?? '';
        $keteranganDefault = 'Biaya Pelaksanaan ' . ($agenda->kegiatan?->nama ?? 'Kegiatan') . ' ke ' . $agenda->tujuanLabel();

        return view('admin.kuitansi.create', [
            'agenda' => $agenda,
            'nominalDefault' => $nominalDefault,
            'penerimaDefault' => $penerimaDefault,
            'keteranganDefault' => $keteranganDefault,
            'isAdmin' => true,
        ]);
    }

    /**
     * Simpan data kuitansi pembayaran baru (Admin).
     */
    public function store(StoreKuitansiRequest $request): RedirectResponse
    {
        $agenda = $this->resolveAgenda($request);
        Gate::authorize('create', [Kuitansi::class, $agenda]);

        $validated = $request->validated();
        $nominal = (float) $validated['nominal'];
        $terbilang = ! empty($validated['terbilang']) ? $validated['terbilang'] : Terbilang::make($nominal);

        /** @var Kuitansi $kuitansi */
        $kuitansi = $agenda->kuitansi()->create([
            'agenda_id' => $agenda->id,
            'nomor_kuitansi' => $validated['nomor_kuitansi'],
            'tanggal' => $validated['tanggal'],
            'penerima' => $validated['penerima'],
            'nominal' => $nominal,
            'terbilang' => $terbilang,
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => Kuitansi::STATUS_DRAFT,
            'created_by' => Auth::id(),
        ]);

        $this->auditLogger->catat(
            'kuitansi',
            'tambah',
            $kuitansi,
            null,
            $kuitansi->toArray()
        );

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', 'Kuitansi pembayaran berhasil diterbitkan.');
    }

    /**
     * Tampilkan lembar kuitansi pembayaran resmi (Admin).
     */
    public function show(Request $request, Agenda $agenda, Kuitansi $kuitansi): View
    {
        Gate::authorize('view', $kuitansi);

        $agenda->loadMissing(['user', 'kegiatan', 'kecamatan']);
        $kuitansi->loadMissing(['pembuat']);

        return view('admin.kuitansi.show', [
            'agenda' => $agenda,
            'kuitansi' => $kuitansi,
            'isAdmin' => true,
        ]);
    }

    /**
     * Tampilkan formulir ubah kuitansi pembayaran (Admin).
     */
    public function edit(Request $request, Agenda $agenda, Kuitansi $kuitansi): View
    {
        Gate::authorize('update', $kuitansi);

        $agenda->loadMissing(['user', 'kegiatan', 'kecamatan']);

        return view('admin.kuitansi.edit', [
            'agenda' => $agenda,
            'kuitansi' => $kuitansi,
            'isAdmin' => true,
        ]);
    }

    /**
     * Perbarui data kuitansi pembayaran (Admin).
     */
    public function update(UpdateKuitansiRequest $request, Agenda $agenda, Kuitansi $kuitansi): RedirectResponse
    {
        Gate::authorize('update', $kuitansi);

        $validated = $request->validated();
        $nominal = (float) $validated['nominal'];
        $terbilang = ! empty($validated['terbilang']) ? $validated['terbilang'] : Terbilang::make($nominal);
        $oldData = $kuitansi->toArray();

        $kuitansi->update([
            'nomor_kuitansi' => $validated['nomor_kuitansi'],
            'tanggal' => $validated['tanggal'],
            'penerima' => $validated['penerima'],
            'nominal' => $nominal,
            'terbilang' => $terbilang,
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => $validated['status'] ?? $kuitansi->status,
        ]);

        $this->auditLogger->catat(
            'kuitansi',
            'ubah',
            $kuitansi,
            $oldData,
            $kuitansi->fresh()->toArray()
        );

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', 'Data kuitansi pembayaran berhasil diperbarui.');
    }

    /**
     * Hapus data kuitansi pembayaran (Admin).
     */
    public function destroy(Request $request, Agenda $agenda, Kuitansi $kuitansi): RedirectResponse
    {
        Gate::authorize('delete', $kuitansi);

        $oldData = $kuitansi->toArray();
        $nomor = $kuitansi->nomor_kuitansi;

        $kuitansi->delete();

        $this->auditLogger->catat(
            'kuitansi',
            'hapus',
            $kuitansi,
            $oldData,
            null
        );

        return redirect()
            ->route('admin.agenda.pengeluaran.index', $agenda)
            ->with('success', "Kuitansi {$nomor} berhasil dihapus.");
    }

    /**
     * Unduh lembar kuitansi pembayaran resmi dalam format Word (.docx).
     */
    public function unduhWord(Request $request, Agenda $agenda, Kuitansi $kuitansi): BinaryFileResponse
    {
        Gate::authorize('view', $kuitansi);

        $filePath = $this->wordService->generateWord($kuitansi, $agenda);
        $fileName = 'Kuitansi_' . str_replace(['/', '\\', ' '], '_', $kuitansi->nomor_kuitansi ?: 'draft') . '.docx';

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Unduh lembar kuitansi pembayaran resmi dalam format PDF.
     */
    public function unduhPdf(Request $request, Agenda $agenda, Kuitansi $kuitansi, PdfExportService $pdfService): Response
    {
        Gate::authorize('view', $kuitansi);

        return $pdfService->exportKuitansiPdf($kuitansi);
    }
}
