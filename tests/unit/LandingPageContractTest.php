<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class LandingPageContractTest extends CIUnitTestCase
{
    public function testHeroSettingsAreStructuredAndAvailableToBothCmsRoles(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');
        $layout = file_get_contents(APPPATH . 'Views/manager/layout.php');

        $this->assertStringContainsString("'landing' => ['landing_hero_background','landing_hero_slides','landing_hero_autoplay']", $controller);
        $this->assertStringContainsString("! in_array(\$group, ['beranda', 'integrasi', 'landing'], true)", $controller);
        $this->assertStringContainsString('slide_judul[]', $view);
        $this->assertStringContainsString('slide_portal_url[]', $view);
        $this->assertStringContainsString('slide_manajemen_url[]', $view);
        $this->assertStringContainsString('manager/master/setting/landing', $layout);
        $this->assertStringContainsString("'logo_path'", $controller);
    }

    public function testHeroBackgroundMustReferenceActiveMediaLibraryImage(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("preg_match('~^/media/[1-9][0-9]*$~D', \$background)", $controller);
        $this->assertStringContainsString("where('jenis', 'lokal')", $controller);
        $this->assertStringContainsString("whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])", $controller);
    }

    public function testCanonicalBerandaTakesPriorityOverOlderLandingRows(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');

        $this->assertStringContainsString("->where('slug', 'beranda')->where('rezim', 'landing')", $renderer);
        $this->assertStringContainsString("->where('deleted_at', null)", $renderer);
        $this->assertStringContainsString('if ($canonical) return $canonical;', $renderer);
        $canonicalLookup = substr($renderer, strpos($renderer, '$canonical ='), strpos($renderer, 'if ($canonical)') - strpos($renderer, '$canonical ='));
        $this->assertStringNotContainsString("->where('status', 'publish')", $canonicalLookup);
        $this->assertStringNotContainsString("->where('is_mockup', 0)", $canonicalLookup);
        $this->assertStringContainsString('renderPage() independently suppresses all', $renderer);
    }

    public function testLandingRendererUsesDedicatedHeroAndExtractsSapaPanel(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $hero = file_get_contents(APPPATH . 'Views/public/landing_hero.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');

        $this->assertStringContainsString("view('public/landing_hero'", $renderer);
        $this->assertStringContainsString("=== 'sapa.overview'", $renderer);
        $this->assertStringContainsString('landing-hero-sapa', $hero);
        $this->assertStringContainsString('site-brand-mark', $layout);
        $this->assertStringContainsString('landing-slide-prev', $hero);
        $this->assertStringContainsString('prefers-reduced-motion', $hero);
        $this->assertStringContainsString('<?= $landingHero ?>', $layout);
    }


    public function testLandingDeduplicatesHeroSlidesAndSapaPanels(): void
    {
        $hero = file_get_contents(APPPATH . 'Views/public/landing_hero.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');

        $this->assertStringContainsString('$seenSlides[$fingerprint]', $hero);
        $this->assertStringContainsString('$sapaPanelSeen', $renderer);
        $this->assertStringContainsString('continue;', $renderer);
    }

    public function testLandingDoesNotRenderAnEmptyMainContainer(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');

        $this->assertStringContainsString("'hasPageContent' => \$blocks !== []", $renderer);
        $this->assertStringContainsString('!empty($hasPageContent)', $layout);
    }

    public function testLandingSeederReconcilesExistingSeedOwnedPortalAndProgramLinks(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        $this->assertStringContainsString('Reconcile only this seeder-owned instance', $seed);
        $this->assertStringContainsString('Keep the starter program links aligned', $seed);
        $this->assertStringContainsString("'is_mockup' => 1", $seed);
        $this->assertStringContainsString("'updated_at' => \$now", $seed);
    }

    public function testPublicNavigationWrapsOnDesktopInsteadOfForcingHorizontalScroll(): void
    {
        $navigation = file_get_contents(APPPATH . 'Views/public/navigation.php');
        $this->assertStringContainsString('flex-wrap:wrap', $navigation);
        $this->assertStringNotContainsString('overflow-x:auto', $navigation);
    }

    public function testLandingSeederUsesStableKeysAndNeverClaimsOperatorBlocksByOrder(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        $this->assertStringContainsString("'landing.portal_heading'", $seed);
        $this->assertStringContainsString("'_seed_key' => \$seedKey", $seed);
        $this->assertStringContainsString("where('konfigurasi_override', \$marker)", $seed);
        $this->assertStringContainsString('Never claim an operator block merely because it occupies the seed\'s old order.', $seed);
        $this->assertStringContainsString('if ($existing) return;', $seed);
        $this->assertStringNotContainsString("'urutan' => \$order, 'aktif' => 1, 'updated_at' => \$now", $seed);
    }

    public function testBerandaSettingsAliasUsesTheSameCanonicalPageAsPublicHomepage(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');

        $this->assertStringContainsString("->where('slug', 'beranda')", $controller);
        $this->assertStringNotContainsString("->where('rezim', 'landing')->where('deleted_at', null)->orderBy('id', 'ASC')", $controller);
    }

    public function testOperatorCanNavigateToWordPressAndSapaIntegrations(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/manager/layout.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');

        $this->assertStringContainsString("manager/master/setting/wp", $layout);
        $this->assertStringContainsString("manager/master/setting/sapa", $layout);
        $this->assertStringContainsString("['beranda', 'integrasi', 'wp', 'sapa', 'landing']", $controller);
        $this->assertStringNotContainsString("'wp'=>'WordPress','sapa'=>'SAPA'", $layout);
    }

    public function testLandingSeederDefinesAllDefaultSectionsBelowHero(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');
        foreach ([
            'Portal Layanan Digital Madrasah',
            'Program Madrasah',
            'Kabar Terbaru',
            'Statistik Madrasah',
            'Galeri dan Dokumentasi',
            'Kontak dan Kanal Resmi',
        ] as $section) {
            $this->assertStringContainsString($section, $seed);
        }
        $this->assertStringContainsString('seedLandingSupplementary($db, $pageIds, $now)', $seed);
    }

    public function testLandingSeedRetainsEveryLegacyPortalServiceDestination(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');
        foreach ([
            'https://matsafour.mtsn4jombang.sch.id/',
            'https://sla-sks.mtsn4jombang.sch.id/',
            'https://sapa.mtsn4jombang.sch.id/',
            'https://pengumuman.mtsn4jombang.sch.id/',
            'https://cbt.mtsn4jombang.sch.id/',
            'https://sisfour.mtsn4jombang.sch.id/',
            'https://proguru.mtsn4jombang.sch.id/',
            'https://sarpras.mtsn4jombang.sch.id/',
            'https://kantin.mtsn4jombang.sch.id/',
            'https://rdm.mtsn4jombang.sch.id/',
            'https://kmp-rdm.mtsn4jombang.sch.id/',
        ] as $url) {
            $this->assertStringContainsString($url, $seed);
        }
    }
}
