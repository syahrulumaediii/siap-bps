<?php

namespace App\Models\Concerns;

use App\Models\RoleDefinition;

trait HasPermissions
{
    /**
     * Cached permission names for the current user instance.
     *
     * @var array<int, string>|null
     */
    private ?array $cachedPermissionNames = null;

    /**
     * Determine whether the user has a permission.
     */
    public function hasPermission(string $permission): bool
    {
        return in_array($permission, $this->permissionNames(), true);
    }

    /**
     * Get the permission names granted to the user's role.
     *
     * @return array<int, string>
     */
    public function permissionNames(): array
    {
        if ($this->cachedPermissionNames !== null) {
            return $this->cachedPermissionNames;
        }

        $role = $this->role;

        if ($role === null) {
            return $this->cachedPermissionNames = [];
        }

        $roleDefinition = RoleDefinition::query()
            ->where('name', $role->value)
            ->with('permissions:id,name')
            ->first();

        $names = $roleDefinition !== null
            ? $roleDefinition->permissions->pluck('name')->all()
            : $role->defaultPermissions();

        return $this->cachedPermissionNames = array_values(array_unique($names));
    }

    /**
     * Clear the cached permissions for this instance.
     */
    public function forgetPermissionCache(): void
    {
        $this->cachedPermissionNames = null;
    }
}
