<?php

namespace App\Services;

use App\Contracts\DigitalSignatureProviderInterface;
use App\Enums\ApprovalStatus;
use App\Models\ApprovalHistory;
use App\Models\Disposisi;
use App\Models\Kuitansi;
use App\Models\Spj;
use App\Models\Sppd;
use App\Models\Surat;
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

        if ($document instanceof Sppd) {
            // Pengguna harus memiliki permission sppd.sign
            if (! $user->hasPermission('sppd.sign')) {
                return false;
            }

            // Pegawai pelaksana tidak boleh menandatangani SPPD miliknya sendiri sebagai pejabat
            if ($document->user_id === $user->id && ! $user->isPimpinan()) {
                return false;
            }

            return true;
        }

        if ($document instanceof Surat) {
            return $user->hasPermission('surat.sign');
        }

        if ($document instanceof Spj) {
            if (! ($user->hasPermission('spj.sign') || $user->hasPermission('spj.approve'))) {
                return false;
            }

            // Pegawai pelaksana tidak boleh menyetujui/menandatangani SPJ miliknya sendiri
            if ($document->created_by === $user->id && ! $user->isPimpinan()) {
                return false;
            }

            return true;
        }

        if ($document instanceof Disposisi) {
            return $user->hasPermission('surat.sign')
                || $user->hasPermission('surat.disposisi')
                || $document->dari_user_id === $user->id;
        }

        if ($document instanceof Kuitansi) {
            return $user->hasPermission('kuitansi.sign')
                || $user->hasPermission('pengeluaran.approve')
                || $user->hasPermission('sppd.sign');
        }

        return false;
    }

    /**
     * Tentukan apakah dokumen berada dalam status yang siap ditandatangani.
     */
    public function isSignable(Model $document): bool
    {
        if ($document instanceof Sppd) {
            $statusVal = $document->status instanceof ApprovalStatus ? $document->status->value : (string) $document->status;

            return in_array($statusVal, [ApprovalStatus::Disetujui->value, 'disetujui', 'selesai'], true);
        }

        if ($document instanceof Spj) {
            return in_array($document->status, [
                Spj::STATUS_DISETUJUI,
                Spj::STATUS_PROSES_PENCAIRAN,
                Spj::STATUS_DICAIRKAN,
            ], true);
        }

        if ($document instanceof Surat) {
            return in_array($document->status, [
                Surat::STATUS_DIAJUKAN,
                Surat::STATUS_DITERIMA,
                Surat::STATUS_DIDISPOSISIKAN,
                Surat::STATUS_DIPROSES,
                Surat::STATUS_SELESAI,
                Surat::STATUS_DIARSIPKAN,
            ], true);
        }

        if ($document instanceof Disposisi) {
            return in_array($document->status, [
                Disposisi::STATUS_BARU,
                Disposisi::STATUS_DIBACA,
                Disposisi::STATUS_DIPROSES,
                Disposisi::STATUS_SELESAI,
            ], true);
        }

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
        if ($document instanceof Sppd) {
            $statusVal = $document->status instanceof ApprovalStatus ? $document->status->value : (string) $document->status;

            return [
                'type' => 'sppd',
                'id' => $document->id,
                'nomor_sppd' => $document->nomor_sppd,
                'nomor_surat_tugas' => $document->nomor_surat_tugas,
                'user_id' => $document->user_id,
                'pejabat_pemberi_tugas_id' => $document->pejabat_pemberi_tugas_id,
                'kota_asal' => $document->kota_asal,
                'kota_tujuan' => $document->kota_tujuan,
                'tanggal_berangkat' => $document->tanggal_berangkat?->toDateString(),
                'tanggal_kembali' => $document->tanggal_kembali?->toDateString(),
                'maksud_perjalanan' => $document->maksud_perjalanan,
                'total_biaya' => $document->totalBiaya(),
                'status' => $statusVal,
            ];
        }

        if ($document instanceof Spj) {
            return [
                'type' => 'spj',
                'id' => $document->id,
                'nomor_spj' => $document->nomor_spj,
                'jenis_spj' => $document->jenis_spj,
                'agenda_id' => $document->agenda_id,
                'sppd_id' => $document->sppd_id,
                'created_by' => $document->created_by,
                'total_diajukan' => (float) $document->total_diajukan,
                'total_disetujui' => $document->total_disetujui !== null ? (float) $document->total_disetujui : null,
                'status' => $document->status,
            ];
        }

        if ($document instanceof Surat) {
            return [
                'type' => 'surat',
                'id' => $document->id,
                'jenis' => $document->jenis,
                'nomor_surat' => $document->nomor_surat,
                'tanggal_surat' => $document->tanggal_surat?->toDateString(),
                'pengirim' => $document->pengirim,
                'penerima' => $document->penerima,
                'perihal' => $document->perihal,
                'ringkasan' => $document->ringkasan,
                'sifat' => $document->sifat,
                'status' => $document->status,
            ];
        }

        if ($document instanceof Disposisi) {
            return [
                'type' => 'disposisi',
                'id' => $document->id,
                'surat_id' => $document->surat_id,
                'dari_user_id' => $document->dari_user_id,
                'kepada_user_id' => $document->kepada_user_id,
                'instruksi' => $document->instruksi,
                'batas_waktu' => $document->batas_waktu?->toDateString(),
                'status' => $document->status,
            ];
        }

        if ($document instanceof Kuitansi) {
            return [
                'type' => 'kuitansi',
                'id' => $document->id,
                'sppd_id' => $document->sppd_id,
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
        if ($document instanceof Sppd) {
            return 'Surat Perintah Perjalanan Dinas (SPPD) - '.$document->maksud_perjalanan;
        }

        if ($document instanceof Spj) {
            return 'Pertanggungjawaban Perjalanan Dinas (SPJ) - '.strtoupper($document->jenis_spj);
        }

        if ($document instanceof Surat) {
            return $document->perihal;
        }

        if ($document instanceof Disposisi) {
            return 'Lembar Disposisi Surat: '.($document->surat?->perihal ?? 'Surat Dinas');
        }

        if ($document instanceof Kuitansi) {
            return 'Kuitansi Pembayaran SPPD - '.($document->penerima ?: 'Penerima');
        }

        return 'Dokumen SiKAT';
    }

    /**
     * Dapatkan nomor resmi dokumen.
     */
    public function getDocumentNumber(Model $document): string
    {
        if ($document instanceof Sppd) {
            return $document->nomor_sppd ?: ($document->nomor_surat_tugas ?: 'Draft');
        }

        if ($document instanceof Spj) {
            return $document->nomor_spj ?: 'Draft SPJ';
        }

        if ($document instanceof Surat) {
            return $document->nomor_surat ?: 'Draft Surat';
        }

        if ($document instanceof Disposisi) {
            return 'Disp-'.($document->surat?->nomor_surat ?: $document->id);
        }

        if ($document instanceof Kuitansi) {
            return $document->nomor_kuitansi ?: 'Kuitansi #'.$document->id;
        }

        return (string) $document->getKey();
    }
}
