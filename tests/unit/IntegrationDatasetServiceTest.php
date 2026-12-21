<?php

use App\Services\IntegrationDatasetService;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Database;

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
        $stylesheet = file_get_contents(ROOTPATH . 'assets/css/landing-page.css');

        $this->assertStringContainsString("'dataset_kode' => 'sapa.overview'", $seed);
        $this->assertStringContainsString('$objectId, 2, $now', $seed);
        $this->assertStringContainsString("'tampilan' => 'kartu'", $seed);
        $this->assertStringContainsString('news-card-grid', $renderer);
        $this->assertStringContainsString('loading="lazy"', $renderer);
        $this->assertStringContainsString('.page-content>.landing-section{grid-column:1/-1', preg_replace('/\\s+/', '', $stylesheet));
        $this->assertStringContainsString('.layout-landing .sapa-dashboard', $stylesheet);
    }


    public function testPublicIntegrationViewsExposeSnapshotFreshnessAndCorrectSapaLimit(): void
    {
        $sapaView = file_get_contents(APPPATH . 'Views/public/objects/statistik.php');
        $wordpressView = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');

        $this->assertStringNotContainsString('jumlah_layanan_total', $sapaView);
        $this->assertStringNotContainsString('Menampilkan ', $sapaView);
        $this->assertStringNotContainsString('sapa-more-note', $sapaView);
        $this->assertStringNotContainsString('$syncMeta', $sapaView);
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


    public function testSapaOverviewActuallyRanksAndLimitsServicesToFive(): void
    {
        $db = Database::connect('tests');
        $db->transBegin();

        try {
            $db->table('sapa_metrik')->whereIn('kode', ['jumlah_ulasan', 'rata_ulasan'])->delete();
            $now = date('Y-m-d H:i:s');
            foreach ([
                ['kode' => 'jumlah_ulasan', 'label' => 'Jumlah ulasan', 'nilai' => 70],
                ['kode' => 'rata_ulasan', 'label' => 'Rata-rata ulasan', 'nilai' => 4.2],
            ] as $metric) {
                $db->table('sapa_metrik')->insert($metric + [
                    'satuan' => null,
                    'kunci_sumber' => $metric['kode'],
                    'aktif' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // Deliberately insert in ascending order: the service must rank by
            // rating, then review count, rather than relying on database order.
            for ($index = 1; $index <= 7; $index++) {
                $label = 'Layanan Uji ' . $index;
                foreach ([
                    ['suffix' => 'rata', 'value' => 2 + ($index * 0.4)],
                    ['suffix' => 'jumlah', 'value' => $index * 10],
                ] as $metric) {
                    $db->table('sapa_metrik')->insert([
                        'kode' => 'it_' . $index . '_' . $metric['suffix'],
                        'label' => $label,
                        'nilai' => $metric['value'],
                        'satuan' => null,
                        'kunci_sumber' => 'perLayanan.' . $index . '.' . $metric['suffix'],
                        'aktif' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            $overview = (new IntegrationDatasetService($db))->sapaOverview();

            $this->assertTrue($overview['available']);
            $this->assertSame(7, $overview['jumlah_layanan_total']);
            $this->assertSame(5, $overview['jumlah_layanan']);
            $this->assertCount(5, $overview['per_layanan']);
            $this->assertSame(
                ['Layanan Uji 7', 'Layanan Uji 6', 'Layanan Uji 5', 'Layanan Uji 4', 'Layanan Uji 3'],
                array_column($overview['per_layanan'], 'layanan')
            );
        } finally {
            $db->transRollback();
        }
    }


}
