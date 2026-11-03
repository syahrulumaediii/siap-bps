<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Services\PermissionRegistry;
use Illuminate\View\View;

class PermissionController extends Controller
{
    /**
     * Display all supported permissions and their roles.
     */
    public function index(): View
    {
        return view('admin.akses.permissions', [
            'permissionGroups' => PermissionRegistry::grouped(),
            'permissions' => Permission::query()
                ->with('roles:id,name,label')
                ->orderBy('modul')
                ->orderBy('name')
                ->get(),
        ]);
    }
}
