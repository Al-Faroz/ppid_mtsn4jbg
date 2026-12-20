<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

/** @internal */
final class ObjectRegistryContractTest extends CIUnitTestCase
{
    public function testObjectAttachAndDeletionSerializeOnTheObjectRow(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $service = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $deleteStart = strpos($controller, 'public function delete(int $id)');
        $deleteEnd = strpos($controller, 'public function restore(int $id)', $deleteStart);
        $this->assertNotFalse($deleteStart);
        $this->assertNotFalse($deleteEnd);
        $delete = substr($controller, $deleteStart, $deleteEnd - $deleteStart);
        $attachStart = strpos($service, 'public function attachObject');
        $attachEnd = strpos($service, 'public function reorder', $attachStart);
        $this->assertNotFalse($attachStart);
        $this->assertNotFalse($attachEnd);
        $attach = substr($service, $attachStart, $attachEnd - $attachStart);
        $this->assertStringContainsString('FOR UPDATE', $delete);
        $this->assertStringContainsString('FOR UPDATE', $attach);
        $this->assertStringContainsString('lockEditablePage($pageId)', $attach);
        $this->assertStringContainsString('SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE', $service);
        $this->assertStringContainsString('$db->transBegin()', $delete);
        $this->assertStringContainsString('$this->db->transBegin()', $attach);
        $this->assertStringContainsString('$this->db->transCommit()', $attach);
        $this->assertStringContainsString('$this->db->transRollback()', $attach);
    }

