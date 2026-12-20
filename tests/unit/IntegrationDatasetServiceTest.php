<?php

use App\Services\IntegrationDatasetService;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class IntegrationDatasetServiceTest extends CIUnitTestCase
{
    public function testOnlyRegisteredAggregateSapaMetricsCanBeBound(): void
    {
        $codes = IntegrationDatasetService::sapaMetricCodes();
        $this->assertCount(7, $codes);
        $this->assertContains('sapa.jumlah_ulasan', $codes);
        $this->assertContains('sapa.rata_ulasan', $codes);
        $this->assertContains('sapa.ulasan_bintang_5', $codes);
        $this->assertNotContains('sapa.ulasan_individual', $codes);
    }

    public function testSapaOverviewShowsOnlyFiveTopRankedServices(): void
    {
        $source = file_get_contents(APPPATH . 'Services/IntegrationDatasetService.php');

        $this->assertStringContainsString('usort($services', $source);
        $this->assertStringContainsString('$services = array_slice($services, 0, 5);', $source);
        $this->assertStringContainsString('$totalServiceCount = count($services);', $source);
        $this->assertStringContainsString("'jumlah_layanan_total' => \$totalServiceCount", $source);
        $this->assertStringContainsString('$serviceCount = count($services);', $source);
        $this->assertStringNotContainsString('array_slice($services, 0, 6)', $source);
        $this->assertStringContainsString("'ulasan_terbaru' => \$this->sapaRecentReviews(5)", $source);
        $this->assertStringContainsString('public function sapaRecentReviews(int $limit = 5)', $source);
        $this->assertStringContainsString('limit(max(1, min(20, $limit)))', $source);
    }

    public function testDatasetFacadeReadsSnapshotsAndNeverCallsRemoteApis(): void
    {
        $source = file_get_contents(APPPATH . 'Services/IntegrationDatasetService.php');
        $this->assertStringContainsString("table('wp_cache_post')", $source);
        $this->assertStringContainsString("syncMetadata('wp_log_sinkron','wp_ttl')", $source);
        $this->assertStringContainsString("table('sapa_metrik')", $source);
        $this->assertStringContainsString("syncMetadata('sapa_log_sinkron','sapa_ttl')", $source);
        $this->assertStringContainsString('matsafour.mtsn4jombang.sch.id', $source);
        $this->assertStringNotContainsString('curlrequest', $source);
    }

    public function testRendererBindsLocalSnapshotsToPresentationObjects(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $this->assertStringContainsString('wordpressNews(100)', $renderer);
        $this->assertStringContainsString('sapaMetric(', $renderer);
        $this->assertStringContainsString('new IntegrationDatasetService($this->db)', $renderer);
    }
    public function testWordPressDatasetExposesOnlyTrustedFeaturedImageUrls(): void
    {
        $source = file_get_contents(APPPATH . 'Services/IntegrationDatasetService.php');
        $this->assertStringContainsString('gambar_url_asli', $source);
        $this->assertStringContainsString("'gambar'=>\$this->safeLocalImagePath", $source);
        $this->assertStringContainsString("?? \$this->safeMatsafourUrl", $source);
        $this->assertStringContainsString("'gambar'=>'url|null'", $source);
        $this->assertStringContainsString('gambar_path_lokal', $source);
        $this->assertStringContainsString('safeLocalImagePath', $source);
    }

    public function testLandingPresentationUsesSapaAsSecondBlockAndWordPressCards(): void
    {
        $seed = file_get_contents(APPPATH . 'Database/Seeds/PpidPagesSeeder.php');
        $renderer = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/public-site.css');

        $this->assertStringContainsString("'dataset_kode' => 'sapa.overview'", $seed);
        $this->assertStringContainsString('$objectId, 2, $now', $seed);
        $this->assertStringContainsString("'tampilan' => 'kartu'", $seed);
        $this->assertStringContainsString('news-card-grid', $renderer);
        $this->assertStringContainsString('loading="lazy"', $renderer);
        $this->assertStringContainsString('.layout-landing .page-content{display:grid', str_replace(' ', '', $stylesheet));
        $this->assertStringContainsString('.layout-landing .sapa-dashboard', $stylesheet);
    }


    public function testPublicIntegrationViewsExposeSnapshotFreshnessAndCorrectSapaLimit(): void
    {
        $sapaView = file_get_contents(APPPATH . 'Views/public/objects/statistik.php');
        $wordpressView = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');

        $this->assertStringContainsString('jumlah_layanan_total', $sapaView);
        $this->assertStringContainsString('Menampilkan ', $sapaView);
        $this->assertStringNotContainsString('Menampilkan 6 dari', $sapaView);
        $this->assertStringContainsString('Sinkronisasi terakhir gagal; snapshot sebelumnya tetap digunakan.', $sapaView);
        $this->assertStringContainsString('Data mungkin kedaluwarsa.', $sapaView);
        $this->assertStringContainsString('WordPress Matsafour', $wordpressView);
        $this->assertStringContainsString('Sinkronisasi terakhir gagal; snapshot sebelumnya tetap digunakan.', $wordpressView);
        $this->assertStringContainsString('Data mungkin kedaluwarsa.', $wordpressView);
    }

    public function testLocalWordPressImageOverrideRequiresMediaLibraryReference(): void
    {
        $service = new IntegrationDatasetService();
        $method = new ReflectionMethod($service, 'safeLocalImagePath');

        $this->assertNull($method->invoke($service, 'uploads/berita/lokal.jpg'));
        $this->assertNull($method->invoke($service, '../config/database.php'));
        $this->assertNull($method->invoke($service, '/media/0'));
        $this->assertNull($method->invoke($service, '/media/not-a-number'));
        $this->assertNull($method->invoke($service, 'https://attacker.example/image.jpg'));
        $this->assertNull($method->invoke($service, '/media/1.jpg'));
        $source = file_get_contents(APPPATH . 'Services/IntegrationDatasetService.php');
        $this->assertStringContainsString("where('jenis', 'lokal')", $source);
        $this->assertStringContainsString("where('deleted_at', null)", $source);
        $this->assertStringContainsString("site_url('media/' . \$id)", $source);
    }


}
