<?php

namespace App\Models;

use App\Notifications\DisposisiStatusChangedNotification;
use App\Services\AuditLogger;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Disposisi extends Model
{
    use HasFactory;

    protected $table = 'disposisi';

    public const STATUS_BARU = 'baru';
    public const STATUS_DIBACA = 'dibaca';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'surat_id',
        'dari_user_id',
        'kepada_user_id',
        'instruksi',
        'batas_waktu',
        'status',
        'dibaca_at',
        'selesai_at',
        'catatan_penyelesaian',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'batas_waktu' => 'date',
            'dibaca_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    /**
     * Surat yang didisposisikan.
     *
     * @return BelongsTo<Surat, $this>
     */
    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class, 'surat_id');
    }

    /**
     * Pengguna yang memberikan disposisi (misal: Pimpinan/Admin).
     *
     * @return BelongsTo<User, $this>
     */
    public function pemberi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dari_user_id');
    }

    /**
     * Pengguna yang menerima disposisi (misal: Pegawai).
     *
     * @return BelongsTo<User, $this>
     */
    public function penerima(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kepada_user_id');
    }

    /**
     * Jejak tanda tangan digital pada lembar disposisi.
     *
     * @return MorphMany<TandaTanganDigital, $this>
     */
    public function tandaTanganDigital(): MorphMany
    {
        return $this->morphMany(TandaTanganDigital::class, 'reference');
    }

    /**
     * Tanda tangan digital terakhir pada lembar disposisi.
     */
    public function latestTandaTangan(): ?TandaTanganDigital
    {
        return $this->tandaTanganDigital()->latest('id')->first();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_BARU => 'Baru',
            self::STATUS_DIBACA => 'Dibaca',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DITOLAK => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_BARU => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_DIBACA => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_DIPROSES => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_DITOLAK => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function isBaru(): bool
    {
        return $this->status === self::STATUS_BARU;
    }

    public function isDibaca(): bool
    {
        return $this->status === self::STATUS_DIBACA;
    }

    public function isDiproses(): bool
    {
        return $this->status === self::STATUS_DIPROSES;
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    public function isDitolak(): bool
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function isTerlambat(): bool
    {
        if (! $this->batas_waktu || $this->isSelesai() || $this->isDitolak()) {
            return false;
        }

        return $this->batas_waktu->endOfDay()->isPast();
    }

    public function formattedBatasWaktu(): string
    {
        return $this->batas_waktu instanceof CarbonInterface
            ? $this->batas_waktu->translatedFormat('d F Y')
            : '-';
    }

    public function formattedDibacaAt(): string
    {
        return $this->dibaca_at instanceof CarbonInterface
            ? $this->dibaca_at->translatedFormat('d F Y H:i')
            : '-';
    }

    public function formattedSelesaiAt(): string
    {
        return $this->selesai_at instanceof CarbonInterface
            ? $this->selesai_at->translatedFormat('d F Y H:i')
            : '-';
    }

    /**
     * Tandai disposisi telah dibaca oleh penerima.
     */
    public function tandaiDibaca(?User $actor = null): void
    {
        if ($this->status !== self::STATUS_BARU) {
            return;
        }

        $statusLama = $this->status;
        $this->update([
            'status' => self::STATUS_DIBACA,
            'dibaca_at' => now(),
        ]);

        app(AuditLogger::class)->catat(
            'disposisi',
            'baca',
            $this,
            ['status' => $statusLama],
            ['status' => self::STATUS_DIBACA, 'dibaca_at' => $this->dibaca_at],
            $actor?->id ?? $this->kepada_user_id
        );
    }

    /**
     * Perbarui status proses disposisi.
     */
    public function proses(?User $actor = null): void
    {
        $statusLama = $this->status;
        $this->update([
            'status' => self::STATUS_DIPROSES,
            'dibaca_at' => $this->dibaca_at ?? now(),
        ]);

        app(AuditLogger::class)->catat(
            'disposisi',
            'proses',
            $this,
            ['status' => $statusLama],
            ['status' => self::STATUS_DIPROSES],
            $actor?->id ?? $this->kepada_user_id
        );

        if ($this->pemberi && $this->pemberi->id !== ($actor?->id ?? $this->kepada_user_id)) {
            $this->pemberi->notify(new DisposisiStatusChangedNotification($this, self::STATUS_DIPROSES));
        }
    }

    /**
     * Selesaikan disposisi dengan catatan opsional.
     */
    public function selesaikan(?string $catatan = null, ?User $actor = null): void
    {
        $statusLama = $this->status;
        $this->update([
            'status' => self::STATUS_SELESAI,
            'selesai_at' => now(),
            'catatan_penyelesaian' => $catatan,
        ]);

        app(AuditLogger::class)->catat(
            'disposisi',
            'selesai',
            $this,
            ['status' => $statusLama],
            ['status' => self::STATUS_SELESAI, 'selesai_at' => $this->selesai_at, 'catatan' => $catatan],
            $actor?->id ?? $this->kepada_user_id
        );

        if ($this->pemberi && $this->pemberi->id !== ($actor?->id ?? $this->kepada_user_id)) {
            $this->pemberi->notify(new DisposisiStatusChangedNotification($this, self::STATUS_SELESAI, $catatan));
        }

        // Cek jika seluruh disposisi surat ini sudah selesai, perbarui status surat jika masih didisposisikan
        if ($this->surat && $this->surat->status === Surat::STATUS_DIDISPOSISIKAN) {
            $semuaSelesai = ! $this->surat->disposisi()->whereNotIn('status', [self::STATUS_SELESAI, self::STATUS_DITOLAK])->exists();
            if ($semuaSelesai) {
                $statusSuratLama = $this->surat->status;
                $this->surat->update(['status' => Surat::STATUS_SELESAI]);

                app(AuditLogger::class)->catat(
                    'surat',
                    'selesai',
                    $this->surat,
                    ['status' => $statusSuratLama],
                    ['status' => Surat::STATUS_SELESAI],
                    $actor?->id ?? $this->kepada_user_id
                );
            }
        }
    }

    /**
     * Tolak disposisi dengan alasan penolakan wajib.
     */
    public function tolak(string $alasan, ?User $actor = null): void
    {
        $statusLama = $this->status;
        $this->update([
            'status' => self::STATUS_DITOLAK,
            'selesai_at' => now(),
            'catatan_penyelesaian' => $alasan,
        ]);

        app(AuditLogger::class)->catat(
            'disposisi',
            'tolak',
            $this,
            ['status' => $statusLama],
            ['status' => self::STATUS_DITOLAK, 'alasan' => $alasan],
            $actor?->id ?? $this->kepada_user_id
        );

        if ($this->pemberi && $this->pemberi->id !== ($actor?->id ?? $this->kepada_user_id)) {
            $this->pemberi->notify(new DisposisiStatusChangedNotification($this, self::STATUS_DITOLAK, $alasan));
        }
    }

    /**
     * Scope disposisi yang ditujukan kepada pengguna tertentu.
     *
     * @param Builder<Disposisi> $query
     */
    public function scopeUntukUser(Builder $query, User $user): void
    {
        $query->where('kepada_user_id', $user->id);
    }

    /**
     * Scope disposisi yang diberikan oleh pengguna tertentu.
     *
     * @param Builder<Disposisi> $query
     */
    public function scopeDariUser(Builder $query, User $user): void
    {
        $query->where('dari_user_id', $user->id);
    }

    /**
     * Scope disposisi yang masih aktif (belum selesai/ditolak).
     *
     * @param Builder<Disposisi> $query
     */
    public function scopeAktif(Builder $query): void
    {
        $query->whereIn('status', [self::STATUS_BARU, self::STATUS_DIBACA, self::STATUS_DIPROSES]);
    }
}
