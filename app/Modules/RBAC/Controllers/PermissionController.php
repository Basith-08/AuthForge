<?php

namespace App\Modules\RBAC\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\RBAC\Models\Permission;
use App\Modules\RBAC\Actions\CreatePermissionAction;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::latest()->get();
        return view('admin.permissions.index', compact('permissions'));
    }

    public function store(Request $request, CreatePermissionAction $action)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:permissions,slug|regex:/^[a-z]+\.[a-z]+$/',
            'description' => 'nullable|string|max:1000',
        ], [
            'slug.regex' => 'The permission slug must be in the format resource.action (e.g., user.create).'
        ]);

        $action->execute($validated);

        return back()->with('success', 'Permission created successfully.');
    }
}
