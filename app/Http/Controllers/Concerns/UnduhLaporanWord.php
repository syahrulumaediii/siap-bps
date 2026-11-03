<?php

namespace App\Http\Controllers\Concerns;

use App\Exceptions\LaporanGenerationException;
use App\Exceptions\LaporanTemplateException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

trait UnduhLaporanWord
{
    /**
     * Send a generated DOCX response and remove its temporary file when sent.
     */
    protected function kirimUnduhanWord(string $path, string $namaFile): BinaryFileResponse
    {
        return response()
            ->download($path, $namaFile, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ])
            ->deleteFileAfterSend(true);
    }

    /**
     * Return a friendly report error without exposing internal paths or traces.
     */
    protected function kirimGagalLaporan(Throwable $exception, string $konteks): RedirectResponse
    {
        if ($exception instanceof LaporanTemplateException || $exception instanceof LaporanGenerationException) {
            return back()->with('error', $exception->getMessage());
        }

        Log::error('Laporan Word gagal diproses.', [
            'konteks' => $konteks,
            'exception' => $exception,
        ]);

        return back()->with(
            'error',
            'Laporan gagal dibuat. Silakan coba kembali atau hubungi administrator.'
        );
    }
}
