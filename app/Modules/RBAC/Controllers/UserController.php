<?php

namespace App\Modules\RBAC\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Modules\RBAC\Models\Role;
use App\Modules\RBAC\Actions\AssignRoleAction;
use App\Modules\RBAC\Actions\CreateUserAction;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->latest()->get();
        $roles = Role::all();
        
        return view('admin.users.index', compact('users', 'roles'));
    }

    public function store(Request $request, CreateUserAction $action)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id'
        ]);

        $action->execute($validated);

        return back()->with('success', 'User created successfully.');
    }

    public function assignRoles(Request $request, User $user, AssignRoleAction $action)
    {
        $validated = $request->validate([
            'roles' => 'array',
            'roles.*' => 'exists:roles,id'
        ]);

        $action->execute($user, $validated['roles'] ?? []);

        return back()->with('success', 'Roles assigned successfully.');
    }
}
