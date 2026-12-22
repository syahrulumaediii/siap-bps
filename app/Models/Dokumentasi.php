<?php

namespace App\Models;

use Database\Factories\DokumentasiFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'agenda_id',
    'nama_file',
    'path',
    'tipe_file',
    'ukuran',
])]
class Dokumentasi extends Model
{
    /** @use HasFactory<DokumentasiFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'dokumentasi';

    /**
     * Agenda pemilik dokumentasi.
     *
     * @return BelongsTo<Agenda, $this>
     */
    public function agenda(): BelongsTo
    {
        return $this->belongsTo(Agenda::class);
    }

    /**
     * Ukuran file dalam format yang mudah dibaca.
     */
    public function ukuranLabel(): string
    {
        if ($this->ukuran >= 1_048_576) {
            return number_format($this->ukuran / 1_048_576, 2, ',', '.').' MB';
        }

        if ($this->ukuran >= 1_024) {
            return number_format($this->ukuran / 1_024, 2, ',', '.').' KB';
        }

        return $this->ukuran.' B';
    }

    /**
     * URL pratinjau file dokumentasi melalui route terotorisasi.
     */
    public function url(): string
    {
        return route('dokumentasi.preview', $this);
    }

    /**
     * Periksa apakah file berupa gambar.
     */
    public function isGambar(): bool
    {
        return str_starts_with((string) $this->tipe_file, 'image/')
            || in_array(strtolower(pathinfo((string) $this->path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);
    }
}


