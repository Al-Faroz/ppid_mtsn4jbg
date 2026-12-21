<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class EmbedHtmlSingleFileContractTest extends CIUnitTestCase
{
    public function testEmbedHtmlUsesOneStandaloneHtmlFileAcrossUploadAndRendering(): void
    {
        $library = file_get_contents(APPPATH . 'Libraries/EmbedHtmlFile.php');
        $manager = file_get_contents(APPPATH . 'Controllers/Manager/EmbedHtmlController.php');
        $asset = file_get_contents(APPPATH . 'Controllers/EmbedHtmlAssetController.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $form = file_get_contents(APPPATH . 'Views/manager/objek/form.php');
        $view = file_get_contents(APPPATH . 'Views/public/objects/embed_html.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $master = file_get_contents(ROOTPATH . 'docs/MASTER-CMS.md');

        $this->assertStringContainsString('MAX_BYTES = 5 * 1024 * 1024', $library);
        $this->assertStringContainsString("strtolower(\$file->getExtension()) !== 'html'", $manager);
        $this->assertStringContainsString("getFile('file_html')", $manager);
        $this->assertStringContainsString("\$data['file_html'] = \$html", $manager);
        $this->assertStringContainsString("['file_html'] ?? null", $renderer);
        $this->assertStringContainsString("site_url('embed-html/' . (int) \$object['id'])", $renderer);
        $this->assertStringContainsString('name="file_html"', $form);
        $this->assertStringContainsString('accept=".html,text/html"', $form);
        $this->assertStringNotContainsString('paket_html', $form);
        $this->assertStringNotContainsString('.zip', $form);
        $this->assertStringContainsString('sandbox="allow-scripts"', $view);
        $this->assertStringNotContainsString('allow-forms', $view);
        $this->assertStringContainsString("form-action 'none'", $asset);
        $this->assertStringContainsString("connect-src 'none'", $asset);
        $this->assertStringContainsString("sandbox allow-scripts", $asset);
        $this->assertStringContainsString('\$routes->get(\'embed-html/(:num)\'', $routes);
        $this->assertStringNotContainsString("embed-html/(:num)/(:any)", $routes);
        $this->assertStringContainsString('tepat satu file', $master);
        $this->assertStringNotContainsString('format yang diterima adalah ZIP', $master);
    }
}
