<?php

namespace App\Policies;

use App\Models\User;

class SertifikatPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'sertifikat.manage', 'view' => 'sertifikat.manage', 'open' => 'sertifikat.open'];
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
}
