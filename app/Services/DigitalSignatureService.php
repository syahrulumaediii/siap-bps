<?php

namespace App\Services;

use App\Contracts\DigitalSignatureProviderInterface;
use App\Enums\ApprovalStatus;
use App\Models\ApprovalHistory;
use App\Models\Kuitansi;
use App\Models\TandaTanganDigital;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class DigitalSignatureService
{
    public function __construct(
        private readonly DigitalSignatureProviderInterface $provider,
        private readonly AuditLogger $auditLogger,
    ) {}

    /**
     * Tentukan apakah pengguna berwenang menandatangani dokumen.
     */
    public function canSign(Model $document, User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($document instanceof Kuitansi) {
            return $user->hasPermission('kuitansi.sign')
                || $user->hasPermission('pengeluaran.approve');
        }

        return false;
    }

    /**
     * Tentukan apakah dokumen berada dalam status yang siap ditandatangani.
     */
    public function isSignable(Model $document): bool
    {
        if ($document instanceof Kuitansi) {
            return in_array($document->status, [
                Kuitansi::STATUS_DISETUJUI,
                Kuitansi::STATUS_LUNAS,
            ], true);
        }

        return false;
    }

    /**
     * Bentuk payload inti dokumen untuk penandatanganan dan hashing integritas.
     *
     * @return array<string, mixed>
     */
    public function calculateDocumentPayload(Model $document): array
    {
        if ($document instanceof Kuitansi) {
            return [
                'type' => 'kuitansi',
                'id' => $document->id,
                'agenda_id' => $document->agenda_id,
                'nomor_kuitansi' => $document->nomor_kuitansi,
                'tanggal' => $document->tanggal?->toDateString(),
                'penerima' => $document->penerima,
                'nominal' => (float) $document->nominal,
                'keterangan' => $document->keterangan,
                'status' => $document->status,
            ];
        }

        return [
            'type' => $document->getMorphClass(),
            'id' => $document->getKey(),
        ];
    }

    /**
     * Hitung SHA-256 hash representasi dokumen.
     */
    public function calculateDocumentHash(Model $document): string
    {
        $payload = $this->calculateDocumentPayload($document);
        $json = json_encode($payload, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

        return hash('sha256', $json);
    }

    /**
     * Tandatangani dokumen secara digital dengan konfirmasi password dan audit trail.
     *
     * @throws ValidationException
     */
    public function sign(
        Model $document,
        User $signer,
        string $password,
        ?string $jabatan = null,
        ?string $peran = null,
        ?string $catatan = null,
    ): TandaTanganDigital {
        // 1. Verifikasi Password Pengguna (Re-autentikasi otorisasi)
        if (! Hash::check($password, $signer->password)) {
            throw ValidationException::withMessages([
                'password' => 'Password konfirmasi tanda tangan tidak valid.',
            ]);
        }

        // 2. Pemeriksaan Wewenang & Hak Akses
        if (! $this->canSign($document, $signer)) {
            throw ValidationException::withMessages([
                'signature' => 'Anda tidak memiliki wewenang untuk menandatangani dokumen ini.',
            ]);
        }

        // 3. Pemeriksaan Kesiapan Dokumen
        if (! $this->isSignable($document)) {
            throw ValidationException::withMessages([
                'status' => 'Status dokumen saat ini belum siap untuk ditandatangani.',
            ]);
        }

        // 4. Hitung Payload dan Panggil Provider
        $payload = $this->calculateDocumentPayload($document);
        $providerResult = $this->provider->signDocument($payload);

        $namaPenandatangan = $signer->name;
        $jabatanPenandatangan = $jabatan ?: ($signer->jabatan ?: 'Pejabat BPS Kabupaten Cirebon');
        $peranPenandatangan = $peran ?: ($signer->role->label());

        // 5. Simpan Record Tanda Tangan Digital
        $ttd = TandaTanganDigital::create([
            'reference_type' => $document->getMorphClass(),
            'reference_id' => $document->getKey(),
            'user_id' => $signer->id,
            'nama_penandatangan' => $namaPenandatangan,
            'jabatan_penandatangan' => $jabatanPenandatangan,
            'peran_penandatangan' => $peranPenandatangan,
            'signed_at' => now(),
            'metode' => $providerResult['metode'] ?? 'internal',
            'signature_hash' => $providerResult['signature_hash'],
            'signature_image_path' => null,
            'verification_code' => $providerResult['verification_code'],
            'metadata' => array_merge($providerResult['metadata'] ?? [], [
                'signer_nip' => $signer->nip,
                'catatan' => $catatan,
                'document_title' => $this->getDocumentTitle($document),
                'document_number' => $this->getDocumentNumber($document),
            ]),
        ]);

        // 6. Catat Audit Log
        $this->auditLogger->catat(
            modul: 'tanda_tangan',
            aksi: 'tandatangani',
            model: $ttd,
            nilaiLama: null,
            nilaiBaru: [
                'document_type' => $document->getMorphClass(),
                'document_id' => $document->getKey(),
                'verification_code' => $ttd->verification_code,
                'penandatangan' => $signer->name,
                'nip' => $signer->nip,
                'metode' => $ttd->metode,
            ],
            userId: $signer->id,
        );

        // 7. Catat Riwayat Persetujuan Dokumen (Approval History)
        ApprovalHistory::create([
            'modul' => $document->getMorphClass(),
            'reference_type' => $document->getMorphClass(),
            'reference_id' => $document->getKey(),
            'status' => ApprovalStatus::Disetujui,
            'catatan' => "Dokumen ditandatangani secara digital [{$ttd->verification_code}].".($catatan ? " Catatan: {$catatan}" : ''),
            'acted_by' => $signer->id,
            'acted_at' => now(),
        ]);

        return $ttd;
    }

    /**
     * Verifikasi keabsahan tanda tangan terhadap keadaan terkini dokumen.
     * Mengembalikan false jika dokumen diubah setelah ditandatangani atau status reverted.
     */
    public function verifyValidity(TandaTanganDigital $signature): bool
    {
        // Pastikan memuat data dokumen teranyar dari database
        $document = $signature->reference()->first();

        if (! $document) {
            return false;
        }

        // Jika dokumen dikembalikan ke draft / revisi / ditolak / dibatalkan, tanda tangan batal
        if (! $this->isSignable($document)) {
            return false;
        }

        // Jika ditandatangani melalui provider resmi, delegasikan verifikasi ke provider
        if ($signature->metode === 'provider') {
            return $this->provider->verifySignature(
                $signature->signature_hash ?? '',
                $this->calculateDocumentPayload($document)
            );
        }

        // Cek apakah hash data dokumen saat ini masih identik dengan hash saat ditandatangani
        $currentHash = $this->calculateDocumentHash($document);

        if (! hash_equals($signature->signature_hash ?? '', $currentHash)) {
            return false;
        }

        return true;
    }

    /**
     * Dapatkan judul dokumen penjelas.
     */
    public function getDocumentTitle(Model $document): string
    {
        if ($document instanceof Kuitansi) {
            return 'Kuitansi Pembayaran - '.($document->penerima ?: 'Penerima');
        }

        return 'Dokumen SIAP-BPS';
    }

    /**
     * Dapatkan nomor resmi dokumen.
     */
    public function getDocumentNumber(Model $document): string
    {
        if ($document instanceof Kuitansi) {
            return $document->nomor_kuitansi ?: 'Kuitansi #'.$document->id;
        }

        return (string) $document->getKey();
    }
}
