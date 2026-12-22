<?php

namespace App\Policies;

class ProposalLpjPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return [
            'viewAny' => 'proposal_lpj.manage', 'view' => 'proposal_lpj.manage',
            'create' => 'proposal_lpj.manage', 'update' => 'proposal_lpj.manage',
        ];
    }
}
