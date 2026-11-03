<?php

namespace App\Http\Controllers;

use App\Models\Disposisi;
use App\Models\Kuitansi;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
use App\Services\DigitalSignatureService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TandaTanganDigitalController extends Controller
{
    public function __construct(
        private readonly DigitalSignatureService $signatureService,
    ) {}

    /**
     * Tanda tangani dokumen yang didukung.
     */
    public function sign(string $type, int|string $id, Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string'],
            'jabatan' => ['nullable', 'string', 'max:255'],
            'peran' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $document = $this->resolveDocument($type, $id);

        $user = Auth::user();
        if (! $user) {
            abort(401);
        }

        $ttd = $this->signatureService->sign(
            document: $document,
            signer: $user,
            password: $validated['password'],
            jabatan: $validated['jabatan'] ?? null,
            peran: $validated['peran'] ?? null,
            catatan: $validated['catatan'] ?? null,
        );

        return back()->with('success', "Dokumen berhasil ditandatangani secara digital dengan kode verifikasi {$ttd->verification_code}.");
    }

    /**
     * Resolusi instance model dokumen dari parameter rute.
     */
    private function resolveDocument(string $type, int|string $id): Model
    {
        return match ($type) {
            'sppd' => Sppd::query()->findOrFail($id),
            'spj' => Spj::query()->findOrFail($id),
            'surat' => Surat::query()->findOrFail($id),
            'disposisi' => Disposisi::query()->findOrFail($id),
            'kuitansi' => Kuitansi::query()->findOrFail($id),
            default => abort(404, 'Jenis dokumen tidak dikenali.'),
        };
    }
}
