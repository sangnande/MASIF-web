<?php

namespace App\Policies;

use App\Models\User;

class AbsensiPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'absensi.view_all', 'view' => 'absensi.view_all', 'create' => 'absensi.manage', 'update' => 'absensi.manage', 'delete' => 'absensi.manage'];
    }

    public function viewOwn(User $user): bool
    {
        return $user->hasPermission('absensi.view_own');
    }
}
