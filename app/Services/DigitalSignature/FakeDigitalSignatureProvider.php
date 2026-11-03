<?php

namespace App\Services\DigitalSignature;

use App\Contracts\DigitalSignatureProviderInterface;
use Illuminate\Support\Str;

class FakeDigitalSignatureProvider implements DigitalSignatureProviderInterface
{
    /**
     * @var array<int, array<string, mixed>>
     */
    public array $signedDocuments = [];

    /**
     * Tanda tangani dokumen menggunakan provider tiruan (mock/fake).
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
        $signatureHash = hash('sha256', 'PROVIDER_FAKE:'.$jsonPayload);

        $datePrefix = date('Ymd');
        $randomPart = strtoupper(Str::random(8));
        $verificationCode = "BSRE-{$datePrefix}-{$randomPart}";

        $result = [
            'status' => 'signed',
            'metode' => 'provider',
            'signature_hash' => $signatureHash,
            'verification_code' => $verificationCode,
            'metadata' => [
                'provider' => 'fake_certified_provider',
                'certificate_issuer' => 'Simulasi BSrE Test CA',
                'algorithm' => 'SHA-256-RSA',
                'signed_timestamp' => now()->toISOString(),
                'disclaimer' => 'Simulasi tanda tangan provider tersertifikasi untuk keperluan testing/integrasi.',
            ],
        ];

        $this->signedDocuments[] = array_merge($payload, $result);

        return $result;
    }

    /**
     * Dapatkan status penandatanganan.
     */
    public function getSigningStatus(string $signatureId): string
    {
        return 'signed';
    }

    /**
     * Verifikasi keaslian signature.
     *
     * @param  array<string, mixed>  $data
     */
    public function verifySignature(string $signatureId, array $data): bool
    {
        $jsonPayload = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
        $expectedHash = hash('sha256', 'PROVIDER_FAKE:'.$jsonPayload);

        return hash_equals($signatureId, $expectedHash);
    }
}
