<?php

namespace App\Contracts;

interface AuditLogWriter
{
    /** @param array<string, mixed> $context */
    public function record(string $action, array $context): void;
}
