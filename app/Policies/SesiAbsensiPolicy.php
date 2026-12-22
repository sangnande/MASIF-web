<?php

namespace App\Policies;

class SesiAbsensiPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'sesi_absensi.manage', 'view' => 'sesi_absensi.manage', 'create' => 'sesi_absensi.manage', 'update' => 'sesi_absensi.manage', 'delete' => 'sesi_absensi.manage'];
    }
}
