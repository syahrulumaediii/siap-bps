<?php

namespace App\Models;

use App\Enums\Role;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surat';

    public const JENIS_MASUK = 'masuk';
    public const JENIS_KELUAR = 'keluar';

    public const SIFAT_BIASA = 'biasa';
    public const SIFAT_PENTING = 'penting';
    public const SIFAT_SEGERA = 'segera';
    public const SIFAT_RAHASIA = 'rahasia';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_DIAJUKAN = 'diajukan';
    public const STATUS_DITERIMA = 'diterima';
    public const STATUS_DIDISPOSISIKAN = 'didisposisikan';
    public const STATUS_DIPROSES = 'diproses';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIARSIPKAN = 'diarsipkan';
    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'jenis',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'pengirim',
        'penerima',
        'perihal',
        'ringkasan',
        'klasifikasi',
        'sifat',
        'agenda_id',
        'status',
        'file_surat_path',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
        ];
    }

    /**
     * Agenda terkait (opsional).
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    /**
     * Pembuat surat.
     *
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Daftar disposisi surat ini.
     *
     * @return HasMany<Disposisi, $this>
     */
    public function disposisi(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'surat_id')->latest();
    }

    /**
     * Daftar lampiran surat.
     *
     * @return HasMany<SuratLampiran, $this>
     */
    public function lampiran(): HasMany
    {
        return $this->hasMany(SuratLampiran::class, 'surat_id');
    }

    /**
     * Riwayat persetujuan dokumen jika ada.
     *
     * @return MorphMany<ApprovalHistory, $this>
     */
    public function approvalHistories(): MorphMany
    {
        return $this->morphMany(ApprovalHistory::class, 'approvable')->latest();
    }

    /**
     * Jejak tanda tangan digital pada dokumen surat.
     *
     * @return MorphMany<TandaTanganDigital, $this>
     */
    public function tandaTanganDigital(): MorphMany
    {
        return $this->morphMany(TandaTanganDigital::class, 'reference');
    }

    /**
     * Tanda tangan digital terakhir pada surat.
     */
    public function latestTandaTangan(): ?TandaTanganDigital
    {
        return $this->tandaTanganDigital()->latest('id')->first();
    }

    public function jenisLabel(): string
    {
        return match ($this->jenis) {
            self::JENIS_MASUK => 'Surat Masuk',
            self::JENIS_KELUAR => 'Surat Keluar',
            default => ucfirst((string) $this->jenis),
        };
    }

    public function sifatLabel(): string
    {
        return match ($this->sifat) {
            self::SIFAT_BIASA => 'Biasa',
            self::SIFAT_PENTING => 'Penting',
            self::SIFAT_SEGERA => 'Segera',
            self::SIFAT_RAHASIA => 'Rahasia',
            default => ucfirst((string) $this->sifat),
        };
    }

    public function sifatBadgeColor(): string
    {
        return match ($this->sifat) {
            self::SIFAT_RAHASIA => 'bg-rose-50 text-rose-700 ring-rose-600/20 border-rose-200',
            self::SIFAT_SEGERA => 'bg-amber-50 text-amber-700 ring-amber-600/20 border-amber-200',
            self::SIFAT_PENTING => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20 border-indigo-200',
            default => 'bg-slate-50 text-slate-700 ring-slate-600/20 border-slate-200',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_DIAJUKAN => 'Diajukan',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DIDISPOSISIKAN => 'Didisposisikan',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIARSIPKAN => 'Diarsipkan',
            self::STATUS_DITOLAK => 'Ditolak',
            default => ucfirst(str_replace('_', ' ', (string) $this->status)),
        };
    }

    public function statusBadgeColor(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'bg-slate-100 text-slate-700 border-slate-200',
            self::STATUS_DIAJUKAN => 'bg-sky-100 text-sky-800 border-sky-200',
            self::STATUS_DITERIMA => 'bg-blue-100 text-blue-800 border-blue-200',
            self::STATUS_DIDISPOSISIKAN => 'bg-purple-100 text-purple-800 border-purple-200',
            self::STATUS_DIPROSES => 'bg-amber-100 text-amber-800 border-amber-200',
            self::STATUS_SELESAI => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            self::STATUS_DIARSIPKAN => 'bg-zinc-100 text-zinc-800 border-zinc-200',
            self::STATUS_DITOLAK => 'bg-rose-100 text-rose-800 border-rose-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function isRahasia(): bool
    {
        return $this->sifat === self::SIFAT_RAHASIA;
    }

    public function isDiarsipkan(): bool
    {
        return $this->status === self::STATUS_DIARSIPKAN;
    }

    public function formattedTanggalSurat(): string
    {
        return $this->tanggal_surat instanceof CarbonInterface
            ? $this->tanggal_surat->translatedFormat('d F Y')
            : '-';
    }

    public function formattedTanggalDiterima(): string
    {
        return $this->tanggal_diterima instanceof CarbonInterface
            ? $this->tanggal_diterima->translatedFormat('d F Y')
            : '-';
    }

    /**
     * Periksa apakah pengguna memiliki hak melihat surat ini.
     */
    public function canBeViewedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        // Admin & Admin Umum dapat melihat semua surat
        if ($user->isAdmin() || $user->hasRole(Role::Admin, Role::AdminUmum)) {
            return true;
        }

        // Pimpinan dapat melihat semua surat
        if ($user->hasRole(Role::Pimpinan)) {
            return true;
        }

        // Pembuat surat dapat melihat suratnya
        if ($this->created_by === $user->id) {
            return true;
        }

        // Penerima disposisi surat ini
        if ($this->disposisi()->where('kepada_user_id', $user->id)->exists()) {
            return true;
        }

        // Pembuat disposisi surat ini
        if ($this->disposisi()->where('dari_user_id', $user->id)->exists()) {
            return true;
        }

        // Terkait dengan agenda pengguna
        if ($this->agenda && $this->agenda->user_id === $user->id) {
            return true;
        }

        // Jika surat tidak bersifat rahasia, pengguna dengan permission surat.view-all dapat melihat
        if (! $this->isRahasia() && $user->can('surat.view-all')) {
            return true;
        }

        return false;
    }

    /**
     * Scope surat masuk.
     *
     * @param Builder<Surat> $query
     */
    public function scopeMasuk(Builder $query): void
    {
        $query->where('jenis', self::JENIS_MASUK);
    }

    /**
     * Scope surat keluar.
     *
     * @param Builder<Surat> $query
     */
    public function scopeKeluar(Builder $query): void
    {
        $query->where('jenis', self::JENIS_KELUAR);
    }

    /**
     * Scope surat yang diarsipkan.
     *
     * @param Builder<Surat> $query
     */
    public function scopeArsip(Builder $query): void
    {
        $query->where('status', self::STATUS_DIARSIPKAN);
    }

    /**
     * Scope batasi akses surat berdasarkan pengguna yang login.
     *
     * @param Builder<Surat> $query
     */
    public function scopeForUser(Builder $query, User $user): void
    {
        // Admin, Admin Umum, dan Pimpinan dapat melihat seluruh surat
        if ($user->isAdmin() || $user->hasRole(Role::Admin, Role::AdminUmum, Role::Pimpinan)) {
            return;
        }

        // Jika verifikator dengan permission view-all, surat non-rahasia atau yang melibatkan dirinya
        if ($user->can('surat.view-all')) {
            $query->where(function (Builder $q) use ($user) {
                $q->where('sifat', '!=', self::SIFAT_RAHASIA)
                    ->orWhere('created_by', $user->id)
                    ->orWhereHas('disposisi', fn (Builder $d) => $d->where('kepada_user_id', $user->id)->orWhere('dari_user_id', $user->id))
                    ->orWhereHas('agenda', fn (Builder $a) => $a->where('user_id', $user->id));
            });
            return;
        }

        // Pegawai biasa: hanya surat miliknya, disposisi untuknya/darinya, atau agenda miliknya
        $query->where(function (Builder $q) use ($user) {
            $q->where('created_by', $user->id)
                ->orWhereHas('disposisi', fn (Builder $d) => $d->where('kepada_user_id', $user->id)->orWhere('dari_user_id', $user->id))
                ->orWhereHas('agenda', fn (Builder $a) => $a->where('user_id', $user->id));
        });
    }

    /**
     * Scope multi-kriteria filter surat.
     *
     * @param Builder<Surat> $query
     * @param array<string, mixed> $filters
     */
    public function scopeFilter(Builder $query, array $filters): void
    {
        if (filled($filters['q'] ?? null)) {
            $keyword = trim((string) $filters['q']);
            $query->where(function (Builder $q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%{$keyword}%")
                    ->orWhere('perihal', 'like', "%{$keyword}%")
                    ->orWhere('pengirim', 'like', "%{$keyword}%")
                    ->orWhere('penerima', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%");
            });
        }

        if (filled($filters['jenis'] ?? null)) {
            $query->where('jenis', $filters['jenis']);
        }

        if (filled($filters['status'] ?? null)) {
            $query->where('status', $filters['status']);
        }

        if (filled($filters['sifat'] ?? null)) {
            $query->where('sifat', $filters['sifat']);
        }

        if (filled($filters['klasifikasi'] ?? null)) {
            $query->where('klasifikasi', 'like', "%{$filters['klasifikasi']}%");
        }

        if (filled($filters['bulan'] ?? null)) {
            $query->whereMonth('tanggal_surat', (int) $filters['bulan']);
        }

        if (filled($filters['tahun'] ?? null)) {
            $query->whereYear('tanggal_surat', (int) $filters['tahun']);
        }
    }
}
