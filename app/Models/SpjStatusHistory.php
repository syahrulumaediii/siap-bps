<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $spj_id
 * @property string $status
 * @property string|null $catatan
 * @property int|null $diproses_oleh
 * @property CarbonInterface $processed_at
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class SpjStatusHistory extends Model
{
    use Auditable, HasFactory;

    protected $table = 'spj_status_histories';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'spj_id',
        'status',
        'catatan',
        'diproses_oleh',
        'processed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'processed_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke dokumen SPJ induk.
     *
     * @return BelongsTo<Spj, $this>
     */
    public function spj(): BelongsTo
    {
        return $this->belongsTo(Spj::class, 'spj_id');
    }

    /**
     * Relasi ke pengguna/petugas yang memproses perubahan status ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function prosesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    /**
     * Label representasi status SPJ.
     */
    public function labelStatus(): string
    {
        return match ($this->status) {
            Spj::STATUS_DRAFT => 'Draft',
            Spj::STATUS_DIAJUKAN => 'Diajukan',
            Spj::STATUS_DOKUMEN_DIPERIKSA => 'Dokumen Diperiksa',
            Spj::STATUS_PERLU_REVISI => 'Perlu Revisi',
            Spj::STATUS_DIVERIFIKASI => 'Diverifikasi',
            Spj::STATUS_DISETUJUI => 'Disetujui',
            Spj::STATUS_PROSES_PENCAIRAN => 'Proses Pencairan',
            Spj::STATUS_DICAIRKAN => 'Dicairkan',
            Spj::STATUS_DITOLAK => 'Ditolak',
            Spj::STATUS_DIBATALKAN => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
