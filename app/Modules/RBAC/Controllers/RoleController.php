<?php

namespace App\Modules\RBAC\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\RBAC\Models\Role;
use App\Modules\RBAC\Models\Permission;
use App\Modules\RBAC\Actions\UpdateRolePermissionsAction;
use App\Modules\RBAC\Actions\CreateRoleAction;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all();
        
        return view('admin.roles.index', compact('roles', 'permissions'));
    }

    public function store(Request $request, CreateRoleAction $action)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'description' => 'nullable|string|max:1000',
        ]);

        $action->execute($validated);

        return back()->with('success', 'Role created successfully.');
    }

    public function updatePermissions(Request $request, Role $role, UpdateRolePermissionsAction $action)
    {
        $validated = $request->validate([
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $action->execute($role, $validated['permissions'] ?? []);

        return back()->with('success', 'Permissions updated successfully.');
    }
}
