<?php
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class PublicWordPressNewsBridgeContractTest extends CIUnitTestCase
{
    public function testEmbedHtmlWordPressBridgeUsesOnlyTheLocalPublicCacheEndpoint(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/PublicWordPressNewsController.php');
        $bridge = file_get_contents(FCPATH . 'assets/js/embed-html-bridge.js');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $embedView = file_get_contents(APPPATH . 'Views/public/objects/embed_html.php');
        $asset = file_get_contents(APPPATH . 'Controllers/EmbedHtmlAssetController.php');

        $this->assertStringContainsString("wordpressNews(100)", $controller);
        $this->assertStringContainsString("min(24,", $controller);
        $this->assertStringContainsString("mb_substr", $controller);
        $this->assertStringContainsString("api/public/wordpress-news", $routes);
        $this->assertStringContainsString("embed-html-bridge.js", $layout);
        $this->assertStringContainsString('class="embed-html-frame"', $embedView);
        $this->assertStringContainsString("ppid:wordpress-news:request", $bridge);
        $this->assertStringContainsString("event.source", $bridge);
        $this->assertStringContainsString("credentials: 'same-origin'", $bridge);
        $this->assertStringContainsString("connect-src 'none'", $asset);
        $this->assertStringContainsString('sandbox="allow-scripts"', $embedView);
        $this->assertStringNotContainsString("allow-same-origin", $embedView);
    }
}
