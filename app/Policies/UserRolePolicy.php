<?php

namespace App\Policies;

class UserRolePolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'user.view', 'view' => 'user.view', 'create' => 'role.assign', 'update' => 'role.assign', 'delete' => 'role.assign'];
    }
}
