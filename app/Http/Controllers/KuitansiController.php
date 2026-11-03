<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKuitansiRequest;
use App\Http\Requests\UpdateKuitansiRequest;
use App\Models\Kuitansi;
use App\Models\Sppd;
use App\Services\AuditLogger;
use App\Services\KuitansiWordService;
use App\Services\PdfExportService;
use App\Support\Terbilang;
use Illuminate\Http\RedirectResponse;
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
     * Tampilkan formulir pembuatan kuitansi pembayaran SPPD.
     */
    public function create(Sppd $sppd): View
    {
        Gate::authorize('create', [Kuitansi::class, $sppd]);

        $sppd->loadMissing(['pegawai', 'biaya', 'pengeluaranRiil']);

        // Default nominal dari total pengeluaran riil jika ada, atau total biaya SPPD
        $nominalDefault = $sppd->totalPengeluaranRiil() > 0
            ? $sppd->totalPengeluaranRiil()
            : $sppd->totalBiaya();

        return view('kuitansi.create', [
            'sppd' => $sppd,
            'nominalDefault' => $nominalDefault,
            'penerimaDefault' => $sppd->pegawai?->name ?? '',
            'keteranganDefault' => 'Biaya Perjalanan Dinas '.$sppd->maksud_perjalanan.' ke '.$sppd->kota_tujuan,
        ]);
    }

    /**
     * Simpan data kuitansi pembayaran baru.
     */
    public function store(StoreKuitansiRequest $request, Sppd $sppd): RedirectResponse
    {
        Gate::authorize('create', [Kuitansi::class, $sppd]);

        $validated = $request->validated();
        $nominal = (float) $validated['nominal'];
        $terbilang = ! empty($validated['terbilang']) ? $validated['terbilang'] : Terbilang::make($nominal);

        /** @var Kuitansi $kuitansi */
        $kuitansi = $sppd->kuitansi()->create([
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Kuitansi pembayaran berhasil dibuat.');
    }

    /**
     * Tampilkan pratinjau detail kuitansi pembayaran.
     */
    public function show(Sppd $sppd, Kuitansi $kuitansi): View
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
        Gate::authorize('view', $kuitansi);

        $sppd->loadMissing(['pegawai', 'pejabatPemberiTugas']);

        return view('kuitansi.show', [
            'sppd' => $sppd,
            'kuitansi' => $kuitansi,
        ]);
    }

    /**
     * Tampilkan formulir edit kuitansi pembayaran.
     */
    public function edit(Sppd $sppd, Kuitansi $kuitansi): View
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
        Gate::authorize('update', $kuitansi);

        return view('kuitansi.edit', [
            'sppd' => $sppd,
            'kuitansi' => $kuitansi,
        ]);
    }

    /**
     * Perbarui data kuitansi pembayaran.
     */
    public function update(UpdateKuitansiRequest $request, Sppd $sppd, Kuitansi $kuitansi): RedirectResponse
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Kuitansi pembayaran berhasil diperbarui.');
    }

    /**
     * Hapus kuitansi pembayaran.
     */
    public function destroy(Sppd $sppd, Kuitansi $kuitansi): RedirectResponse
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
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

        return redirect()
            ->route('sppd.pengeluaran.index', $sppd)
            ->with('success', 'Kuitansi pembayaran berhasil dihapus.');
    }

    /**
     * Unduh berkas Word dokumen kuitansi resmi.
     */
    public function unduhWord(Sppd $sppd, Kuitansi $kuitansi): BinaryFileResponse
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
        Gate::authorize('view', $kuitansi);

        $filePath = $this->wordService->generateKuitansi($kuitansi);
        $fileName = 'Kuitansi_SPPD_'.Str::slug($kuitansi->nomor_kuitansi ?: (string) $kuitansi->id).'.docx';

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
    public function unduhPdf(Sppd $sppd, Kuitansi $kuitansi, PdfExportService $pdfService): Response
    {
        abort_unless((int) $kuitansi->sppd_id === (int) $sppd->id, 404);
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
