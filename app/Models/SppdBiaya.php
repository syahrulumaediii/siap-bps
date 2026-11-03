<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'sppd_id',
    'jenis_biaya',
    'volume',
    'satuan',
    'tarif',
    'jumlah',
    'keterangan',
])]
class SppdBiaya extends Model
{
    use Auditable, HasFactory;

    /**
     * Nama tabel rincian biaya SPPD.
     *
     * @var string
     */
    protected $table = 'sppd_biaya';

    /**
     * Jenis biaya standar SPPD.
     *
     * @var array<int, string>
     */
    public const JENIS_BIAYA = [
        'Transport',
        'Uang Harian',
        'Penginapan',
        'Representasi',
        'Lainnya',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'volume' => 'decimal:2',
            'tarif' => 'decimal:2',
            'jumlah' => 'decimal:2',
        ];
    }

    /**
     * Boot model listeners.
     */
    protected static function booted(): void
    {
        static::saving(function (self $biaya): void {
            $biaya->jumlah = round((float) $biaya->volume * (float) $biaya->tarif, 2);
        });
    }

    /**
     * SPPD induk biaya ini.
     *
     * @return BelongsTo<Sppd, $this>
     */
    public function sppd(): BelongsTo
    {
        return $this->belongsTo(Sppd::class, 'sppd_id');
    }

    /**
     * Format tarif ke mata uang Rupiah.
     */
    public function tarifFormatted(): string
    {
        return 'Rp '.number_format((float) $this->tarif, 0, ',', '.');
    }

    /**
     * Format jumlah ke mata uang Rupiah.
     */
    public function jumlahFormatted(): string
    {
        return 'Rp '.number_format((float) $this->jumlah, 0, ',', '.');
    }
}
