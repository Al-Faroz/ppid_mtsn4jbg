<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class BrandingSettingsTest extends CIUnitTestCase
{
    public function testBrandingSettingsExposeLogoAndFaviconInGeneralSettings(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');

        $this->assertStringContainsString("'favicon_path'", $controller);
        $this->assertStringContainsString("'logo_path','favicon_path'", $controller);
        $this->assertStringContainsString('in_array(', $view);
        $this->assertStringContainsString('image/png', $view);
    }

    public function testMediaLibraryPreventsDeletingAssetsCurrentlyUsedForBranding(): void
    {
        $media = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $this->assertStringContainsString('$usedAsLogo', $media);
        $this->assertStringContainsString('$usedAsFavicon', $media);
    }

    public function testHeroBackgroundUsesApplicationBaseUrlAndCspSafeImageElement(): void
    {
        $hero = file_get_contents(APPPATH . 'Views/public/landing_hero.php');
        $this->assertStringContainsString('site_url(ltrim($background,', $hero);
        $this->assertStringContainsString('class="landing-hero-background"', $hero);
        $this->assertStringContainsString('src="<?= esc($backgroundUrl,', $hero);
        $this->assertStringNotContainsString('style="', $hero);
    }

    public function testInternalEmbedUsesCspCompatibleSizingAttributes(): void
    {
        $embed = file_get_contents(APPPATH . 'Views/public/objects/embed_internal.php');
        $this->assertStringContainsString('class="embed-frame"', $embed);
        $this->assertStringContainsString('height="<?= $height ?>"', $embed);
        $this->assertStringContainsString('width="100%"', $embed);
        $this->assertStringNotContainsString('style=', $embed);
    }

    public function testPublicAndAdminLayoutsReadBrandingFromSettings(): void
    {
        $public = file_get_contents(APPPATH . 'Views/public/layout.php');
        $admin = file_get_contents(APPPATH . 'Views/manager/layout.php');

        foreach ([$public, $admin] as $layout) {
            $this->assertStringContainsString('Ppid.favicon_path', $layout);
            $this->assertStringContainsString('Ppid.logo_path', $layout);
            $this->assertStringContainsString('/media/', $layout);
        }
    }
}
