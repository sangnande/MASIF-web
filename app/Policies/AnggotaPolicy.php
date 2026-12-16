<?php

namespace App\Policies;

class AnggotaPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'anggota.manage', 'view' => 'anggota.manage',
            'create' => 'anggota.manage', 'update' => 'anggota.manage',
        ];
    }
}
