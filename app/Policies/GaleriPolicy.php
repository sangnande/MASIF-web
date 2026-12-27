<?php

namespace App\Policies;

use App\Models\User;

class GaleriPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'galeri.manage', 'view' => 'galeri.manage', 'create' => 'galeri.manage', 'update' => 'galeri.manage', 'delete' => 'galeri.manage'];
    }

    public function restore(User $user): bool
    {
        return $user->hasPermission('galeri.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermission('galeri.manage');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermission('galeri.manage');
    }

    public function forceDelete(User $user): bool
    {
        return false;
    }

    public function forceDeleteAny(User $user): bool
    {
        return false;
    }
}
