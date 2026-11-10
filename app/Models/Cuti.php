<?php

namespace App\Models;

use Database\Factories\CutiFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tanggal_mulai',
    'tanggal_selesai',
    'jenis_cuti',
    'keterangan',
    'status',
    'disetujui_oleh',
    'disetujui_pada',
    'catatan_penolakan',
    'created_by',
])]
class Cuti extends Model
{
    /** @use HasFactory<CutiFactory> */
    use Auditable, HasFactory;

    public const STATUS_MENUNGGU = 'menunggu_persetujuan';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'cuti';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'disetujui_pada' => 'datetime',
        ];
    }

    /**
     * Pegawai yang mengambil cuti.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pembuat data cuti (pegawai mandiri atau administrator).
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * Pejabat / Kepala Tim yang menyetujui atau menolak cuti.
     *
     * @return BelongsTo<User, $this>
     */
    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh')->withTrashed();
    }

    /**
     * Cek apakah cuti masih menunggu persetujuan.
     */
    public function isMenunggu(): bool
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    /**
     * Cek apakah cuti telah disetujui.
     */
    public function isDisetujui(): bool
    {
        return $this->status === self::STATUS_DISETUJUI || empty($this->status);
    }

    /**
     * Cek apakah cuti ditolak.
     */
    public function isDitolak(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    /**
     * Label status bahasa Indonesia.
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu Persetujuan',
            self::STATUS_DITOLAK => 'Ditolak',
            default => 'Disetujui',
        };
    }

    /**
     * Class CSS badge status.
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'border border-amber-200 bg-amber-50 text-amber-700',
            self::STATUS_DITOLAK => 'border border-rose-200 bg-rose-50 text-rose-700',
            default => 'border border-emerald-200 bg-emerald-50 text-emerald-700',
        };
    }

    /**
     * Scope hanya cuti yang disetujui.
     *
     * @param  Builder<Cuti>  $query
     * @return Builder<Cuti>
     */
    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where(function ($q) {
            $q->where('status', self::STATUS_DISETUJUI)
                ->orWhereNull('status');
        });
    }

    /**
     * Scope hanya cuti yang menunggu persetujuan.
     *
     * @param  Builder<Cuti>  $query
     * @return Builder<Cuti>
     */
    public function scopeMenunggu(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    /**
     * Hitung durasi cuti secara inklusif dalam hari.
     */
    public function durasiHari(): int
    {
        return (int) $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    /**
     * Label rentang tanggal cuti dalam Bahasa Indonesia.
     */
    public function tanggalLabel(): string
    {
        if ($this->tanggal_mulai->isSameDay($this->tanggal_selesai)) {
            return $this->tanggal_mulai->translatedFormat('j F Y');
        }

        return $this->tanggal_mulai->translatedFormat('j F Y')
            .' s.d. '
            .$this->tanggal_selesai->translatedFormat('j F Y');
    }
}
