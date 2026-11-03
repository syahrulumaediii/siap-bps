<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateRolePermissionsRequest;
use App\Models\Permission;
use App\Models\RoleDefinition;
use App\Services\AuditLogger;
use App\Services\PermissionRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleManagementController extends Controller
{
    /**
     * Display roles and their permissions.
     */
    public function index(): View
    {
        return view('admin.akses.roles', [
            'roles' => RoleDefinition::query()
                ->with('permissions:id,name')
                ->orderBy('id')
                ->get(),
            'permissionGroups' => PermissionRegistry::grouped(),
        ]);
    }

    /**
     * Update the permission matrix for one role.
     */
    public function updatePermissions(
        UpdateRolePermissionsRequest $request,
        RoleDefinition $role,
        AuditLogger $audit
    ): RedirectResponse {
        if ($role->name === 'admin') {
            return redirect()
                ->route('admin.roles.index')
                ->with('error', 'Permission Administrator utama tidak dapat diubah.');
        }

        $namaSebelum = $role->permissions()->pluck('name')->sort()->values()->all();
        $permissionIds = Permission::query()
            ->whereIn('name', $request->validated('permissions', []))
            ->pluck('id')
            ->all();

        $role->permissions()->sync($permissionIds);

        $namaSesudah = $role->permissions()->pluck('name')->sort()->values()->all();

        $audit->catat(
            'role',
            'ubah',
            $role,
            ['permissions' => $namaSebelum],
            ['permissions' => $namaSesudah]
        );

        return redirect()
            ->route('admin.roles.index')
            ->with('success', 'Permission role '.$role->label.' berhasil diperbarui.');
    }
}
