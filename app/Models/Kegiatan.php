<?php

namespace App\Models;

use Database\Factories\KegiatanFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'kode',
    'nama',
    'tim_id',
    'ketua_tim_id',
    'tahun',
    'periode_mulai',
    'periode_selesai',
    'jadwal_teks',
    'warna',
    'is_active',
])]
class Kegiatan extends Model
{
    /** @use HasFactory<KegiatanFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'kegiatan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'periode_mulai' => 'date',
            'periode_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Tim pemilik kegiatan.
     *
     * @return BelongsTo<Tim, $this>
     */
    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class);
    }

    /**
     * Pegawai yang menjadi ketua tim kegiatan.
     *
     * Soft-deleted employees tetap dapat ditampilkan agar riwayat kegiatan
     * tidak kehilangan nama ketua.
     *
     * @return BelongsTo<User, $this>
     */
    public function ketuaTim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ketua_tim_id')->withTrashed();
    }

    /**
     * Agenda yang menggunakan kegiatan ini.
     *
     * @return HasMany<Agenda, $this>
     */
    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }

    /**
     * Scope a query to only include active records.
     *
     * @param  Builder<Kegiatan>  $query
     * @return Builder<Kegiatan>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Label kode kegiatan untuk kebutuhan tampilan.
     */
    public function kodeLabel(): string
    {
        return filled($this->kode) ? (string) $this->kode : '-';
    }

    /**
     * Label periode pelaksanaan dalam format Bahasa Indonesia.
     */
    public function periodeLabel(): string
    {
        if ($this->periode_mulai === null && $this->periode_selesai === null) {
            return 'Belum diatur';
        }

        if ($this->periode_mulai !== null && $this->periode_selesai !== null) {
            return $this->periode_mulai->translatedFormat('j F Y')
                .' s.d. '
                .$this->periode_selesai->translatedFormat('j F Y');
        }

        if ($this->periode_mulai !== null) {
            return 'Mulai '.$this->periode_mulai->translatedFormat('j F Y');
        }

        return 'Selesai '.$this->periode_selesai->translatedFormat('j F Y');
    }
}


