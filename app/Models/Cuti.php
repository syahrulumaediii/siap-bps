<?php

namespace App\Models;

use Database\Factories\CutiFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'tanggal_mulai',
    'tanggal_selesai',
    'jenis_cuti',
    'keterangan',
    'created_by',
])]
class Cuti extends Model
{
    /** @use HasFactory<CutiFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'cuti';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
        ];
    }

    /**
     * Pegawai yang mengambil cuti.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Administrator yang mencatat cuti.
     *
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    /**
     * Hitung durasi cuti secara inklusif dalam hari.
     */
    public function durasiHari(): int
    {
        return (int) $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    /**
     * Label rentang tanggal cuti dalam Bahasa Indonesia.
     */
    public function tanggalLabel(): string
    {
        if ($this->tanggal_mulai->isSameDay($this->tanggal_selesai)) {
            return $this->tanggal_mulai->translatedFormat('j F Y');
        }

        return $this->tanggal_mulai->translatedFormat('j F Y')
            .' s.d. '
            .$this->tanggal_selesai->translatedFormat('j F Y');
    }
}


