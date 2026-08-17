<?php

namespace App\Services;
use Spatie\Permission\Models\Role;

use Spatie\Permission\Models\Permission;

class PermissionService
{
    public function getAllPermissions()
    {
        return Permission::all();
    }

    public function getAllRoles()
    {
        return Role::all();
    }

    public function assignPermissions(int $roleId,  array $permissions)
{
    $role = Role::findOrFail($roleId);

    $role->syncPermissions($permissions);
}

public function getRoleById(int $roleId)
{
    return Role::findOrFail($roleId);
}

public function deleteRole(int $roleId)
{
    $role = Role::findOrFail($roleId);

    $role->delete();
}
}
