<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use App\Support\Terbilang;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property int $id
 * @property int $sppd_id
 * @property string|null $nomor_kuitansi
 * @property CarbonInterface $tanggal
 * @property string $penerima
 * @property string|float $nominal
 * @property string $terbilang
 * @property string $keterangan
 * @property string $status
 * @property int $created_by
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class Kuitansi extends Model
{
    use Auditable, HasFactory;

    protected $table = 'kuitansi';

    public const STATUS_DRAFT = 'draft';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_LUNAS = 'lunas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'agenda_id',
        'nomor_kuitansi',
        'tanggal',
        'penerima',
        'nominal',
        'terbilang',
        'keterangan',
        'status',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::saving(function (self $model): void {
            if (empty(trim((string) $model->terbilang)) && ! empty($model->nominal)) {
                $model->terbilang = Terbilang::make((float) $model->nominal);
            }
        });
    }

    /**
     * Relasi ke Agenda kegiatan.
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class, 'agenda_id');
    }

    /**
     * Relasi ke user pembuat kuitansi.
     *
     * @return BelongsTo<User, $this>
     */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Format nominal dalam mata uang Rupiah.
     */
    public function nominalFormatted(): string
    {
        return 'Rp '.number_format((float) $this->nominal, 0, ',', '.');
    }

    /**
     * Jejak tanda tangan digital pada kuitansi.
     *
     * @return MorphMany<TandaTanganDigital, $this>
     */
    public function tandaTanganDigital(): MorphMany
    {
        return $this->morphMany(TandaTanganDigital::class, 'reference');
    }

    /**
     * Tanda tangan digital terakhir pada kuitansi.
     */
    public function latestTandaTangan(): ?TandaTanganDigital
    {
        return $this->tandaTanganDigital()->latest('id')->first();
    }
}
