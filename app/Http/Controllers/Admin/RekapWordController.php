<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\UnduhLaporanWord;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RekapFilterRequest;
use App\Services\LaporanWordService;
use App\Services\RekapService;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class RekapWordController extends Controller
{
    use UnduhLaporanWord;

    /**
     * Export the activity recap to Word.
     */
    public function kegiatan(
        RekapFilterRequest $request,
        RekapService $rekapService,
        LaporanWordService $laporanWordService
    ): BinaryFileResponse|RedirectResponse {
        try {
            $filter = $request->filters();
            $data = $rekapService->getRekapKegiatan($filter);
            $filter['periode_label'] = $data['periode']['label'];
            $filter['ringkasan'] = $data['ringkasan'];

            $path = $laporanWordService->generateRekapKegiatan(
                $rekapService->getAgendaRekapKegiatan($filter),
                $filter
            );

            return $this->kirimUnduhanWord(
                $path,
                $laporanWordService->namaFileRekapKegiatan($filter)
            );
        } catch (Throwable $exception) {
            return $this->kirimGagalLaporan($exception, 'rekap-kegiatan-word');
        }
    }

    /**
     * Export the employee recap to Word.
     */
    public function pegawai(
        RekapFilterRequest $request,
        RekapService $rekapService,
        LaporanWordService $laporanWordService
    ): BinaryFileResponse|RedirectResponse {
        try {
            $filter = $request->filters();
            $data = $rekapService->getRekapPegawai($filter);
            $filter['periode_label'] = $data['periode']['label'];
            $filter['ringkasan'] = $data['ringkasan'];

            $path = $laporanWordService->generateRekapPegawai(
                $rekapService->getAgendaRekapPegawai($filter),
                $filter
            );

            return $this->kirimUnduhanWord(
                $path,
                $laporanWordService->namaFileRekapPegawai($filter)
            );
        } catch (Throwable $exception) {
            return $this->kirimGagalLaporan($exception, 'rekap-pegawai-word');
        }
    }

    /**
     * Export the monthly period matrix to Word.
     */
    public function periode(
        RekapFilterRequest $request,
        RekapService $rekapService,
        LaporanWordService $laporanWordService
    ): BinaryFileResponse|RedirectResponse {
        try {
            $filter = $request->filters();

            if ($filter['bulan'] === null) {
                $filter['bulan'] = (int) now()->month;
            }

            $matriks = $rekapService->getRekapPeriode($filter);
            $filter['periode_label'] = $matriks['periode']['label'];

            $path = $laporanWordService->generateRekapPeriode($matriks, $filter);

            return $this->kirimUnduhanWord(
                $path,
                $laporanWordService->namaFileRekapPeriode($filter)
            );
        } catch (Throwable $exception) {
            return $this->kirimGagalLaporan($exception, 'rekap-periode-word');
        }
    }
}
