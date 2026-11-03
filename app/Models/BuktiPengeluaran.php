<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $pengeluaran_riil_id
 * @property string $nama_file
 * @property string $path
 * @property string $tipe_file
 * @property int $ukuran
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class BuktiPengeluaran extends Model
{
    use Auditable, HasFactory;

    protected $table = 'bukti_pengeluaran';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'pengeluaran_riil_id',
        'nama_file',
        'path',
        'tipe_file',
        'ukuran',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ukuran' => 'integer',
        ];
    }

    /**
     * Relasi ke pengeluaran riil induk.
     *
     * @return BelongsTo<PengeluaranRiil, $this>
     */
    public function pengeluaranRiil(): BelongsTo
    {
        return $this->belongsTo(PengeluaranRiil::class, 'pengeluaran_riil_id');
    }

    /**
     * Format ukuran file menjadi KB atau MB.
     */
    public function ukuranFormatted(): string
    {
        if ($this->ukuran >= 1048576) {
            return number_format($this->ukuran / 1048576, 2).' MB';
        }

        return number_format($this->ukuran / 1024, 1).' KB';
    }

    /**
     * Tentukan apakah file merupakan gambar.
     */
    public function isImage(): bool
    {
        return str_starts_with($this->tipe_file, 'image/');
    }

    /**
     * Tentukan apakah file merupakan PDF.
     */
    public function isPdf(): bool
    {
        return $this->tipe_file === 'application/pdf';
    }
}
