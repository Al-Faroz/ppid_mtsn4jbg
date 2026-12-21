<?php

use CodeIgniter\\Test\\CIUnitTestCase;

/** @internal */
final class PublicSeoInfrastructureTest extends CIUnitTestCase
{
    public function testSitemapIsRoutedAndAdvertisedToCrawlers(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $robots = file_get_contents(ROOTPATH . 'robots.txt');
        $controller = file_get_contents(APPPATH . 'Controllers/SitemapController.php');

        $this->assertStringContainsString("$"."routes->get('sitemap.xml', 'SitemapController::index')", $routes);
        $this->assertStringContainsString('Sitemap: https://mtsn4jombang.sch.id/sitemap.xml', $robots);
        $this->assertStringContainsString("->where('status', 'publish')", $controller);
        $this->assertStringContainsString("->where('is_mockup', 0)", $controller);
        $this->assertStringContainsString('application/xml; charset=UTF-8', $controller);
    }

    public function testHomepageUsesGlobalSeoDefaultsAndDynamicImageMime(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');

        $this->assertStringContainsString('$isHomePage', $layout);
        $this->assertStringContainsString('$defaultTitle ?: ($pageMetaTitle', $layout);
        $this->assertStringContainsString('$defaultDescription ?: $pageMetaDescription', $layout);
        $this->assertStringContainsString("->where('id', (int) $"."mediaMatch[1])", $layout);
        $this->assertStringNotContainsString('og:image:width', $layout);
        $this->assertStringNotContainsString('og:image:height', $layout);
    }
}
