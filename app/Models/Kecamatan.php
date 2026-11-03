<?php

namespace App\Models;

use Database\Factories\KecamatanFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama'])]
class Kecamatan extends Model
{
    /** @use HasFactory<KecamatanFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'kecamatan';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kode' => 'string',
        ];
    }

    /**
     * Agenda yang menjadikan kecamatan ini sebagai tujuan.
     *
     * @return HasMany<Agenda, $this>
     */
    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class);
    }
}


