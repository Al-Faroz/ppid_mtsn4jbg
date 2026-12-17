<?php

namespace Tests\\Database;

use App\\Libraries\\AuditLogger;
use CodeIgniter\\Test\\CIUnitTestCase;
use Config\\Database;

/**
 * @internal
 */
final class AuditLoggerIntegrationTest extends CIUnitTestCase
{
    public function testAuditRecordIsInsertedAndCanBeReadBack(): void
    {
        $db = Database::connect('tests');
        $summary = 'Integration test audit ' . bin2hex(random_bytes(8));

        try {
            (new AuditLogger())->record('buat', 'kategori', 987654, $summary);

            $row = $db->table('log_audit')
                ->where('ringkasan', $summary)
                ->get()
                ->getRowArray();

            $this->assertIsArray($row);
            $this->assertSame('system', $row['username']);
            $this->assertSame('buat', $row['aksi']);
            $this->assertSame('kategori', $row['entitas']);
            $this->assertSame('987654', (string) $row['entitas_id']);
            $this->assertNotEmpty($row['created_at']);
        } finally {
            $db->table('log_audit')->where('ringkasan', $summary)->delete();
        }
    }
}
