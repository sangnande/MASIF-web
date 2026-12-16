<?php

namespace App\Policies;

use App\Models\User;

abstract class PermissionPolicy
{
    /** @return array<string, string> */
    abstract protected function permissionMap(): array;

    public function viewAny(User $user): bool
    {
        return $this->allows($user, 'viewAny');
    }

    public function view(User $user): bool
    {
        return $this->allows($user, 'view');
    }

    public function create(User $user): bool
    {
        return $this->allows($user, 'create');
    }

    public function update(User $user): bool
    {
        return $this->allows($user, 'update');
    }

    public function delete(User $user): bool
    {
        return $this->allows($user, 'delete');
    }

    public function publish(User $user): bool
    {
        return $this->allows($user, 'publish');
    }

    public function archive(User $user): bool
    {
        return $this->allows($user, 'archive');
    }

    public function cancel(User $user): bool
    {
        return $this->allows($user, 'cancel');
    }

    protected function allows(User $user, string $ability): bool
    {
        $permission = $this->permissionMap()[$ability] ?? null;

        return $permission !== null && $user->hasPermission($permission);
    }
}
