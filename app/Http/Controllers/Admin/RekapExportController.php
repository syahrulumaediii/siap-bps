<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapJenisKepentinganExport;
use App\Exports\RekapKegiatanExport;
use App\Exports\RekapPegawaiExport;
use App\Exports\RekapPeriodeExport;
use App\Exports\RekapTujuanExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RekapFilterRequest;
use App\Services\PdfExportService;
use App\Services\RekapService;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RekapExportController extends Controller
{
    public function __construct(
        protected RekapService $rekapService,
        protected PdfExportService $pdfExportService,
    ) {
    }

    /**
     * Ekspor Rekap Kegiatan ke PDF.
     */
    public function kegiatanPdf(RekapFilterRequest $request): Response
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapKegiatan($filter);

        return $this->pdfExportService->rekapKegiatan($data, $filter);
    }

    /**
     * Ekspor Rekap Kegiatan ke Excel.
     */
    public function kegiatanExcel(RekapFilterRequest $request): BinaryFileResponse
    {
        $filter = $request->filters();
        $agenda = $this->rekapService->getAgendaRekapKegiatan($filter);
        $fileName = 'Rekap_Kegiatan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua').'.xlsx';

        return Excel::download(new RekapKegiatanExport($agenda, $filter), $fileName);
    }

    /**
     * Ekspor Rekap Pegawai ke PDF.
     */
    public function pegawaiPdf(RekapFilterRequest $request): Response
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapPegawai($filter);

        return $this->pdfExportService->rekapPegawai($data, $filter);
    }

    /**
     * Ekspor Rekap Pegawai ke Excel.
     */
    public function pegawaiExcel(RekapFilterRequest $request): BinaryFileResponse
    {
        $filter = $request->filters();
        $agenda = $this->rekapService->getAgendaRekapPegawai($filter);
        $fileName = 'Rekap_Pegawai_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua').'.xlsx';

        return Excel::download(new RekapPegawaiExport($agenda, $filter), $fileName);
    }

    /**
     * Ekspor Rekap Periode ke PDF (A4 Landscape).
     */
    public function periodePdf(RekapFilterRequest $request): Response
    {
        $filter = $request->filters();
        if ($filter['bulan'] === null) {
            $filter['bulan'] = (int) now()->month;
        }

        $matriks = $this->rekapService->getRekapPeriode($filter);

        return $this->pdfExportService->rekapPeriode($matriks, $filter);
    }

    /**
     * Ekspor Rekap Periode ke Excel.
     */
    public function periodeExcel(RekapFilterRequest $request): BinaryFileResponse
    {
        $filter = $request->filters();
        if ($filter['bulan'] === null) {
            $filter['bulan'] = (int) now()->month;
        }

        $matriks = $this->rekapService->getRekapPeriode($filter);
        $fileName = 'Matriks_Jadwal_'.($filter['tahun'] ?? date('Y')).'_'.str_pad((string) $filter['bulan'], 2, '0', STR_PAD_LEFT).'.xlsx';

        return Excel::download(new RekapPeriodeExport($matriks, $filter), $fileName);
    }

    /**
     * Ekspor Rekap Tujuan ke PDF.
     */
    public function tujuanPdf(RekapFilterRequest $request): Response
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapTujuan($filter);

        return $this->pdfExportService->rekapTujuan($data, $filter);
    }

    /**
     * Ekspor Rekap Tujuan ke Excel.
     */
    public function tujuanExcel(RekapFilterRequest $request): BinaryFileResponse
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapTujuan($filter);
        $fileName = 'Rekap_Tujuan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua').'.xlsx';

        return Excel::download(new RekapTujuanExport($data, $filter), $fileName);
    }

    /**
     * Ekspor Rekap Jenis Kepentingan ke PDF.
     */
    public function jenisKepentinganPdf(RekapFilterRequest $request): Response
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapJenisKepentingan($filter);

        return $this->pdfExportService->rekapJenisKepentingan($data, $filter);
    }

    /**
     * Ekspor Rekap Jenis Kepentingan ke Excel.
     */
    public function jenisKepentinganExcel(RekapFilterRequest $request): BinaryFileResponse
    {
        $filter = $request->filters();
        $data = $this->rekapService->getRekapJenisKepentingan($filter);
        $fileName = 'Rekap_Jenis_Kepentingan_'.($filter['tahun'] ?? date('Y')).'_'.($filter['bulan'] ?? 'Semua').'.xlsx';

        return Excel::download(new RekapJenisKepentinganExport($data, $filter), $fileName);
    }
}
