<?php

namespace App\Services;

use App\Models\Role;

class RoleService extends BaseService
{
    public function __construct(Role $role)
    {
        parent::__construct($role);
    }

    public function updatePermissions(Role $role, array $permissionIds)
    {
        $role->permissions()->sync($permissionIds);

        return $role->load('permissions');
    }
}