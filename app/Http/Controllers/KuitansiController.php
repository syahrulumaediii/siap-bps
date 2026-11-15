<?php

namespace App\Http\Controllers;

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
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class KuitansiController extends Controller
{
    public function __construct(
        private readonly AuditLogger $auditLogger,
        private readonly KuitansiWordService $wordService,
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
     * Redirect kembali ke halaman pengeluaran riil.
     */
    private function redirectToIndex(Request $request, ?Agenda $agenda, mixed $sppd, string $message): RedirectResponse
    {
        return redirect()
            ->route('agenda.pengeluaran.index', $agenda)
            ->with('success', $message);
    }

    /**
     * Tampilkan formulir pembuatan kuitansi pembayaran.
     */
    public function create(Request $request): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('create', [Kuitansi::class, $agenda]);

        $agenda->loadMissing(['user', 'kegiatan', 'kecamatan', 'pengeluaranRiil']);
        $nominalDefault = $agenda->totalPengeluaranRiil();
        $penerimaDefault = $agenda->user?->name ?? '';
        $keteranganDefault = 'Biaya Pelaksanaan ' . ($agenda->kegiatan?->nama ?? 'Kegiatan') . ' ke ' . $agenda->tujuanLabel();

        return view('pegawai.kuitansi.create', [
            'agenda' => $agenda,
            'sppd' => null,
            'nominalDefault' => $nominalDefault,
            'penerimaDefault' => $penerimaDefault,
            'keteranganDefault' => $keteranganDefault,
        ]);
    }

    /**
     * Simpan data kuitansi pembayaran baru.
     */
    public function store(StoreKuitansiRequest $request): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        $target = $agenda ?: $sppd;
        Gate::authorize('create', [Kuitansi::class, $target]);

        $validated = $request->validated();
        $nominal = (float) $validated['nominal'];
        $terbilang = ! empty($validated['terbilang']) ? $validated['terbilang'] : Terbilang::make($nominal);

        /** @var Kuitansi $kuitansi */
        $kuitansi = $target->kuitansi()->create([
            'agenda_id' => $agenda?->id,
            'nomor_kuitansi' => $validated['nomor_kuitansi'] ?? null,
            'tanggal' => $validated['tanggal'],
            'penerima' => $validated['penerima'],
            'nominal' => $nominal,
            'terbilang' => $terbilang,
            'keterangan' => $validated['keterangan'],
            'status' => Kuitansi::STATUS_DRAFT,
            'created_by' => auth()->id(),
        ]);

        $this->auditLogger->catat(
            'kuitansi',
            'tambah',
            $kuitansi,
            null,
            $kuitansi->toArray(),
        );

        return $this->redirectToIndex($request, $agenda, $sppd, 'Kuitansi pembayaran berhasil dibuat.');
    }

    /**
     * Tampilkan pratinjau detail kuitansi pembayaran.
     */
    public function show(Request $request, $param, Kuitansi $kuitansi): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('view', $kuitansi);

        $kuitansi->loadMissing(['agenda.user', 'pembuat']);

        return view('pegawai.kuitansi.show', [
            'agenda' => $agenda,
            'sppd' => $sppd,
            'kuitansi' => $kuitansi,
        ]);
    }

    /**
     * Tampilkan formulir edit kuitansi pembayaran.
     */
    public function edit(Request $request, $param, Kuitansi $kuitansi): View
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('update', $kuitansi);

        return view('pegawai.kuitansi.edit', [
            'agenda' => $agenda,
            'sppd' => $sppd,
            'kuitansi' => $kuitansi,
        ]);
    }

    /**
     * Perbarui data kuitansi pembayaran.
     */
    public function update(UpdateKuitansiRequest $request, $param, Kuitansi $kuitansi): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('update', $kuitansi);

        $validated = $request->validated();
        $nominal = (float) $validated['nominal'];
        $terbilang = ! empty($validated['terbilang']) ? $validated['terbilang'] : Terbilang::make($nominal);
        $nilaiLama = $kuitansi->toArray();

        $kuitansi->update([
            'nomor_kuitansi' => $validated['nomor_kuitansi'] ?? null,
            'tanggal' => $validated['tanggal'],
            'penerima' => $validated['penerima'],
            'nominal' => $nominal,
            'terbilang' => $terbilang,
            'keterangan' => $validated['keterangan'],
        ]);

        $this->auditLogger->catat(
            'kuitansi',
            'ubah',
            $kuitansi,
            $nilaiLama,
            $kuitansi->fresh()->toArray(),
        );

        return $this->redirectToIndex($request, $agenda, $sppd, 'Kuitansi pembayaran berhasil diperbarui.');
    }

    /**
     * Hapus kuitansi pembayaran.
     */
    public function destroy(Request $request, $param, Kuitansi $kuitansi): RedirectResponse
    {
        [$agenda, $sppd] = $this->resolveTarget($request);
        Gate::authorize('delete', $kuitansi);

        $nilaiLama = $kuitansi->toArray();
        $kuitansi->delete();

        $this->auditLogger->catat(
            'kuitansi',
            'hapus',
            $kuitansi,
            $nilaiLama,
            null,
        );

        return $this->redirectToIndex($request, $agenda, $sppd, 'Kuitansi pembayaran berhasil dihapus.');
    }

    /**
     * Unduh berkas Word dokumen kuitansi resmi.
     */
    public function unduhWord(Request $request, $param, Kuitansi $kuitansi): BinaryFileResponse
    {
        Gate::authorize('view', $kuitansi);

        $filePath = $this->wordService->generateWord($kuitansi);
        $fileName = 'Kuitansi_' . Str::slug($kuitansi->nomor_kuitansi ?: (string) $kuitansi->id) . '.docx';

        $this->auditLogger->catat(
            'kuitansi',
            'unduh dokumen',
            $kuitansi,
            null,
            ['jenis' => 'kuitansi_word'],
        );

        return response()->download($filePath, $fileName)->deleteFileAfterSend(true);
    }

    /**
     * Unduh berkas PDF dokumen kuitansi resmi.
     */
    public function unduhPdf(Request $request, $param, Kuitansi $kuitansi, PdfExportService $pdfService): Response
    {
        Gate::authorize('view', $kuitansi);

        $this->auditLogger->catat(
            'kuitansi',
            'unduh dokumen',
            $kuitansi,
            null,
            ['jenis' => 'kuitansi_pdf'],
        );

        return $pdfService->kuitansi($kuitansi);
    }
}
