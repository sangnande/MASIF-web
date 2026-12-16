<?php

namespace App\Policies;

class AuditLogPolicy extends PermissionPolicy
{
    protected function permissionMap(): array
    {
        return ['viewAny' => 'auditlog.view', 'view' => 'auditlog.view'];
    }
}
