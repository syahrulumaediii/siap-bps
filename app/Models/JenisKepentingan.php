<?php

namespace App\Models;

use Database\Factories\JenisKepentinganFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'is_active'])]
class JenisKepentingan extends Model
{
    /** @use HasFactory<JenisKepentinganFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'jenis_kepentingan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope a query to only include active records.
     *
     * @param  Builder<JenisKepentingan>  $query
     * @return Builder<JenisKepentingan>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Agenda yang menggunakan jenis kepentingan ini.
     *
     * @return HasMany<Agenda, $this>
     */
    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }
}


