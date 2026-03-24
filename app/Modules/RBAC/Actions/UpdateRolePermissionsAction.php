<?php

namespace App\Modules\RBAC\Actions;

use App\Modules\RBAC\Models\Role;

class UpdateRolePermissionsAction
{
    /**
     * Syncs permissions for a given role.
     * 
     * @param Role $role
     * @param array $permissionIds
     */
    public function execute(Role $role, array $permissionIds): void
    {
        $role->permissions()->sync($permissionIds);
    }
}
