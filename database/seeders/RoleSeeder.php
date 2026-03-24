<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Modules\RBAC\Models\Role;
use App\Modules\RBAC\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $userRole = Role::create(['name' => 'User', 'slug' => 'user']);

        $permissions = [
            ['name' => 'Create User', 'slug' => 'user.create'],
            ['name' => 'View User', 'slug' => 'user.view'],
            ['name' => 'Edit User', 'slug' => 'user.edit'],
            ['name' => 'Delete User', 'slug' => 'user.delete'],
            ['name' => 'Manage Roles', 'slug' => 'role.manage'],
            ['name' => 'Manage Permissions', 'slug' => 'permission.manage'],
        ];

        foreach ($permissions as $perm) {
            $permission = Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
            
            // Give all permissions to super admin and admin
            $superAdminRole->permissions()->attach($permission->id);
            $adminRole->permissions()->attach($permission->id);
        }

        // Specific permissions for regular user
        $userView = Permission::where('slug', 'user.view')->first();
        if ($userView) {
            $userRole->permissions()->attach($userView->id);
        }
    }
}
