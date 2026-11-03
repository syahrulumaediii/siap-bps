<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\UnduhLaporanWord;
use App\Models\Agenda;
use App\Services\LaporanWordService;
use App\Services\PdfExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class LaporanController extends Controller
{
    use UnduhLaporanWord;

    /**
     * Download the activity report for an agenda visible to the user.
     */
    public function laporanKegiatan(Agenda $agenda, LaporanWordService $laporanWordService): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('view', $agenda);

        try {
            $path = $laporanWordService->generateLaporanKegiatan($agenda);

            return $this->kirimUnduhanWord(
                $path,
                $laporanWordService->namaFileLaporanKegiatan($agenda)
            );
        } catch (Throwable $exception) {
            return $this->kirimGagalLaporan($exception, 'laporan-kegiatan-'.$agenda->getKey());
        }
    }

    /**
     * Download the local transport report for an agenda visible to the user.
     */
    public function laporanTranslok(Agenda $agenda, LaporanWordService $laporanWordService): BinaryFileResponse|RedirectResponse
    {
        Gate::authorize('view', $agenda);

        try {
            $path = $laporanWordService->generateLaporanTranslok($agenda);

            return $this->kirimUnduhanWord(
                $path,
                $laporanWordService->namaFileLaporanTranslok($agenda)
            );
        } catch (Throwable $exception) {
            return $this->kirimGagalLaporan($exception, 'laporan-translok-'.$agenda->getKey());
        }
    }

    /**
     * Download the activity report as PDF.
     */
    public function laporanKegiatanPdf(Agenda $agenda, PdfExportService $pdfExportService): Response
    {
        Gate::authorize('view', $agenda);

        return $pdfExportService->laporanKegiatan($agenda);
    }

    /**
     * Download the local transport report as PDF.
     */
    public function laporanTranslokPdf(Agenda $agenda, PdfExportService $pdfExportService): Response
    {
        Gate::authorize('view', $agenda);

        return $pdfExportService->laporanTranslok($agenda);
    }
}
