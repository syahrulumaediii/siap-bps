<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'label', 'modul', 'description'])]
class Permission extends Model
{
    use Auditable;

    /**
     * Nama tabel permission aplikasi.
     *
     * @var string
     */
    protected $table = 'permissions';

    /**
     * Role yang memiliki permission ini.
     *
     * @return BelongsToMany<RoleDefinition, $this>
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(RoleDefinition::class, 'role_permissions', 'permission_id', 'role_id')
            ->withTimestamps();
    }
}


