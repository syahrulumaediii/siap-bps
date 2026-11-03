<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['modul', 'nama', 'is_active'])]
class ApprovalFlow extends Model
{
    use Auditable;

    /**
     * Nama tabel alur persetujuan.
     *
     * @var string
     */
    protected $table = 'approval_flows';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Tahapan pada alur ini.
     *
     * @return HasMany<ApprovalFlowStep, $this>
     */
    public function steps(): HasMany
    {
        return $this->hasMany(ApprovalFlowStep::class)->orderBy('urutan');
    }

    /**
     * Scope alur yang aktif.
     *
     * @param  Builder<ApprovalFlow>  $query
     * @return Builder<ApprovalFlow>
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}


