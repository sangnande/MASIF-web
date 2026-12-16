<?php

namespace App\Policies;

class GaleriPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'galeri.manage', 'view' => 'galeri.manage', 'create' => 'galeri.manage', 'update' => 'galeri.manage', 'delete' => 'galeri.manage'];
    }
}
