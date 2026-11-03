<?php

namespace App\Http\Controllers;

use App\Models\TandaTanganDigital;
use Illuminate\Contracts\View\View;

class VerifikasiTandaTanganController extends Controller
{
    /**
     * Tampilkan halaman sertifikat verifikasi keaslian tanda tangan digital publik.
     */
    public function show(string $verification_code): View
    {
        $signature = TandaTanganDigital::query()
            ->where('verification_code', $verification_code)
            ->with(['user', 'reference'])
            ->firstOrFail();

        $isValid = $signature->isValid();
        $document = $signature->reference;

        return view('verifikasi.tanda-tangan', [
            'signature' => $signature,
            'document' => $document,
            'isValid' => $isValid,
            'metadata' => $signature->metadata ?? [],
        ]);
    }
}
