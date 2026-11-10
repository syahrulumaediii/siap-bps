<?php

namespace App\Models;

use Database\Factories\TimFactory;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama', 'warna', 'keterangan', 'kepala_tim_id'])]
class Tim extends Model
{
    /** @use HasFactory<TimFactory> */
    use Auditable, HasFactory;

    /**
     * Nama tabel mengikuti istilah domain aplikasi.
     *
     * @var string
     */
    protected $table = 'tim';

    /**
     * Pegawai yang ditunjuk sebagai kepala tim.
     *
     * @return BelongsTo<User, $this>
     */
    public function kepalaTim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kepala_tim_id')->withTrashed();
    }

    /**
     * Pegawai yang ditempatkan pada tim ini.
     *
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Kegiatan milik tim ini.
     *
     * @return HasMany<Kegiatan, $this>
     */
    public function kegiatan(): HasMany
    {
        return $this->hasMany(Kegiatan::class);
    }
}
