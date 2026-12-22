<?php

namespace App\Policies;

class UserPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'user.view', 'view' => 'user.view', 'create' => 'user.manage', 'update' => 'user.manage', 'delete' => 'user.manage'];
    }
}
