<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratLampiran extends Model
{
    use HasFactory;

    protected $table = 'surat_lampiran';

    protected $fillable = [
        'surat_id',
        'nama_file',
        'path',
        'tipe_file',
        'ukuran',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ukuran' => 'integer',
        ];
    }

    /**
     * Surat pemilik lampiran ini.
     *
     * @return BelongsTo<Surat, $this>
     */
    public function surat(): BelongsTo
    {
        return $this->belongsTo(Surat::class, 'surat_id');
    }

    /**
     * Format ukuran file dalam KB atau MB.
     */
    public function formattedUkuran(): string
    {
        if ($this->ukuran >= 1048576) {
            return number_format($this->ukuran / 1048576, 2, ',', '.').' MB';
        }

        return number_format($this->ukuran / 1024, 0, ',', '.').' KB';
    }

    public function isPdf(): bool
    {
        return str_contains(strtolower($this->tipe_file), 'pdf')
            || str_ends_with(strtolower($this->nama_file), '.pdf');
    }

    public function isDocx(): bool
    {
        return str_contains(strtolower($this->tipe_file), 'word')
            || str_ends_with(strtolower($this->nama_file), '.docx')
            || str_ends_with(strtolower($this->nama_file), '.doc');
    }

    public function isImage(): bool
    {
        return str_starts_with(strtolower($this->tipe_file), 'image/')
            || preg_match('/\.(jpg|jpeg|png|webp)$/i', $this->nama_file);
    }
}
