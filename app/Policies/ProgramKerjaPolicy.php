<?php

namespace App\Policies;

use App\Models\User;

class ProgramKerjaPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        // TODO-VALIDASI: program kerja hanya diarsipkan, bukan dihapus permanen.
        return [
            'viewAny' => 'proker.view', 'view' => 'proker.view',
            'create' => 'proker.manage', 'update' => 'proker.manage',
            'publish' => 'proker.publish', 'archive' => 'proker.archive',
        ];
    }

    public function viewAny(User $user): bool
    {
        return $user->hasPermission('proker.view') || $user->hasPermission('proker.manage');
    }

    public function view(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user): bool
    {
        return $user->hasPermission('proker.archive');
    }

    public function restore(User $user): bool
    {
        return $user->hasPermission('proker.archive');
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasPermission('proker.archive');
    }

    public function restoreAny(User $user): bool
    {
        return $user->hasPermission('proker.archive');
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
