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
}
