<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDokumentasiRequest;
use App\Models\Agenda;
use App\Models\Dokumentasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DokumentasiController extends Controller
{
    /**
     * Upload documentation files for an agenda.
     */
    public function store(StoreDokumentasiRequest $request, Agenda $agenda): RedirectResponse
    {
        Gate::authorize('create', [Dokumentasi::class, $agenda]);

        $files = array_values($request->file('dokumentasi', []));
        $storedPaths = [];

        try {
            DB::transaction(function () use ($agenda, $files, &$storedPaths): void {
                $lockedAgenda = Agenda::query()->with('user')->lockForUpdate()->findOrFail($agenda->id);

                if ($lockedAgenda->dokumentasi()->count() + count($files) > 5) {
                    throw ValidationException::withMessages([
                        'dokumentasi' => 'Maksimal 5 file dokumentasi untuk setiap agenda.',
                    ]);
                }

                // Nama folder: nama pegawai (bersihkan gelar di belakang koma)
                $namaPegawai = $lockedAgenda->user?->name ?? 'pegawai';
                $namaBersih = explode(',', (string) $namaPegawai)[0];
                $folderPegawai = Str::slug($namaBersih) ?: 'pegawai';

                // Nama gambar: tanggal kegiatan format d-m-Y (contoh: 19-05-2026)
                $tglKegiatan = $lockedAgenda->tanggal_mulai?->format('d-m-Y') ?? now()->format('d-m-Y');

                foreach ($files as $file) {
                    $mime = $file->getMimeType() ?? 'application/octet-stream';
                    $ekstensi = match ($mime) {
                        'image/jpeg', 'image/jpg', 'image/pjpeg' => 'jpg',
                        'image/png' => 'png',
                        'application/pdf' => 'pdf',
                        default => null,
                    };

                    if ($ekstensi === null) {
                        throw ValidationException::withMessages([
                            'dokumentasi' => 'Dokumentasi harus berupa file JPG, JPEG, PNG, atau PDF.',
                        ]);
                    }

                    $folderPath = 'dokumentasi/'.$folderPegawai;
                    $namaSimpan = $tglKegiatan.'.'.$ekstensi;
                    $counter = 1;

                    while (
                        Storage::disk('dokumentasi')->exists($folderPath.'/'.$namaSimpan) ||
                        in_array($folderPath.'/'.$namaSimpan, $storedPaths, true)
                    ) {
                        $namaSimpan = $tglKegiatan.'-'.$counter.'.'.$ekstensi;
                        $counter++;
                    }

                    $path = $file->storeAs(
                        $folderPath,
                        $namaSimpan,
                        'dokumentasi'
                    );

                    if ($path === false) {
                        throw new RuntimeException('Dokumentasi gagal disimpan ke storage.');
                    }

                    $path = str_replace('\\', '/', (string) $path);
                    $storedPaths[] = $path;

                    $lockedAgenda->dokumentasi()->create([
                        'nama_file' => basename($file->getClientOriginalName()),
                        'path' => $path,
                        'tipe_file' => $mime,
                        'ukuran' => (int) $file->getSize(),
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('dokumentasi')->delete($storedPaths);
            }

            throw $exception;
        }

        return redirect()
            ->back()
            ->with('success', 'Dokumentasi berhasil diunggah.');
    }

    /**
     * Delete a documentation file and its database record.
     */
    public function destroy(Agenda $agenda, Dokumentasi $dokumentasi): RedirectResponse
    {
        abort_unless((int) $dokumentasi->agenda_id === (int) $agenda->id, 404);

        Gate::authorize('delete', $dokumentasi);

        Storage::disk('dokumentasi')->delete($dokumentasi->path);
        $dokumentasi->delete();

        return redirect()
            ->back()
            ->with('success', 'Dokumentasi berhasil dihapus.');
    }

    /**
     * Download a documentation file through the authorization layer.
     */
    public function download(Dokumentasi $dokumentasi): StreamedResponse
    {
        Gate::authorize('view', $dokumentasi);

        abort_unless(
            Storage::disk('dokumentasi')->exists($dokumentasi->path),
            404,
            'Dokumentasi tidak ditemukan.'
        );

        return Storage::disk('dokumentasi')->download(
            $dokumentasi->path,
            $dokumentasi->nama_file
        );
    }
}
