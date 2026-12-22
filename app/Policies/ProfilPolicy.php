<?php

namespace App\Policies;

class ProfilPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'profil.manage', 'view' => 'profil.manage',
            'create' => 'profil.manage', 'update' => 'profil.manage',
        ];
    }
}
