<?php

namespace App\Models;

use Database\Factories\KecamatanFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'nilai_transport'])]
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
            'nilai_transport' => 'decimal:2',
        ];
    }

    /**
     * Format nilai standar biaya transport PP dalam Rupiah.
     */
    public function nilaiTransportFormatted(): string
    {
        return 'Rp ' . number_format((float) ($this->nilai_transport ?? 0), 0, ',', '.');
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


