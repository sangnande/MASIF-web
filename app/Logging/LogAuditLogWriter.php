<?php

namespace App\Logging;

use App\Contracts\AuditLogWriter;
use Illuminate\Support\Facades\Log;

class LogAuditLogWriter implements AuditLogWriter
{
    public function record(string $action, array $context): void
    {
        // TODO-VALIDASI: login/logout tidak dicatat; ganti adapter saat modul Audit Log tersedia.
        Log::channel(config('logging.default'))->info('RBAC audit event', [
            'action' => $action,
            'context' => $context,
        ]);
    }
}
