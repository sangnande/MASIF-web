<?php

namespace App\Policies;

class PeriodePolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'periode.manage', 'view' => 'periode.manage',
            'create' => 'periode.manage', 'update' => 'periode.manage',
        ];
    }
}
