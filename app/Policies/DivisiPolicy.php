<?php

namespace App\Policies;

class DivisiPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'divisi.manage', 'view' => 'divisi.manage',
            'create' => 'divisi.manage', 'update' => 'divisi.manage',
        ];
    }
}
