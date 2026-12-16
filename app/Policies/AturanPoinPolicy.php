<?php

namespace App\Policies;

class AturanPoinPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'aturan_poin.manage', 'view' => 'aturan_poin.manage',
            'create' => 'aturan_poin.manage', 'update' => 'aturan_poin.manage',
        ];
    }
}
