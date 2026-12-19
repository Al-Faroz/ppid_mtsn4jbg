<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/** @internal */
final class ObjectRegistryContractTest extends CIUnitTestCase
{
    public function testAllSevenMasterObjectTypesHaveValidRegistrySchemaDefaultsAndRenderer(): void
    {
        $db = Database::connect('tests');
        $expected = [
            'tombol_cta',
            'datatable',
            'grafik',
            'statistik',
            'kalender',
            'album_foto_drive',
            'embed_internal',
        ];

        $rows = $db->table('jenis_objek')
            ->where('aktif', 1)
            ->whereIn('kode', $expected)
            ->orderBy('kode', 'ASC')
            ->get()
            ->getResultArray();

        $this->assertCount(count($expected), $rows, 'Semua tujuh jenis Objek Master harus aktif di registry.');
        $this->assertSame($expected, array_values(array_intersect($expected, array_column($rows, 'kode'))));

        foreach ($rows as $row) {
            $code = (string) $row['kode'];
            $schema = json_decode((string) $row['skema_field'], true);
            $defaults = json_decode((string) $row['konfigurasi_default'], true);

            $this->assertIsArray($schema, $code . ': skema_field harus berupa JSON object valid.');
            $this->assertArrayHasKey('fields', $schema, $code . ': skema_field harus mendefinisikan fields.');
            $this->assertIsArray($schema['fields'], $code . ': fields harus berupa array.');
            $this->assertIsArray($defaults, $code . ': konfigurasi_default harus berupa JSON object valid.');
            $this->assertSame($code, $row['template_render'], $code . ': template renderer harus sesuai kode tipe.');
            $this->assertFileExists(APPPATH . 'Views/public/objects/' . $code . '.php');
        }

        $byCode = [];
        foreach ($rows as $row) {
            $byCode[$row['kode']] = json_decode((string) $row['konfigurasi_default'], true);
        }
        $this->assertSame('primary', $byCode['tombol_cta']['gaya'] ?? null);
        $this->assertArrayHasKey('kolom', $byCode['datatable']);
        $this->assertSame('bar', $byCode['grafik']['jenis'] ?? null);
        $this->assertSame('emerald', $byCode['statistik']['warna'] ?? null);
        $this->assertSame('bulan', $byCode['kalender']['mode'] ?? null);
    }
}
