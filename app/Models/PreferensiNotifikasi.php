<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property bool $internal_enabled
 * @property bool $email_enabled
 * @property bool $whatsapp_enabled
 * @property bool $agenda_enabled
 * @property bool $cuti_enabled
 * @property bool $sppd_enabled
 * @property bool $spj_enabled
 * @property bool $surat_enabled
 * @property \Carbon\CarbonInterface $created_at
 * @property \Carbon\CarbonInterface $updated_at
 */
class PreferensiNotifikasi extends Model
{
    use HasFactory;

    protected $table = 'preferensi_notifikasi';

    protected $fillable = [
        'user_id',
        'internal_enabled',
        'email_enabled',
        'whatsapp_enabled',
        'agenda_enabled',
        'cuti_enabled',
        'sppd_enabled',
        'spj_enabled',
        'surat_enabled',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'internal_enabled' => 'boolean',
            'email_enabled' => 'boolean',
            'whatsapp_enabled' => 'boolean',
            'agenda_enabled' => 'boolean',
            'cuti_enabled' => 'boolean',
            'sppd_enabled' => 'boolean',
            'spj_enabled' => 'boolean',
            'surat_enabled' => 'boolean',
        ];
    }

    /**
     * Pemilik preferensi notifikasi.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Memeriksa apakah kategori modul tertentu diaktifkan oleh pengguna.
     */
    public function isCategoryEnabled(string $kategori): bool
    {
        return match (strtolower($kategori)) {
            'agenda' => $this->agenda_enabled,
            'cuti' => $this->cuti_enabled,
            'sppd' => $this->sppd_enabled,
            'spj' => $this->spj_enabled,
            'surat', 'disposisi' => $this->surat_enabled,
            default => true,
        };
    }
}
