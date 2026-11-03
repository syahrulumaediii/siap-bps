<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $spj_id
 * @property string $jenis_dokumen
 * @property string|null $nama_file
 * @property string|null $path
 * @property string|null $tipe_file
 * @property int|null $ukuran
 * @property bool $is_required
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class SpjDokumen extends Model
{
    use Auditable, HasFactory;

    protected $table = 'spj_dokumen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'spj_id',
        'jenis_dokumen',
        'nama_file',
        'path',
        'tipe_file',
        'ukuran',
        'is_required',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'ukuran' => 'integer',
        ];
    }

    /**
     * Relasi ke SPJ induk.
     *
     * @return BelongsTo<Spj, $this>
     */
    public function spj(): BelongsTo
    {
        return $this->belongsTo(Spj::class, 'spj_id');
    }

    /**
     * Periksa apakah file bukti sudah diunggah.
     */
    public function isUploaded(): bool
    {
        return ! empty($this->path);
    }

    /**
     * Format ukuran berkas dalam KB atau MB.
     */
    public function ukuranFormatted(): string
    {
        if (! $this->ukuran) {
            return '—';
        }

        if ($this->ukuran >= 1048576) {
            return number_format($this->ukuran / 1048576, 2).' MB';
        }

        return number_format($this->ukuran / 1024, 1).' KB';
    }

    /**
     * Tentukan apakah file bertipe PDF.
     */
    public function isPdf(): bool
    {
        return $this->tipe_file === 'application/pdf';
    }

    /**
     * Tentukan apakah file bertipe gambar.
     */
    public function isImage(): bool
    {
        return str_starts_with((string) $this->tipe_file, 'image/');
    }
}
