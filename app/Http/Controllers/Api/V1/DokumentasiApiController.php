<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Api\V1\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDokumentasiApiRequest;
use App\Http\Resources\Api\V1\DokumentasiResource;
use App\Models\Agenda;
use App\Models\Dokumentasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class DokumentasiApiController extends Controller
{
    use ApiResponse;

    /**
     * POST /api/v1/agenda/{agenda}/dokumentasi
     */
    public function store(StoreDokumentasiApiRequest $request, Agenda $agenda): JsonResponse
    {
        Gate::authorize('create', [Dokumentasi::class, $agenda]);

        $files = array_values($request->file('dokumentasi', []));
        $storedPaths = [];
        $createdModels = [];

        try {
            DB::transaction(function () use ($agenda, $files, &$storedPaths, &$createdModels): void {
                $lockedAgenda = Agenda::query()->lockForUpdate()->findOrFail($agenda->id);

                if ($lockedAgenda->dokumentasi()->count() + count($files) > 5) {
                    throw ValidationException::withMessages([
                        'dokumentasi' => ['Maksimal 5 file dokumentasi untuk setiap agenda.'],
                    ]);
                }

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
                            'dokumentasi' => ['Dokumentasi harus berupa file JPG, JPEG, PNG, atau PDF.'],
                        ]);
                    }

                    $namaSimpan = (string) Str::uuid().'.'.$ekstensi;
                    $path = $file->storeAs(
                        'dokumentasi/'.$lockedAgenda->id,
                        $namaSimpan,
                        'dokumentasi'
                    );

                    if ($path === false) {
                        throw new RuntimeException('Dokumentasi gagal disimpan ke storage.');
                    }

                    $storedPaths[] = $path;

                    $createdModels[] = $lockedAgenda->dokumentasi()->create([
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

        return $this->successResponse(
            DokumentasiResource::collection(collect($createdModels))->resolve(),
            'Dokumentasi berhasil diunggah.',
            201
        );
    }

    /**
     * GET /api/v1/dokumentasi/{dokumentasi}/unduh
     */
    public function download(Dokumentasi $dokumentasi): StreamedResponse
    {
        Gate::authorize('view', $dokumentasi);

        if (! Storage::disk('dokumentasi')->exists($dokumentasi->path)) {
            abort(404);
        }

        $namaUnduh = Str::ascii(basename($dokumentasi->nama_file)) ?: 'dokumentasi';

        return Storage::disk('dokumentasi')->download(
            $dokumentasi->path,
            $namaUnduh,
            [
                'Content-Type' => $dokumentasi->tipe_file,
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * DELETE /api/v1/agenda/{agenda}/dokumentasi/{dokumentasi}
     */
    public function destroy(Agenda $agenda, Dokumentasi $dokumentasi): JsonResponse
    {
        abort_unless((int) $dokumentasi->agenda_id === (int) $agenda->id, 404);

        Gate::authorize('delete', $dokumentasi);

        Storage::disk('dokumentasi')->delete($dokumentasi->path);
        $dokumentasi->delete();

        return $this->successResponse(null, 'Dokumentasi berhasil dihapus.');
    }
}
