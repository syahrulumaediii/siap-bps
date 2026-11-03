<?php

namespace App\Models;

use App\Enums\ApprovalStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'modul',
    'reference_type',
    'reference_id',
    'status',
    'catatan',
    'acted_by',
    'acted_at',
])]
class ApprovalHistory extends Model
{
    /**
     * Nama tabel riwayat persetujuan.
     *
     * @var string
     */
    protected $table = 'approval_histories';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ApprovalStatus::class,
            'acted_at' => 'datetime',
        ];
    }

    /**
     * Pengguna yang melakukan tindakan.
     *
     * @return BelongsTo<User, $this>
     */
    public function actedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by')->withTrashed();
    }
}

