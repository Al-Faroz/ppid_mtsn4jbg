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
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');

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

    public function testLandingHeroHasNoSimulatedDefaultsAndSupportsAnHonestEmptyState(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidSettingsSeeder.php');
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $hero = file_get_contents(APPPATH . 'Views/public/landing_hero.php');
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');

        $this->assertStringContainsString("'landing_hero_slides' => json_encode([],", $seed);
        $this->assertStringNotContainsString('Konten simulasi', $seed);
        $this->assertStringNotContainsString('Selamat Datang di PPID MTsN 4 Jombang', $controller);
        $this->assertStringNotContainsString('Selamat Datang di PPID MTsN 4 Jombang', $renderer);
        $this->assertStringContainsString('LandingHeroSlides::decode', $controller);
        $this->assertStringContainsString('LandingHeroSlides::decode', $renderer);
        $this->assertStringContainsString('Konten Hero belum tersedia.', $hero);
        $this->assertStringNotContainsString("if (\$slides === []) \$slides =", $hero);
        $this->assertStringContainsString('Belum ada konten Hero.', $view);
        $this->assertStringNotContainsString("\$slide['portal_label'] ?? 'Portal Utama'", $hero);
        $this->assertStringNotContainsString("\$slide['manajemen_label'] ?? 'Manajemen'", $hero);
        $this->assertStringContainsString('landing-hero-empty', $hero);
        $this->assertStringContainsString('Konten boleh dikosongkan', $controller);
    }

    public function testLandingSeederCreatesBlankDraftPagesWithoutSimulatedContent(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        $this->assertStringContainsString("'status' => 'draft'", $seed);
        $this->assertStringContainsString("'is_mockup' => 1", $seed);
        $this->assertStringContainsString('Starter pages are intentionally blank.', $seed);
        $this->assertStringNotContainsString('seedLandingSupplementary', $seed);
        $this->assertStringNotContainsString('seedLandingCtas', $seed);
    }

    public function testLandingSeederNeverDowngradesOrRewritesExistingPublishedPages(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');
        $start = strpos($seed, 'if ($existing) {');
        $end = strpos($seed, '} else {', $start);
        $existingBranch = substr($seed, $start, $end - $start);

        $this->assertStringContainsString("\$pageId = (int) \$existing['id'];", $existingBranch);
        $this->assertStringNotContainsString("'status' => 'draft'", $existingBranch);
        $this->assertStringNotContainsString("'is_mockup'", $existingBranch);
        $this->assertStringNotContainsString("->update(", $existingBranch);
    }

    public function testPublicPagesLoadSharedResponsiveStylesAndProvideSkipNavigation(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $landingStyles = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $empty = file_get_contents(APPPATH . 'Views/public/landing_empty.php');
        $navigation = file_get_contents(APPPATH . 'Views/public/navigation.php');
        $this->assertStringNotContainsString('<style>', $layout);
        $this->assertStringNotContainsString('<style>', $navigation);
        $this->assertStringContainsString('assets/css/public-site.css', $layout);
        $this->assertStringContainsString('class="skip-link" href="#site-content"', $layout);
        $this->assertStringContainsString('id="site-content"', $layout);
        $this->assertStringContainsString('--content:1180px', $stylesheet);
        $this->assertStringContainsString('@media(max-width:760px)', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringContainsString('@media(max-width:520px)', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringContainsString('body.layout-landing .landing-hero', $landingStyles);
        $normalizedStylesheet = preg_replace('/\\s+/', '', $stylesheet);
        $this->assertStringContainsString('.site-header{', $normalizedStylesheet);
        $this->assertStringContainsString('.site-footer{', $normalizedStylesheet);
        $this->assertStringContainsString('landing-unavailable-card', $empty);
    }

    public function testPublicNavigationWrapsOnDesktopInsteadOfForcingHorizontalScroll(): void
    {
        $navigation = file_get_contents(APPPATH . 'Views/public/navigation.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $this->assertStringNotContainsString('<style>', $navigation);
        $this->assertStringContainsString('flex-wrap:wrap', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringContainsString('.site-nav-list{display:flex;flex-wrap:wrap;', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringNotContainsString('overflow-x:auto', preg_replace('/\\s+/', '', substr($stylesheet, strpos($stylesheet, '.site-nav-list {'), strpos($stylesheet, '.site-nav-list>li {') - strpos($stylesheet, '.site-nav-list {'))));
        $this->assertStringContainsString('aria-controls=', $navigation);
    }

    public function testLandingSeederOnlyAttachesLiveIntegrationObjectsAndPreservesExistingPlacements(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        $this->assertStringContainsString('seedLandingNews($db, $pageIds, $now)', $seed);
        $this->assertStringContainsString('seedLandingSapa($db, $pageIds, $now)', $seed);
        $this->assertStringContainsString('if ($existing) return;', $seed);
        $this->assertStringContainsString("'is_mockup' => 0", $seed);
        $this->assertStringNotContainsString("'landing.portal_heading'", $seed);
        $this->assertStringNotContainsString("'_seed_key' =>", $seed);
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

    public function testLandingSeederDoesNotInventEditorialSectionsOrContent(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        foreach (['Portal Layanan Digital Madrasah', 'Galeri dan Dokumentasi', 'Kontak dan Kanal Resmi'] as $section) {
            $this->assertStringNotContainsString($section, $seed);
        }
        $this->assertStringContainsString('seedLandingNews($db, $pageIds, $now)', $seed);
        $this->assertStringContainsString('seedLandingSapa($db, $pageIds, $now)', $seed);
    }


    public function testLandingSeparatesProgramPageFromSingleHomepageCtaAndNeverShowsGallery(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $this->assertStringContainsString('if ($code === \'album_foto_drive\') return false;', $renderer);
        $this->assertStringContainsString("where('slug', 'program-madrasah')", $renderer);
        $this->assertStringContainsString("where('status', 'publish')->where('is_mockup', 0)", $renderer);
        $this->assertStringContainsString("'label' => 'Lihat Program Madrasah'", $renderer);
        $this->assertStringContainsString('str_contains((string) ($object[\'data\'][\'url\'] ?? \'\'), \'/program-madrasah\')', $renderer);
    }

    public function testLandingFooterUsesSavedContactSettingsInsteadOfDuplicatedContactCopy(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $this->assertStringContainsString("Ppid.alamat", $layout);
        $this->assertStringContainsString("Ppid.email", $layout);
        $this->assertStringContainsString("Ppid.telepon", $layout);
        $this->assertStringContainsString('$publicAddress', $layout);
    }

    public function testLandingSeederDoesNotHardcodeUnverifiedPortalDestinations(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');

        $this->assertStringNotContainsString('https://matsafour.mtsn4jombang.sch.id/', $seed);
        $this->assertStringNotContainsString('https://sla-sks.mtsn4jombang.sch.id/', $seed);
        $this->assertStringNotContainsString('https://pengumuman.mtsn4jombang.sch.id/', $seed);
    }

    public function testLandingContactUsesGeneralSettingsAndDoesNotInventContactDetails(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $view = file_get_contents(APPPATH . 'Views/public/landing_contact.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');

        $this->assertStringContainsString("service('settings')->get('Ppid.alamat')", $renderer);
        $this->assertStringContainsString("service('settings')->get('Ppid.email')", $renderer);
        $this->assertStringContainsString("service('settings')->get('Ppid.telepon')", $renderer);
        $this->assertStringContainsString('filter_var($email, FILTER_VALIDATE_EMAIL)', $view);
        $this->assertStringContainsString('landing-contact-details', $view);
        $this->assertStringContainsString('.landing-contact{', preg_replace('/\\s+/', '', $stylesheet));
    }

    public function testLandingSectionWrappersOwnTheirGridAndPreventCardOverlap(): void
    {
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $normalized = preg_replace('/\\s+/', '', $stylesheet);
        $this->assertStringContainsString('body.layout-landing.landing-section{display:grid;', $normalized);
        $this->assertStringContainsString('.landing-section.is-section-services>.page-block-wrap.is-cta{grid-column:span4}', $normalized);
        $this->assertStringContainsString('.landing-section.is-section-statistics>.page-block-wrap.is-statistic{grid-column:span3', $normalized);
        $this->assertStringContainsString('grid-template-columns:repeat(12,minmax(0,1fr))', $normalized);
    }

    public function testLandingMobileNavigationUsesOneHamburgerStateWithoutHorizontalMenuOverflow(): void
    {
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $navigation = file_get_contents(APPPATH . 'Views/public/navigation.php');
        $normalized = preg_replace('/\\s+/', '', $stylesheet);
        $this->assertStringContainsString('aria-controls="public-primary-menu"', $navigation);
        $this->assertStringContainsString('.site-nav.is-open.site-nav-list{display:flex}', $normalized);
        $this->assertStringContainsString('.site-nav-submenu{position:static;', $normalized);
        $this->assertStringContainsString("event.key !== 'Escape'", $navigation);
    }

    public function testLandingSapaKpiTypographyAndCardsHaveConstrainedResponsiveLayout(): void
    {
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $normalized = preg_replace('/\\s+/', '', $stylesheet);
        $this->assertStringContainsString('.sapa-kpis{display:grid;grid-template-columns:repeat(2,minmax(0,1fr))', $normalized);
        $this->assertStringContainsString('.sapa-kpi>strong{display:block;', $normalized);
        $this->assertStringContainsString('font-variant-numeric:tabular-nums', $stylesheet);
        $this->assertStringContainsString('overflow-wrap:anywhere', $stylesheet);
    }

    public function testLandingSectionsDoNotRenderRedundantTintedOuterPanelsOrExcessPadding(): void
    {
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $normalized = preg_replace('/\\s+/', '', $stylesheet);
        $this->assertStringContainsString('body.layout-landing.landing-section{display:grid;', $normalized);
        $this->assertStringContainsString('padding:0;border:0;border-radius:0;background:transparent;box-shadow:none', $normalized);
        $this->assertStringContainsString('body.layout-landing.landing-section.is-section-statistics', $normalized);
    }

    public function testStatisticValueAndUnitAreSeparateInlineElements(): void
    {
        $view = file_get_contents(APPPATH . 'Views/public/objects/statistik.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $this->assertStringContainsString('class="stat-number"', $view);
        $this->assertStringContainsString('class="stat-unit"', $view);
        $this->assertStringContainsString('white-space:nowrap', $stylesheet);
    }

    public function testLandingVisualSystemUsesMasterSectionOrderGlassSapaAndAccessibleMotion(): void
    {
        $page = file_get_contents(APPPATH . 'Views/public/page.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $landingStyles = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $statistic = file_get_contents(APPPATH . 'Views/public/objects/statistik.php');

        $this->assertStringContainsString("'kabar terbaru' => 'news'", $page);
        $this->assertStringContainsString("'program unggulan' => 'program'", $page);
        $this->assertStringContainsString("'news' => 20, 'program' => 30", $page);
        $this->assertStringContainsString('backdrop-filter:blur(26px)', $stylesheet);
        $this->assertStringContainsString('rgba(5,47,39,.54)', $stylesheet);
        $this->assertStringContainsString('backdrop-filter:blur(26px)', $stylesheet);
        $this->assertStringContainsString('rgba(255,255,255,.18)', $stylesheet);
        $this->assertStringContainsString('soft', $stylesheet);
        $this->assertStringContainsString('motion-pending', $stylesheet);
        $this->assertStringContainsString('prefers-reduced-motion', $stylesheet);
        $this->assertStringContainsString('data-count-up="true"', $statistic);
        $this->assertStringContainsString('Intl.NumberFormat', $layout);
        $this->assertStringContainsString('is-section-program>.page-block-wrap.is-cta', $landingStyles);
    }


    public function testLandingDesktopGlassContrastProgramDensityAndNewsPlaceholder(): void
    {
        $publicStyles = file_get_contents(ROOTPATH . 'assets/css/public-site.css');
        $landingStyles = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');
        $newsView = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');

        $this->assertStringContainsString('.layout-landing .landing-hero .sapa-dashboard', $publicStyles);
        $this->assertStringContainsString('rgba(5,47,39,.78)', $publicStyles);
        $this->assertStringContainsString('rgba(255,255,255,.16)', $publicStyles);
        $this->assertStringContainsString('width:min(100%,520px)', $landingStyles);
        $this->assertStringContainsString('min-height:0', $landingStyles);
        $this->assertStringContainsString('news-card-image-placeholder', $newsView);
        $this->assertStringContainsString('Dokumentasi belum tersedia', $newsView);

        $this->assertStringContainsString('grid-template-columns:minmax(0,.88fr) minmax(440px,1.12fr)', $publicStyles);
        $this->assertStringContainsString('grid-template-areas:"heading heading" "kpis details"', $publicStyles);
        $this->assertStringContainsString('font-size:clamp(2.05rem,3.45vw,3.15rem)', $publicStyles);
        $this->assertStringContainsString('grid-column:span 3', $landingStyles);
        $this->assertStringContainsString('width:min(100%,220px)', $landingStyles);
    }

    public function testPublicHeaderUsesFixedBrandingAndHardcodedSpmbDestination(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $stylesheet = preg_replace('/\\s+/', '', file_get_contents(ROOTPATH . 'assets/css/public-site.css'));

        $this->assertStringContainsString('<strong>MTsN 4 JOMBANG</strong><small>Portal Informasi Terpadu</small>', $layout);
        $this->assertStringContainsString('class="site-header-cta"', $layout);
        $this->assertStringContainsString('href="https://spmb.mtsn4jombang.org/"', $layout);
        $this->assertStringContainsString('target="_blank" rel="noopener noreferrer"', $layout);
        $this->assertStringContainsString('>SPMB</a>', $layout);
        $this->assertStringContainsString('.site-header-cta{', $stylesheet);
        $this->assertStringContainsString('background:#dc2626', $stylesheet);
        $this->assertStringContainsString('color:#fff', $stylesheet);
        $this->assertStringContainsString('@media(max-width:520px)', $stylesheet);
    }


    public function testEmbedHtmlManagerPreviewIsAuthenticatedAndSeparateFromPublicEndpoint(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $controller = file_get_contents(APPPATH . 'Controllers/EmbedHtmlAssetController.php');
        $form = file_get_contents(APPPATH . 'Views/manager/objek/form.php');

        $this->assertStringContainsString("'manager/objek', ['filter' => ['session', 'ppidSession', 'group:superadmin,operator']]", $routes);
        $this->assertStringContainsString("(:num)/embed-html/preview', 'EmbedHtmlAssetController::preview/$1'", $routes);
        $this->assertStringContainsString("->where('o.id', \$id)->where('o.aktif', 1)", $controller);
        $this->assertStringContainsString("public function preview(int \$id)", $controller);
        $this->assertStringContainsString("->where('o.id', \$id)->where('o.deleted_at', null)", $controller);
        $this->assertStringContainsString("manager/objek/' . (int) \$row['id'] . '/embed-html/preview'", $form);
    }

    public function testCreateFromPageEditorPersistsLibraryInstanceAndPageBlockAtomically(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $form = file_get_contents(APPPATH . 'Views/manager/objek/form.php');

        $storeStart = strpos($controller, 'public function store()');
        $storeEnd = strpos($controller, 'public function edit(', $storeStart);
        $store = substr($controller, $storeStart, $storeEnd - $storeStart);

        $this->assertStringContainsString("$"."this->request->getPost('halaman_id')", $store);
        $this->assertStringContainsString('name="halaman_id"', $form);
        $this->assertStringContainsString("$"."db->transBegin()", $store);
        $this->assertStringContainsString("$"."db->transCommit()", $store);
        $this->assertStringContainsString("$"."db->transRollback()", $store);
        $this->assertStringContainsString("'objek_id' => $"."objectId", $store);
        $this->assertStringContainsString("AuditLogger($"."db))->record('buat', 'halaman_blok'", $store);
        $this->assertStringContainsString("manager/halaman/' . $"."returnPageId . '/editor'", $store);
        $this->assertStringContainsString("Instance berhasil dibuat dan langsung ditambahkan ke halaman.", $store);
    }

    public function testEmbedHtmlAssetResponseDisablesCachingAndKeepsSandboxPolicy(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/EmbedHtmlAssetController.php');

        $this->assertStringContainsString("Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0", $controller);
        $this->assertStringContainsString("connect-src 'none'", $controller);
        $this->assertStringContainsString("form-action 'none'", $controller);
        $this->assertStringContainsString("sandbox allow-scripts", $controller);
        $this->assertStringContainsString("frame-ancestors ", $controller);
    }


}
