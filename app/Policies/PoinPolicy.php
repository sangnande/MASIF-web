<?php

namespace App\Policies;

use App\Models\User;

class PoinPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'poin.view_all', 'view' => 'poin.view_all', 'create' => 'poin.manage', 'update' => 'poin.manage', 'delete' => 'poin.manage'];
    }

    public function viewOwn(User $user): bool
    {
        return $user->hasPermission('poin.view_own');
    }
}
