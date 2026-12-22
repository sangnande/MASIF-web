<?php

namespace App\Policies;

class PrestasiPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'prestasi.manage', 'view' => 'prestasi.manage', 'create' => 'prestasi.manage', 'update' => 'prestasi.manage', 'delete' => 'prestasi.manage'];
    }
}
