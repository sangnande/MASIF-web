<?php

namespace App\Policies;

class AnggaranPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'keuangan.view', 'view' => 'keuangan.view',
            'create' => 'anggaran.manage', 'update' => 'anggaran.manage',
        ];
    }
}
