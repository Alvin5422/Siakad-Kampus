<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')
            ->with('permissions')
            ->orderBy('name')
            ->get();

        $permissions = Permission::orderBy('name')->get()->groupBy(function (Permission $permission) {
            return explode('.', $permission->name)[0];
        });

        return view('superadmin.roles.index', compact('roles', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        activityLog(
            'roles-sync',
            'Role & permission diperbarui',
            'Permission untuk role ' . $role->name . ' berhasil diperbarui.',
            'info'
        );

        return back()->with('success', 'Permission role berhasil diperbarui.');
    }
}
