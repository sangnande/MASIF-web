<?php

namespace App\Policies;

use App\Models\User;

class IuranKasPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'iuran.view',
            'view' => 'iuran.view',
            'create' => 'iuran.manage',
            'update' => 'iuran.manage',
            'delete' => 'iuran.manage',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $user->canViewIuranKas();
    }

    public function view(User $user): bool
    {
        return $user->canViewIuranKas();
    }

    public function create(User $user): bool
    {
        return $user->canManageIuranKas();
    }

    public function update(User $user): bool
    {
        return $user->canManageIuranKas();
    }

    public function delete(User $user): bool
    {
        return $user->canManageIuranKas();
    }
}
