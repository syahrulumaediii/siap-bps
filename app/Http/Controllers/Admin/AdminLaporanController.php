<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\UnduhLaporanWord;
use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Services\LaporanWordService;
use App\Services\PdfExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class AdminLaporanController extends Controller
{
    use UnduhLaporanWord;

    /**
     * Download an activity report for any agenda as administrator.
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
            return $this->kirimGagalLaporan($exception, 'admin-laporan-kegiatan-'.$agenda->getKey());
        }
    }

    /**
     * Download a local transport report for any agenda as administrator.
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
            return $this->kirimGagalLaporan($exception, 'admin-laporan-translok-'.$agenda->getKey());
        }
    }

    /**
     * Download an activity report as PDF for any agenda as administrator.
     */
    public function laporanKegiatanPdf(Agenda $agenda, PdfExportService $pdfExportService): Response
    {
        Gate::authorize('view', $agenda);

        return $pdfExportService->laporanKegiatan($agenda);
    }

    /**
     * Download a local transport report as PDF for any agenda as administrator.
     */
    public function laporanTranslokPdf(Agenda $agenda, PdfExportService $pdfExportService): Response
    {
        Gate::authorize('view', $agenda);

        return $pdfExportService->laporanTranslok($agenda);
    }
}
