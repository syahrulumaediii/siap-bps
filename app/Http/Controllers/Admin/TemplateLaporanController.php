<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\LaporanTemplateException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTemplateLaporanRequest;
use App\Services\TemplateLaporanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class TemplateLaporanController extends Controller
{
    /**
     * Show active template status and upload forms.
     */
    public function index(TemplateLaporanService $templateLaporanService): View
    {
        return view('admin.template-laporan.index', [
            'templateKegiatan' => $templateLaporanService->metadata(TemplateLaporanService::JENIS_KEGIATAN),
            'templateTranslok' => $templateLaporanService->metadata(TemplateLaporanService::JENIS_TRANSLOK),
        ]);
    }

    /**
     * Replace the activity report template.
     */
    public function updateKegiatan(
        UpdateTemplateLaporanRequest $request,
        TemplateLaporanService $templateLaporanService
    ): RedirectResponse {
        return $this->simpanTemplate(
            TemplateLaporanService::JENIS_KEGIATAN,
            $request,
            $templateLaporanService
        );
    }

    /**
     * Replace the local transport report template.
     */
    public function updateTranslok(
        UpdateTemplateLaporanRequest $request,
        TemplateLaporanService $templateLaporanService
    ): RedirectResponse {
        return $this->simpanTemplate(
            TemplateLaporanService::JENIS_TRANSLOK,
            $request,
            $templateLaporanService
        );
    }

    /**
     * Download one active template for editing.
     */
    public function download(string $jenis, TemplateLaporanService $templateLaporanService): BinaryFileResponse|RedirectResponse
    {
        if (! in_array($jenis, [
            TemplateLaporanService::JENIS_KEGIATAN,
            TemplateLaporanService::JENIS_TRANSLOK,
        ], true)) {
            abort(404);
        }

        if (! $templateLaporanService->ada($jenis)) {
            return back()->with('error', 'Template laporan belum tersedia. Hubungi administrator.');
        }

        $namaUnduhan = $jenis === TemplateLaporanService::JENIS_KEGIATAN
            ? 'Template_Laporan_Kegiatan.docx'
            : 'Template_Laporan_Translok.docx';

        return response()->download(
            $templateLaporanService->path($jenis),
            $namaUnduhan,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        );
    }

    /**
     * Validate and save one uploaded template.
     */
    private function simpanTemplate(
        string $jenis,
        UpdateTemplateLaporanRequest $request,
        TemplateLaporanService $templateLaporanService
    ): RedirectResponse {
        $file = $request->file('template');

        if (! $file instanceof UploadedFile) {
            return back()
                ->withInput()
                ->withErrors(['template' => 'Pilih file template .docx yang akan diunggah.']);
        }

        try {
            $templateLaporanService->simpanUnggahan($jenis, $file);
        } catch (LaporanTemplateException $exception) {
            return back()
                ->withInput()
                ->withErrors(['template' => $exception->getMessage()]);
        } catch (Throwable $exception) {
            Log::error('Template laporan Word gagal disimpan.', [
                'jenis' => $jenis,
                'exception' => $exception,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Template laporan gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('admin.template-laporan.index')
            ->with(
                'success',
                $jenis === TemplateLaporanService::JENIS_KEGIATAN
                    ? 'Template laporan kegiatan berhasil diperbarui.'
                    : 'Template laporan translok berhasil diperbarui.'
            );
    }
}