    public function testPageEditorLocksPageBeforeAnyMutation(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $start = strpos($controller, 'public function saveEditor(int $id)');
        $end = strpos($controller, 'public function index()', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $editor = substr($controller, $start, $end - $start);
        $lock = strpos($editor, 'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $switch = strpos($editor, 'switch ($action)');
        $this->assertNotFalse($lock);
        $this->assertNotFalse($switch);
        $this->assertLessThan($switch, $lock, 'Page Editor must lock the parent page before dispatching any mutation.');
    }

    public function testPublicObjectRendererReceivesPageContextAndLocalDatatableLinksRequireHttps(): void
    {
        $pageView = file_get_contents(APPPATH . 'Views/public/page.php');
        $datatable = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');
        $this->assertStringContainsString("'page' => \$page", $pageView);
        $this->assertStringContainsString("strtolower(\$parts['scheme']) === 'https'", $datatable);
        $this->assertStringNotContainsString("['http', 'https']", $datatable);
    }

    public function testObjectRestoreLocksRowAndValidatesTrustedIntegrationReferences(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $start = strpos($source, 'public function restore(int $id)');
        $end = strpos($source, 'private function validatedObject', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $restore = substr($source, $start, $end - $start);
        $this->assertStringContainsString('FOR UPDATE', $restore);
        $this->assertStringContainsString('$type = $this->lockObjectTypeRow($db, (int) $candidate[\'jenis_objek_id\'])', $restore);
        $this->assertStringContainsString('$row[\'jenis_aktif\'] = $type[\'aktif\']', $restore);
        $this->assertStringContainsString("(int) \$row['jenis_aktif'] !== 1", $restore);
        $this->assertStringContainsString('TrustedSourceRegistry::driveSources()', $restore);
        $this->assertStringContainsString('TrustedSourceRegistry::resolveEmbedUrl($sourceKey, $path)', $restore);
        $this->assertStringContainsString("! in_array(\$code, self::ACTIVE_TYPES, true)", $restore);
        $this->assertStringContainsString("! in_array(\$activeInput, ['0', '1'], true)", $restore);
        $this->assertStringContainsString("->where('deleted_at', null)", $source);
    }

    public function testInactiveMasterObjectTypeIsBlockedFromAttachAndPublicRendering(): void
    {
        $pageBlocks = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $attachStart = strpos($pageBlocks, 'public function attachObject');
        $attachEnd = strpos($pageBlocks, 'public function reorder', $attachStart);
        $this->assertNotFalse($attachStart);
        $this->assertNotFalse($attachEnd);
        $attach = substr($pageBlocks, $attachStart, $attachEnd - $attachStart);

        $this->assertStringContainsString('SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE', $attach);
        $this->assertStringContainsString('(int) $type[\'aktif\'] !== 1', $attach);
        $this->assertStringContainsString("->where('jo.aktif', 1)", $renderer);
    }

    public function testItemAndMediaReferencesSerializeWithObjectAndFileDeletion(): void
    {
        $items = file_get_contents(APPPATH . 'Controllers/Manager/ItemKontenController.php');
        $media = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $blocks = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $master = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');

        $itemLock = strpos($items, '$this->lockManageableObject($db, $objekId)');
        $itemInsert = strpos($items, "->table('item_konten')->insert(\$data)");
        $typeLock = strpos($items, 'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE');
        $objectLock = strpos($items, 'WHERE o.id = ? AND o.deleted_at IS NULL');
        $fileLock = strpos($items, 'AND mime_type IN ($placeholders)');
        $this->assertNotFalse($itemLock);
        $this->assertNotFalse($itemInsert);
        $this->assertNotFalse($typeLock);
        $this->assertNotFalse($objectLock);
        $this->assertNotFalse($fileLock);
        $this->assertLessThan($itemInsert, $itemLock);
        $this->assertLessThan($objectLock, $typeLock);
        $fileLockStart = strpos($items, 'private function lockDocumentFile');
        $this->assertNotFalse($fileLockStart);
        $this->assertStringContainsString('FOR UPDATE', substr($items, $fileLockStart));

        $deleteStart = strpos($media, 'public function delete(int $id)');
        $deleteEnd = strpos($media, 'public function restore(int $id)', $deleteStart);
        $this->assertNotFalse($deleteStart);
        $this->assertNotFalse($deleteEnd);
        $delete = substr($media, $deleteStart, $deleteEnd - $deleteStart);
        $fileRowLock = strpos($delete, 'SELECT id FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NULL FOR UPDATE');
        $referenceCheck = strpos($delete, "->table('item_konten')->where('file_id', \$id)");
        $this->assertNotFalse($fileRowLock);
        $this->assertNotFalse($referenceCheck);
        $this->assertLessThan($referenceCheck, $fileRowLock);

        $richStart = strpos($blocks, 'public function updateRichText');
        $richEnd = strpos($blocks, 'public function attachObject', $richStart);
        $this->assertNotFalse($richStart);
        $this->assertNotFalse($richEnd);
        $rich = substr($blocks, $richStart, $richEnd - $richStart);
        $this->assertStringContainsString('$this->lockInlineMediaFiles($mediaIds)', $rich);
        $this->assertStringContainsString("->table('halaman_blok_media')->insert", $rich);
        $createStart = strpos($blocks, 'public function createRichText');
        $createEnd = strpos($blocks, 'public function updateRichText', $createStart);
        $this->assertNotFalse($createStart);
        $this->assertNotFalse($createEnd);
        $create = substr($blocks, $createStart, $createEnd - $createStart);
        $this->assertStringContainsString('$this->lockInlineMediaFiles($mediaIds)', $create);
        $this->assertStringContainsString("->table('halaman_blok_media')->insert", $create);
        $this->assertStringContainsString('private function lockInlineMediaFiles', $blocks);
        $this->assertStringContainsString('ORDER BY id ASC FOR UPDATE', $blocks);

        $persistStart = strpos($master, 'private function persistSettings');
        $persistEnd = strpos($master, 'private function referencedIntegrationSourceChanges', $persistStart);
        $this->assertNotFalse($persistStart);
        $this->assertNotFalse($persistEnd);
        $persist = substr($master, $persistStart, $persistEnd - $persistStart);
        $this->assertStringContainsString('SELECT id FROM file WHERE id = ? AND jenis = ?', $persist);
        $this->assertStringContainsString('FOR UPDATE', $persist);
        $this->assertLessThan(strpos($persist, "service('settings')->setMany"), strpos($persist, 'SELECT id FROM file WHERE id = ?'));
        $this->assertStringContainsString('SELECT GET_LOCK(?, 10)', $persist);
        $this->assertStringContainsString('SELECT RELEASE_LOCK(?)', $persist);
        $this->assertStringContainsString('finally {', $persist);
        $this->assertLessThan(strpos($persist, '$db->transBegin()'), strpos($persist, 'SELECT GET_LOCK(?, 10)'));
    }

    public function testMediaRestoreAndSiteIdentityUseDeliverableImageTypes(): void
    {
        $media = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $master = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $objects = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $this->assertStringContainsString('SELECT id FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NULL FOR UPDATE', $media);
        $this->assertStringContainsString('SELECT * FROM file WHERE id = ? AND jenis = ? AND deleted_at IS NOT NULL FOR UPDATE', $media);
        $this->assertStringContainsString("whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])", $master);
        $this->assertStringContainsString("mime_type IN ('image/jpeg', 'image/png', 'image/gif', 'image/webp')", $master);
        $this->assertStringContainsString("whereIn('mime_type',['image/jpeg','image/png','image/gif','image/webp'])", $objects);
        $this->assertStringContainsString("where('mime_type', 'image/png')", $master);
        $this->assertStringContainsString("'landing_hero_background' => 'image'", $master);
        $this->assertStringContainsString("'seo_og_default' => 'optional_image'", $master);
        $this->assertStringContainsString("whereIn('key', ['logo_path', 'favicon_path', 'landing_hero_background', 'seo_og_default'])", $media);
        $this->assertStringContainsString('site_url(ltrim($seoDefaultImage', file_get_contents(APPPATH . 'Views/public/layout.php'));
        $this->assertStringContainsString('Gambar Open Graph harus berupa URL HTTP(S) atau gambar Media Library.', $master);
        $this->assertStringContainsString("in_array(\$group, ['landing', 'umum', 'seo', 'wp'], true)", $master);
        $this->assertStringContainsString("id=\"seo-og-media-options\"", file_get_contents(APPPATH . 'Views/manager/master/settings.php'));
    }

    public function testPageBlockRestoreLocksAndValidatesTypeBeforeRestoringReference(): void
    {
        $service = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $start = strpos($service, 'public function restore(int $pageId, int $blockId)');
        $end = strpos($service, 'private function lockEditablePage', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $restore = substr($service, $start, $end - $start);

        $pageLock = strpos($restore, '$this->lockEditablePage($pageId)');
        $typeLock = strpos($restore, 'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE');
        $objectLock = strpos($restore, 'SELECT id, aktif FROM objek WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $blockLock = strpos($restore, 'SELECT id,konten FROM halaman_blok');
        $activationCheck = strpos($restore, '(int) $type[\'aktif\'] !== 1');
        foreach ([$pageLock, $typeLock, $objectLock, $blockLock, $activationCheck] as $position) {
            $this->assertNotFalse($position);
        }
        $this->assertLessThan($typeLock, $pageLock);
        $this->assertLessThan($objectLock, $typeLock);
        $this->assertLessThan($blockLock, $objectLock);
        $this->assertLessThan($blockLock, $activationCheck);
        $this->assertStringContainsString('$this->db->transBegin()', $restore);
        $this->assertStringContainsString('$this->db->transCommit()', $restore);
        $this->assertStringContainsString('$this->db->transRollback()', $restore);
        $this->assertStringContainsString('$this->lockInlineMediaFiles($this->inlineMediaIds', $restore);
    }

    public function testObjectRestoreLocksTypeBeforeObjectAndTrustedSourceValidation(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $start = strpos($source, 'public function restore(int $id)');
        $end = strpos($source, 'private function validatedObject', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $restore = substr($source, $start, $end - $start);

        $typeLock = strpos($restore, '$this->lockObjectTypeRow($db');
        $objectLock = strpos($restore, 'SELECT * FROM objek WHERE id = ? AND deleted_at IS NOT NULL FOR UPDATE');
        $sourceValidation = strpos($restore, 'TrustedSourceRegistry::driveSources()');
        $this->assertNotFalse($typeLock);
        $this->assertNotFalse($objectLock);
        $this->assertNotFalse($sourceValidation);
        $this->assertLessThan($objectLock, $typeLock);
        $this->assertLessThan($sourceValidation, $objectLock);
    }

    public function testPageEditorPickerExcludesObjectsWithInactiveMasterTypes(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringContainsString("->where('jo.aktif',1)", $controller);
        $service = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $this->assertStringContainsString('jo.aktif AS jenis_objek_aktif', $service);
        $view = file_get_contents(APPPATH . 'Views/manager/halaman/editor.php');
        $this->assertStringContainsString('Jenis Objek ini dinonaktifkan', $view);
    }

    public function testObjectListUsesMasterTypeStatusAsEffectiveStatus(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/objek/index.php');
        $this->assertStringContainsString('jo.aktif AS jenis_objek_aktif', $controller);
        $this->assertStringContainsString('Jenis Objek dinonaktifkan', $view);
    }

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
