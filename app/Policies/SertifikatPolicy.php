<?php

namespace App\Policies;

use App\Models\User;

class SertifikatPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'sertifikat.manage',
            'view' => 'sertifikat.manage',
            'open' => 'sertifikat.open',
            'create' => 'sertifikat.manage',
            'update' => 'sertifikat.manage',
            'delete' => 'sertifikat.manage',
        ];
    }

    public function viewAny(User $user): bool
    {
        return ! $user->isPembina()
            && ($user->hasPermission('sertifikat.manage') || $user->hasPermission('sertifikat.open'));
    }

    public function view(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function open(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function restore(User $user): bool
    {
        return $user->hasPermission('sertifikat.manage');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermission('sertifikat.manage');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermission('sertifikat.manage');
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
