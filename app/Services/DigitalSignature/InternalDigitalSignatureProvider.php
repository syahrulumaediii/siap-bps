<?php

namespace App\Services\DigitalSignature;

use App\Contracts\DigitalSignatureProviderInterface;
use Illuminate\Support\Str;

class InternalDigitalSignatureProvider implements DigitalSignatureProviderInterface
{
    /**
     * Tanda tangani payload dokumen menggunakan metode digital internal aplikasi SIAP-BPS.
     *
     * @param  array<string, mixed>  $payload
     * @return array{
     *     status: string,
     *     metode: string,
     *     signature_hash: string,
     *     verification_code: string,
     *     metadata: array<string, mixed>
     * }
     */
    public function signDocument(array $payload): array
    {
        $jsonPayload = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $signatureHash = hash('sha256', $jsonPayload);

        $datePrefix = date('Ymd');
        $randomPart = strtoupper(Str::random(8));
        $verificationCode = "SIG-{$datePrefix}-{$randomPart}";

        return [
            'status' => 'signed',
            'metode' => 'internal',
            'signature_hash' => $signatureHash,
            'verification_code' => $verificationCode,
            'metadata' => [
                'provider' => 'internal',
                'algorithm' => 'SHA-256',
                'signed_timestamp' => now()->toISOString(),
                'disclaimer' => 'Tanda tangan digital internal sistem SIAP-BPS Kabupaten Cirebon (belum tersertifikasi BSrE/Kominfo).',
            ],
        ];
    }

    /**
     * Dapatkan status penandatanganan.
     */
    public function getSigningStatus(string $signatureId): string
    {
        return 'signed';
    }

    /**
     * Verifikasi keaslian hash data terhadap signature hash.
     *
     * @param  array<string, mixed>  $data
     */
    public function verifySignature(string $signatureId, array $data): bool
    {
        $jsonPayload = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $calculatedHash = hash('sha256', $jsonPayload);

        return hash_equals($signatureId, $calculatedHash);
    }
}
