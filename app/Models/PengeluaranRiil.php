<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $sppd_id
 * @property CarbonInterface $tanggal_pengeluaran
 * @property string $jenis_pengeluaran
 * @property string $uraian
 * @property string|float $nominal
 * @property string|null $lokasi
 * @property string $status_verifikasi
 * @property string|null $catatan_verifikator
 * @property int $created_by
 * @property int|null $verified_by
 * @property CarbonInterface|null $verified_at
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class PengeluaranRiil extends Model
{
    use Auditable, HasFactory;

    protected $table = 'pengeluaran_riil';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DIVERIFIKASI = 'diverifikasi';
    public const STATUS_REVISI = 'revisi';
    public const STATUS_DITOLAK = 'ditolak';

    public const JENIS_PENGELUARAN = [
        'Transport',
        'Penginapan',
        'Uang Harian',
        'Representasi',
        'Lainnya',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'agenda_id',
        'tanggal_pengeluaran',
        'jenis_pengeluaran',
        'uraian',
        'nominal',
        'lokasi',
        'status_verifikasi',
        'catatan_verifikator',
        'created_by',
        'verified_by',
        'verified_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengeluaran' => 'date',
            'nominal' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke Agenda kegiatan.
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    /**
     * Relasi ke bukti fisik / file berkas pengeluaran.
     *
     * @return HasMany<BuktiPengeluaran, $this>
     */
    public function bukti(): HasMany
    {
        return $this->hasMany(BuktiPengeluaran::class, 'pengeluaran_riil_id');
    }

    /**
     * Relasi ke user pembuat (pegawai pelaksana).
     *
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke verifikator yang memeriksa / menyetujui.
     *
     * @return BelongsTo<User, $this>
     */
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Format nominal dalam mata uang Rupiah.
     */
    public function nominalFormatted(): string
    {
        return 'Rp '.number_format((float) $this->nominal, 0, ',', '.');
    }

    /**
     * Tentukan apakah pengeluaran masih dapat diubah / dihapus oleh pegawai.
     * Data yang sudah disetujui (diverifikasi) tidak boleh diubah pegawai tanpa dikembalikan ke status revisi.
     */
    public function isBisaDieditOlehPegawai(): bool
    {
        return in_array($this->status_verifikasi, [
            self::STATUS_DRAFT,
            self::STATUS_DIAJUKAN,
            self::STATUS_REVISI,
            self::STATUS_DITOLAK,
        ], true);
    }

    /**
     * Tentukan apakah pengeluaran sudah diverifikasi / disetujui.
     */
    public function isDiverifikasi(): bool
    {
        return $this->status_verifikasi === self::STATUS_DIVERIFIKASI;
    }

    /**
     * Tentukan apakah pengeluaran perlu revisi.
     */
    public function isRevisi(): bool
    {
        return $this->status_verifikasi === self::STATUS_REVISI;
    }

    /**
     * Label representasi status verifikasi.
     */
    public function labelStatus(): string
    {
        return match ($this->status_verifikasi) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DIVERIFIKASI => 'Diverifikasi',
            self::STATUS_REVISI => 'Revisi',
            self::STATUS_DITOLAK => 'Ditolak',
            default => ucfirst($this->status_verifikasi),
        };
    }

    /**
     * Warna badge status verifikasi.
     */
    public function warnaBadgeStatus(): string
    {
        return match ($this->status_verifikasi) {
            self::STATUS_DRAFT => 'slate',
            self::STATUS_DIAJUKAN => 'blue',
            self::STATUS_DIVERIFIKASI => 'emerald',
            self::STATUS_REVISI => 'amber',
            self::STATUS_DITOLAK => 'rose',
            default => 'slate',
        };
    }
}
