<?php

namespace App\Policies;

use App\Models\User;

class BeritaPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'berita.manage', 'view' => 'berita.manage', 'create' => 'berita.manage', 'update' => 'berita.manage', 'delete' => 'berita.manage'];
    }

    public function restore(User $user): bool
    {
        return $user->hasPermission('berita.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermission('berita.manage');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermission('berita.manage');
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
