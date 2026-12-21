<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class PublicSeoConfigurationTest extends CIUnitTestCase
{
    public function testPublicLayoutAppliesGlobalSeoDefaultsAndSocialMetadata(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');

        $this->assertIsString($layout);
        foreach ([
            'Ppid.seo_judul_default',
            'Ppid.seo_deskripsi_default',
            'Ppid.seo_robots_default',
            'Ppid.seo_og_default',
            'og:title',
            'og:description',
            'og:url',
            'twitter:card',
            'noindex,nofollow',
        ] as $contract) {
            $this->assertStringContainsString($contract, $layout);
        }
    }

    public function testSeoOgSettingUsesMediaLibraryPickerInsteadOfManualMediaId(): void
    {
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');
        $this->assertStringContainsString('seo-og-default-picker', $view);
        $this->assertStringContainsString('seo-og-preview', $view);
        $this->assertStringContainsString('name="seo_og_default"', $view);
        $this->assertStringContainsString('manager/media', $view);
    }

    public function testPreviewAndMockupPagesAreAlwaysNoIndex(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');

        $this->assertStringContainsString('$isNoIndex = ! empty($preview)', $layout);
        $this->assertStringContainsString('$seoRobots = $isNoIndex ? \'noindex,nofollow\'', $layout);
    }
}
