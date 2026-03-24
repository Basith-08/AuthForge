<?php

namespace App\Modules\RBAC\Actions;

use App\Models\User;
use App\Modules\RBAC\Models\Role;

class AssignRoleAction
{
    /**
     * Executes the assignment of roles to a given user.
     * 
     * @param User $user
     * @param array $roleIds
     */
    public function execute(User $user, array $roleIds): void
    {
        // Business logic: e.g., validation, notifications, or simple sync.
        $user->roles()->sync($roleIds);
    }
}
