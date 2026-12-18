<?php

namespace App\Libraries;

use RuntimeException;

class AuditLogger
{
    private \\CodeIgniter\\Database\\BaseConnection $db;

    public function __construct(?\\CodeIgniter\\Database\\BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    public function record(string $action, string $entity, ?int $entityId, string $summary): void
    {
        $user = auth()->user();
        $db = $this->db;

        $inserted = $db->table('log_audit')->insert([
            'user_id' => $user ? (int) $user->id : null,
            'username' => (string) ($user?->username ?? $user?->email ?? 'system'),
            'aksi' => $action,
            'entitas' => $entity,
            'entitas_id' => $entityId,
            'ringkasan' => mb_substr($summary, 0, 255),
            'ip' => service('request')->getIPAddress(),
            'user_agent' => mb_substr((string) service('request')->getUserAgent(), 0, 255),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if (! $inserted || $db->affectedRows() !== 1) {
            throw new RuntimeException('Activity Log gagal disimpan ke tabel log_audit.');
        }
    }
}
