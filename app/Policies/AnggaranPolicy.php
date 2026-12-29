<?php

namespace App\Policies;

use App\Models\User;

class AnggaranPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'anggaran.view',
            'view' => 'anggaran.view',
            'create' => 'anggaran.manage',
            'update' => 'anggaran.manage',
            'delete' => 'anggaran.delete',
            'cancel' => 'anggaran.cancel',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $user->canViewAnggaran();
    }

    public function view(User $user): bool
    {
        return $user->canViewAnggaran();
    }

    public function create(User $user): bool
    {
        return $user->canManageAnggaran();
    }

    public function update(User $user): bool
    {
        return $user->canManageAnggaran();
    }

    public function delete(User $user): bool
    {
        return $user->canManageAnggaran();
    }

    public function cancel(User $user): bool
    {
        return $user->canManageAnggaran();
    }
}