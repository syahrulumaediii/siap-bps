<?php

namespace App\Models;

use App\Enums\Role;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\HasPermissions;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'nip',
    'email',
    'no_whatsapp',
    'name',
    'jabatan',
    'golongan',
    'status_kepegawaian',
    'unit_kerja',
    'tim_id',
    'role',
    'is_active',
    'password',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Auditable, HasApiTokens, HasFactory, HasPermissions, Notifiable, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => Role::class,
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine whether the user is an administrator area user.
     */
    public function isAdmin(): bool
    {
        return $this->role?->isAdminArea() === true;
    }

    /**
     * Determine whether the user is the super administrator.
     */
    public function isSuperAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    /**
     * Determine whether the user is an employee or team operator.
     */
    public function isPegawai(): bool
    {
        return $this->role?->isPersonalArea() === true;
    }

    /**
     * Determine whether the user uses the approval panel.
     */
    public function isPanelUser(): bool
    {
        return $this->role?->isPanelArea() === true;
    }

    /**
     * Determine whether the user is a Pimpinan.
     */
    public function isPimpinan(): bool
    {
        return $this->role === Role::Pimpinan;
    }

    /**
     * Determine whether the user is a Verifikator.
     */
    public function isVerifikator(): bool
    {
        return $this->role === Role::Verifikator;
    }

    /**
     * Determine whether the user is an Admin Keuangan.
     */
    public function isAdminKeuangan(): bool
    {
        return $this->role === Role::AdminKeuangan;
    }

    /**
     * Determine whether the user is an Admin Umum.
     */
    public function isAdminUmum(): bool
    {
        return $this->role === Role::AdminUmum;
    }

    /**
     * Get the dashboard route name for the user.
     */
    public function dashboardRoute(): string
    {
        return $this->role?->dashboardRoute() ?? 'dashboard';
    }

    /**
     * Determine whether the user has one of the given roles.
     *
     * @param  \App\Enums\Role|string|array<int, \App\Enums\Role|string>  ...$roles
     */
    public function hasRole(Role|string|array ...$roles): bool
    {
        if ($this->role === null) {
            return false;
        }

        $flattened = collect($roles)->flatten()->map(
            fn ($role): string => $role instanceof Role ? $role->value : (string) $role
        )->all();

        return in_array($this->role->value, $flattened, true);
    }

    /**
     * Build the user's display initials.
     */
    public function initials(): string
    {
        return collect(explode(' ', $this->name))
            ->filter()
            ->take(2)
            ->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');
    }

    /**
     * Scope a query to only include active users.
     *
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Tim tempat pegawai ditempatkan.
     *
     * @return BelongsTo<Tim, $this>
     */
    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class);
    }

    /**
     * Kegiatan yang dipimpin oleh pegawai ini.
     *
     * @return HasMany<Kegiatan, $this>
     */
    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class, 'ketua_tim_id');
    }

    /**
     * Cuti milik pegawai.
     *
     * @return HasMany<Cuti, $this>
     */
    public function cuti(): HasMany
    {
        return $this->hasMany(Cuti::class);
    }

    /**
     * Agenda milik pegawai.
     *
     * @return HasMany<Agenda, $this>
     */
    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }

    /**
     * Agenda yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Agenda, $this>
     */
    public function agendaDibuat(): HasMany
    {
        return $this->hasMany(Agenda::class, 'created_by');
    }

    /**
     * SPPD pelaksanaan perjalanan dinas pegawai ini.
     *
     * @return HasMany<Sppd, $this>
     */
    public function sppd(): HasMany
    {
        return $this->hasMany(Sppd::class, 'user_id');
    }

    /**
     * SPPD yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Sppd, $this>
     */
    public function sppdDibuat(): HasMany
    {
        return $this->hasMany(Sppd::class, 'created_by');
    }

    /**
     * Pengeluaran riil yang dibuat oleh pengguna ini.
     *
     * @return HasMany<PengeluaranRiil, $this>
     */
    public function pengeluaranRiilDibuat(): HasMany
    {
        return $this->hasMany(PengeluaranRiil::class, 'created_by');
    }

    /**
     * Kuitansi yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Kuitansi, $this>
     */
    public function kuitansiDibuat(): HasMany
    {
        return $this->hasMany(Kuitansi::class, 'created_by');
    }

    /**
     * SPJ yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Spj, $this>
     */
    public function spjDibuat(): HasMany
    {
        return $this->hasMany(Spj::class, 'created_by');
    }

    /**
     * Surat yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Surat, $this>
     */
    public function suratDibuat(): HasMany
    {
        return $this->hasMany(Surat::class, 'created_by');
    }

    /**
     * Disposisi yang diterima oleh pengguna ini.
     *
     * @return HasMany<Disposisi, $this>
     */
    public function disposisiDiterima(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'kepada_user_id');
    }

    /**
     * Disposisi yang diberikan oleh pengguna ini.
     *
     * @return HasMany<Disposisi, $this>
     */
    public function disposisiDiberikan(): HasMany
    {
        return $this->hasMany(Disposisi::class, 'dari_user_id');
    }

    /**
     * Accessor untuk nama agar konsisten ($user->nama atau $user->name).
     */
    public function getNamaAttribute(): string
    {
        return (string) $this->attributes['name'];
    }

    /**
     * Preferensi notifikasi pengguna (internal, email, WhatsApp).
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<PreferensiNotifikasi, $this>
     */
    public function preferensiNotifikasi(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(PreferensiNotifikasi::class, 'user_id')->withDefault([
            'internal_enabled' => true,
            'email_enabled' => false,
            'whatsapp_enabled' => false,
            'agenda_enabled' => true,
            'cuti_enabled' => true,
            'sppd_enabled' => true,
            'spj_enabled' => true,
            'surat_enabled' => true,
        ]);
    }

    /**
     * Tujuan pengiriman notifikasi email.
     */
    public function routeNotificationForMail(): ?string
    {
        return $this->email ?: null;
    }

    /**
     * Format nomor WhatsApp ke format internasional standar (628xxx).
     */
    public function formatWhatsAppNumber(): ?string
    {
        if (empty($this->no_whatsapp)) {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', (string) $this->no_whatsapp);

        if (str_starts_with($clean, '0')) {
            $clean = '62'.substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            $clean = '62'.$clean;
        }

        return $clean;
    }

    /**
     * Validasi nomor telepon format Indonesia.
     */
    public static function isValidIndonesianPhone(?string $number): bool
    {
        if (empty($number)) {
            return false;
        }

        $clean = preg_replace('/[^0-9]/', '', $number);

        return (bool) preg_match('/^(628|08|8)[1-9][0-9]{7,11}$/', $clean);
    }
}


