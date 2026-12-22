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
     * Preview a documentation file inline through the authorization layer.
     */
    public function preview(Dokumentasi $dokumentasi): StreamedResponse
    {
        Gate::authorize('view', $dokumentasi);

        $resolved = $this->resolveStorageLocation($dokumentasi->path);
        abort_unless($resolved !== null, 404, 'Dokumentasi tidak ditemukan.');

        if ($resolved['disk'] !== null) {
            return Storage::disk($resolved['disk'])->response(
                $resolved['path'],
                $dokumentasi->nama_file,
                [
                    'Content-Type' => $dokumentasi->tipe_file ?: 'application/octet-stream',
                    'X-Content-Type-Options' => 'nosniff',
                ]
            );
        }

        $absolutePath = $resolved['absolute_path'];

        return response()->stream(
            function () use ($absolutePath): void {
                readfile($absolutePath);
            },
            200,
            [
                'Content-Type' => $dokumentasi->tipe_file ?: 'application/octet-stream',
                'Content-Disposition' => 'inline; filename="'.addslashes($dokumentasi->nama_file).'"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Download a documentation file through the authorization layer.
     */
    public function download(Dokumentasi $dokumentasi): StreamedResponse
    {
        Gate::authorize('view', $dokumentasi);

        $resolved = $this->resolveStorageLocation($dokumentasi->path);
        abort_unless($resolved !== null, 404, 'Dokumentasi tidak ditemukan.');

        if ($resolved['disk'] !== null) {
            return Storage::disk($resolved['disk'])->download(
                $resolved['path'],
                $dokumentasi->nama_file
            );
        }

        $absolutePath = $resolved['absolute_path'];

        return response()->streamDownload(
            function () use ($absolutePath): void {
                readfile($absolutePath);
            },
            $dokumentasi->nama_file
        );
    }

    /**
     * Cari lokasi fisik file dokumentasi di disk 'dokumentasi', 'local', atau storage/app.
     *
     * @return array{disk: ?string, path: string, absolute_path: ?string}|null
     */
    private function resolveStorageLocation(string $rawPath): ?array
    {
        $path = ltrim(str_replace('\\', '/', $rawPath), '/');

        foreach (['dokumentasi', 'local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return [
                    'disk' => $disk,
                    'path' => $path,
                    'absolute_path' => null,
                ];
            }
        }

        $legacyPath = storage_path('app/'.$path);
        if (is_file($legacyPath)) {
            return [
                'disk' => null,
                'path' => $path,
                'absolute_path' => $legacyPath,
            ];
        }

        return null;
    }
}
