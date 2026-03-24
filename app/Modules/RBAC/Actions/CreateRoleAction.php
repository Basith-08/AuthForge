<?php

namespace App\Modules\RBAC\Actions;

use App\Modules\RBAC\Models\Role;
use Illuminate\Support\Str;

class CreateRoleAction
{
    /**
     * Executes the creation of a new role.
     * 
     * @param array $data
     * @return Role
     */
    public function execute(array $data): Role
    {
        return Role::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'] ?? null,
        ]);
    }
}
