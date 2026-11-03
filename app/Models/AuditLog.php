<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'modul',
    'aksi',
    'model_type',
    'model_id',
    'nilai_lama',
    'nilai_baru',
    'ip_address',
    'user_agent',
    'created_at',
])]
class AuditLog extends Model
{
    /**
     * Nama tabel audit trail.
     *
     * @var string
     */
    protected $table = 'audit_logs';

    /**
     * Audit log hanya menyimpan waktu dibuat.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nilai_lama' => 'array',
            'nilai_baru' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Pengguna yang melakukan aksi.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withTrashed();
    }
}

