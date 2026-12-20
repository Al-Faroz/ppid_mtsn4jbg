<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class ObjekV3RegistryContractTest extends CIUnitTestCase
{
    public function testAllSevenMasterObjectTypesHaveStructuredDefinitionsAndPageEditorSupport(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $pageController = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $form = file_get_contents(APPPATH . 'Views/manager/objek/form.php');

        foreach (['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal'] as $type) {
            $this->assertStringContainsString("'" . $type . "' =>", $controller);
            $this->assertStringContainsString("'" . $type . "'", $pageController);
        }

        $this->assertStringContainsString('drive_source', $controller);
        $this->assertStringContainsString('embed_source', $controller);
        $this->assertStringContainsString('TrustedSourceRegistry::resolveEmbedUrl', $controller);
        $this->assertStringContainsString('driveSources', $form);
        $this->assertStringContainsString('embedSources', $form);
    }

    public function testDriveAndEmbedTrustedSourceSettingsAreSharedAcrossBothRoles(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $system = file_get_contents(APPPATH . 'Views/manager/system.php');

        $this->assertStringContainsString("'integrasi' => ['drive_album_sources','embed_internal_sources']", $controller);
        $this->assertStringContainsString("! in_array(\$group, ['beranda', 'integrasi', 'wp', 'sapa', 'landing'], true)", $controller);
        $this->assertStringContainsString("! in_array(\$group, ['beranda', 'integrasi', 'landing'], true)", $controller);
        $this->assertStringContainsString("setting/'.\$key", $system);
        $this->assertStringContainsString("'integrasi' => ['Sumber Tepercaya'", $system);
    }
}
