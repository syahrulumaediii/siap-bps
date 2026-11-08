<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Permission;
use App\Models\RoleDefinition;
use App\Services\PermissionRegistry;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed roles and the default permission matrix.
     */
    public function run(): void
    {
        $roles = [];

        $activeRoleNames = array_map(fn (Role $r) => $r->value, Role::cases());
        RoleDefinition::query()->whereNotIn('name', $activeRoleNames)->delete();

        foreach (Role::cases() as $role) {
            $roles[$role->value] = RoleDefinition::query()->updateOrCreate(
                ['name' => $role->value],
                [
                    'label' => $role->label(),
                    'description' => $this->deskripsi($role),
                ]
            );
        }

        foreach (PermissionRegistry::all() as $name => $metadata) {
            Permission::query()->updateOrCreate(
                ['name' => $name],
                [
                    'label' => $metadata['label'],
                    'modul' => $metadata['modul'],
                    'description' => $metadata['description'],
                ]
            );
        }

        foreach (Role::cases() as $role) {
            $permissionIds = Permission::query()
                ->whereIn('name', $role->defaultPermissions())
                ->pluck('id')
                ->all();

            $roles[$role->value]->permissions()->sync($permissionIds);
        }
    }

    /**
     * Get the role description shown on the role management page.
     */
    private function deskripsi(Role $role): string
    {
        return match ($role) {
            Role::Admin => 'Akses penuh sistem, master data, dan pengelolaan administrasi.',
            Role::Pimpinan => 'Melihat dashboard pimpinan, memverifikasi, serta menyetujui dan menandatangani dokumen.',
            Role::Pegawai => 'Mengelola agenda, pengajuan SPPD, SPJ, cuti, dan dokumen pribadi.',
        };
    }
}
