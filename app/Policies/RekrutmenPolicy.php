<?php

namespace App\Policies;

class RekrutmenPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'rekrutmen.manage', 'view' => 'rekrutmen.manage',
            'create' => 'rekrutmen.manage', 'update' => 'rekrutmen.manage',
        ];
    }
}
