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

        // Hapus permission lama yang sudah tidak ada di PermissionRegistry
        Permission::query()
            ->whereNotIn('name', PermissionRegistry::allNames())
            ->delete();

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
            Role::Admin => 'Akses penuh sistem, master data, cuti, rekap, template laporan, persetujuan, audit log, dan manajemen akses.',
            Role::Pimpinan => 'Dashboard pimpinan, persetujuan agenda & cuti, verifikasi pengeluaran riil, serta tanda tangan digital dokumen.',
            Role::Pegawai => 'Mengelola kalender & agenda, arsip surat tugas, cuti pribadi, pengeluaran riil & kuitansi, serta tim (jika Kepala Tim).',
        };
    }
}
