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
            Role::Admin => 'Akses penuh sistem dan administrasi role/permission.',
            Role::AdminUmum => 'Mengelola data pegawai, surat, SPPD, dokumen perjalanan, template, dan laporan umum.',
            Role::AdminKeuangan => 'Memeriksa pengeluaran riil, kuitansi, SPJ, dan status pencairan.',
            Role::Pimpinan => 'Melihat dashboard serta menyetujui dan menandatangani dokumen.',
            Role::Verifikator => 'Memeriksa kelengkapan dokumen dan memberikan catatan revisi.',
            Role::OperatorTim => 'Membantu input agenda, surat, dan dokumen untuk timnya.',
            Role::Pegawai => 'Mengelola agenda dan dokumen pribadi.',
        };
    }
}
