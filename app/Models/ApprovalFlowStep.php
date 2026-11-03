<?php

namespace App\Models;

use App\Enums\Role;
use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'approval_flow_id',
    'urutan',
    'role_penyetuju',
    'nama_tahap',
    'is_required',
])]
class ApprovalFlowStep extends Model
{
    use Auditable;

    /**
     * Nama tabel tahapan alur persetujuan.
     *
     * @var string
     */
    protected $table = 'approval_flow_steps';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'role_penyetuju' => Role::class,
            'is_required' => 'boolean',
        ];
    }

    /**
     * Alur induk tahapan.
     *
     * @return BelongsTo<ApprovalFlow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(ApprovalFlow::class, 'approval_flow_id');
    }
}


