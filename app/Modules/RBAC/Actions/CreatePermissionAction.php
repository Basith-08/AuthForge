<?php

namespace App\Modules\RBAC\Actions;

use App\Modules\RBAC\Models\Permission;
use Illuminate\Support\Str;

class CreatePermissionAction
{
    /**
     * Executes the creation of a new permission.
     * 
     * @param array $data
     * @return Permission
     */
    public function execute(array $data): Permission
    {
        return Permission::create([
            'name' => $data['name'],
            'slug' => $data['slug'], // Permissions usually have a specific format like resource.action
            'description' => $data['description'] ?? null,
        ]);
    }
}
