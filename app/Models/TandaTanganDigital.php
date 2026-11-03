<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Services\DigitalSignatureService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use RuntimeException;

/**
 * @property int $id
 * @property string $reference_type
 * @property int $reference_id
 * @property int $user_id
 * @property string $nama_penandatangan
 * @property string $jabatan_penandatangan
 * @property string $peran_penandatangan
 * @property CarbonInterface $signed_at
 * @property string $metode
 * @property string|null $signature_hash
 * @property string|null $signature_image_path
 * @property string $verification_code
 * @property array<string, mixed>|null $metadata
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class TandaTanganDigital extends Model
{
    use Auditable, HasFactory;

    protected $table = 'tanda_tangan_digital';

    protected $fillable = [
        'reference_type',
        'reference_id',
        'user_id',
        'nama_penandatangan',
        'jabatan_penandatangan',
        'peran_penandatangan',
        'signed_at',
        'metode',
        'signature_hash',
        'signature_image_path',
        'verification_code',
        'metadata',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    /**
     * Inisialisasi model - tanda tangan digital tidak boleh diubah setelah dibuat.
     */
    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new RuntimeException('Tanda tangan digital tidak boleh diedit setelah dibuat.');
        });
    }

    /**
     * Dokumen referensi yang ditandatangani (SPPD, SPJ, Surat, Disposisi, Kuitansi).
     *
     * @return MorphTo<Model, $this>
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Akun pengguna yang melakukan penandatanganan.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Tentukan apakah tanda tangan saat ini masih valid (dokumen belum berubah).
     */
    public function isValid(): bool
    {
        return app(DigitalSignatureService::class)->verifyValidity($this);
    }

    /**
     * Cek apakah ditandatangani via provider tersertifikasi.
     */
    public function isProvider(): bool
    {
        return $this->metode === 'provider';
    }

    /**
     * Teks badge status tanda tangan.
     */
    public function statusBadgeText(): string
    {
        if (! $this->isValid()) {
            return 'Tidak Valid karena Dokumen Berubah';
        }

        if ($this->isProvider()) {
            return 'Ditandatangani Provider Resmi';
        }

        return 'Ditandatangani Internal';
    }

    /**
     * Kelas CSS badge status tanda tangan.
     */
    public function statusBadgeClass(): string
    {
        if (! $this->isValid()) {
            return 'bg-rose-50 text-rose-700 border-rose-200';
        }

        if ($this->isProvider()) {
            return 'bg-purple-50 text-purple-700 border-purple-200';
        }

        return 'bg-emerald-50 text-emerald-700 border-emerald-200';
    }

    /**
     * URL verifikasi publik untuk tanda tangan ini.
     */
    public function verificationUrl(): string
    {
        return route('tanda-tangan.verifikasi', $this->verification_code);
    }
}
