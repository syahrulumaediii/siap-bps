<?php

namespace App\Contracts;

interface DigitalSignatureProviderInterface
{
    /**
     * Sign document payload and return signature details.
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
    public function signDocument(array $payload): array;

    /**
     * Get signature status from provider.
     */
    public function getSigningStatus(string $signatureId): string;

    /**
     * Verify signature authenticity.
     *
     * @param  array<string, mixed>  $data
     */
    public function verifySignature(string $signatureId, array $data): bool;
}
