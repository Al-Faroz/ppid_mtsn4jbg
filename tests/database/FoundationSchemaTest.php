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
            'jenis_konten',
            'kategori_data',
            'tahun',
            'file',
            'halaman',
            'objek',
            'halaman_objek',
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
            'sapa_log_sinkron',
        ] as $table) {
            $this->assertContains($table, $tables, "Tabel {$table} belum tersedia di ppid_test.");
        }
    }
}
