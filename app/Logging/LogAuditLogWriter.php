<?php

namespace App\Logging;

use App\Contracts\AuditLogWriter;
use App\Models\AuditLog;

class LogAuditLogWriter implements AuditLogWriter
{
    public function record(string $action, array $context): void
    {
        // Login dan logout tidak dicatat.
        if (in_array(strtolower(trim($action)), [
            'login',
            'logout',
            'auth.login',
            'auth.logout',
        ], true)) {
            return;
        }

        $targetUserId = $context['target_user_id'] ?? null;

        $before = $context['before'] ?? null;
        $after = $context['after'] ?? null;

        // Menyesuaikan data aktivitas RBAC yang sudah tersedia.
        if ($action === 'role.assigned') {
            $after ??= [
                'role_id' => $context['role_id'] ?? null,
            ];
        }

        if ($action === 'role.changed') {
            $before ??= [
                'role_ids' => $context['previous_role_ids'] ?? [],
            ];

            $after ??= [
                'role_id' => $context['new_role_id'] ?? null,
            ];
        }

        if ($action === 'role.revoked') {
            $before ??= [
                'role_id' => $context['role_id'] ?? null,
            ];
        }

        // Menyaring seluruh data sebelum disimpan.
        $before = is_array($before)
            ? $this->sanitizeContext($before)
            : null;

        $after = is_array($after)
            ? $this->sanitizeContext($after)
            : null;

        $sanitizedContext = $this->sanitizeContext($context);

        AuditLog::create([
            'actor_user_id' => $context['actor_user_id'] ?? null,
            'action' => $action,
            'entity_type' => $context['entity_type']
                ?? ($targetUserId !== null ? \App\Models\User::class : null),
            'entity_id' => $context['entity_id'] ?? $targetUserId,
            'before' => $before,
            'after' => $after,
            'context' => $sanitizedContext,
            'created_at' => now(),
        ]);
    }

    /**
     * Menghapus informasi sensitif dari data audit.
     *
     * @param array<string, mixed> $context
     * @return array<string, mixed>
     */
    private function sanitizeContext(array $context): array
    {
        $sensitiveKeys = [
            'password',
            'current_password',
            'password_confirmation',
            'password_hash',
            'token',
            'access_token',
            'refresh_token',
            'remember_token',
            'api_key',
            'secret',
            'client_secret',
        ];

        $sanitized = [];

        foreach ($context as $key => $value) {
            if (in_array(strtolower((string) $key), $sensitiveKeys, true)) {
                continue;
            }

            $sanitized[$key] = is_array($value)
                ? $this->sanitizeContext($value)
                : $value;
        }

        return $sanitized;
    }
}
