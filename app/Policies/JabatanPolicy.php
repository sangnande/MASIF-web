<?php

namespace App\Policies;

class JabatanPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'jabatan.manage', 'view' => 'jabatan.manage',
            'create' => 'jabatan.manage', 'update' => 'jabatan.manage',
        ];
    }
}
