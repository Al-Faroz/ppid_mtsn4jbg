<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class ObjekV3RegistryContractTest extends CIUnitTestCase
{
    public function testAllEightMasterObjectTypesHaveStructuredDefinitionsAndPageEditorSupport(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $pageController = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $form = file_get_contents(APPPATH . 'Views/manager/objek/form.php');

        foreach (['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal', 'embed_html'] as $type) {
            $this->assertStringContainsString("'" . $type . "' =>", $controller);
            $this->assertStringContainsString("'" . $type . "'", $pageController);
        }

        $this->assertStringContainsString('drive_source', $controller);
        $this->assertStringContainsString('embed_source', $controller);
        $this->assertStringContainsString("'embed_html' =>", $controller);
        $this->assertStringContainsString('TrustedSourceRegistry::resolveEmbedUrl', $controller);
        $this->assertStringContainsString('driveSources', $form);
        $this->assertStringContainsString('embedSources', $form);
    }

    public function testDatatableAlbumChartAndEmbedOptionsAreConsumedByPublicRenderers(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $datatable = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');
        $album = file_get_contents(APPPATH . 'Views/public/objects/album_foto_drive.php');
        $publicStylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $chart = file_get_contents(APPPATH . 'Views/public/objects/grafik.php');
        $embed = file_get_contents(APPPATH . 'Views/public/objects/embed_internal.php');
        $seeder = file_get_contents(APPPATH . 'Database/Seeds/PpidRegistrySeeder.php');

        $this->assertStringContainsString("'tampilan' => 'select:tabel,kartu'", $controller);
        $this->assertStringContainsString("'profil_dokumen' => 'select:dengan_dokumen,tanpa_dokumen'", $controller);
        $this->assertStringContainsString('profil_dokumen', file_get_contents(APPPATH . 'Controllers/Manager/ItemKontenController.php'));
        $this->assertStringContainsString("(\$config['tampilan'] ?? '') === 'kartu'", $datatable);
        $this->assertStringContainsString("'tampilan' => 'tabel'", $seeder);
        $this->assertStringContainsString('album-columns-<?= $columns ?>', $album);
        $this->assertStringContainsString('.album-photo-grid.album-columns-6', $publicStylesheet);
        $this->assertStringContainsString('$chartHeight', $chart);
        $this->assertStringContainsString("!empty(\$object['config']['tampilkan_tautan'])", $embed);
        $this->assertStringNotContainsString('style=', $album);
        $this->assertStringNotContainsString('style=', $chart);
        $this->assertStringNotContainsString('style=', $embed);
        $this->assertStringNotContainsString('cache_menit', $controller);

        $embedHtml = file_get_contents(APPPATH . 'Views/public/objects/embed_html.php');
        $this->assertStringContainsString('sandbox="allow-scripts"', $embedHtml);
        $this->assertStringContainsString('referrerpolicy="no-referrer"', $embedHtml);
    }

    public function testPageEditorMediaPickerAvoidsInlineStyleMutationsUnderCsp(): void
    {
        $editor = file_get_contents(APPPATH . 'Views/manager/halaman/editor.php');
        $this->assertStringNotContainsString('style=', $editor);
        $this->assertStringNotContainsString('.style.', $editor);
        $this->assertStringContainsString('editor-media-preview-image', $editor);
        $this->assertStringContainsString('inline-image-dialog', $editor);
    }

    public function testPublicObjectViewsDoNotUseInlineStyleAttributesUnderCsp(): void
    {
        foreach (['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal', 'embed_html'] as $code) {
            $view = file_get_contents(APPPATH . 'Views/public/objects/' . $code . '.php');
            $this->assertStringNotContainsString('style=', $view, $code . ' must use CSP-safe classes or SVG attributes.');
        }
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
