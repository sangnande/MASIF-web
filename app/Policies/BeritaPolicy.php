<?php

namespace App\Policies;

class BeritaPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'berita.manage', 'view' => 'berita.manage', 'create' => 'berita.manage', 'update' => 'berita.manage', 'delete' => 'berita.manage'];
    }
}
