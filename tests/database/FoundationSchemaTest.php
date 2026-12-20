<?php

namespace Tests\Database;

use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/**
 * @internal
 */
final class FoundationSchemaTest extends CIUnitTestCase
{
    public function testFoundationTablesExistInIsolatedTestDatabase(): void
    {
        $db = Database::connect('tests');
        $tables = $db->listTables();

        foreach ([
            'jenis_objek',
            'tahun',
            'file',
            'halaman',
            'objek',
            'halaman_blok',
            'halaman_blok_media',
            'item_konten',
            'menu',
            'sub_menu',
            'struktur_organisasi',
            'redirect',
            'indeks_pencarian',
            'log_audit',
            'wp_cache_post',
            'wp_log_sinkron',
            'sapa_metrik',
            'sapa_ulasan',
            'sapa_log_sinkron',
            'drive_album_file',
            'drive_album_sync_log',
        ] as $table) {
            $this->assertContains($table, $tables, "Tabel {$table} belum tersedia di ppid_test.");
        }

        foreach (['jenis_konten', 'kategori_data', 'halaman_objek'] as $legacyTable) {
            $this->assertNotContains($legacyTable, $tables, "Tabel legacy {$legacyTable} tidak boleh ada pada skema v3.1.");
        }

        $this->assertFalse($db->fieldExists('jenis_konten_id', 'halaman'));
        $this->assertFalse($db->fieldExists('kategori_id', 'item_konten'));
        $this->assertTrue($db->fieldExists('folder_id', 'drive_album_sync_log'));
    }
}
