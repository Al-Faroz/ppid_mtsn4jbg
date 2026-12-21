<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class PublicSocialImageContractTest extends CIUnitTestCase
{
    public function testPublicLayoutAlwaysPublishesRasterSocialImageMetadata(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $controller = file_get_contents(APPPATH . 'Controllers/PublicSocialImageController.php');
        $this->assertStringContainsString("site_url('seo/og-image.png')", $layout);
        $this->assertStringContainsString('og:image:secure_url', $layout);
        $this->assertStringContainsString('og:image:type', $layout);
        $this->assertStringContainsString('og:image:width', $layout);
        $this->assertStringContainsString('og:image:height', $layout);
        $this->assertStringContainsString('twitter:image', $layout);
        $this->assertStringContainsString('seo/og-image.png', $routes);
        $this->assertStringContainsString('imagepng($image)', $controller);
    }
}
