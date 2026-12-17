<?php

namespace App\Libraries;

class AuditLogger
{
    public function record(string $action, string $entity, ?int $entityId, string $summary): void
    {
        $user = auth()->user();
        db_connect()->table('log_audit')->insert([
            'user_id' => $user ? (int) $user->id : null,
            'username' => (string) ($user->username ?? $user->email ?? 'system'),
            'aksi' => $action,
            'entitas' => $entity,
            'entitas_id' => $entityId,
            'ringkasan' => mb_substr($summary, 0, 255),
            'ip' => service('request')->getIPAddress(),
            'user_agent' => mb_substr((string) service('request')->getUserAgent(), 0, 255),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
