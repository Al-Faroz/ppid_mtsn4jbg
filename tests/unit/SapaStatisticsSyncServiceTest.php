<?php

use App\Services\SapaStatisticsSyncService;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class SapaStatisticsSyncServiceTest extends CIUnitTestCase
{
    public function testOnlyPublicAggregateStatisticsAreNormalizedForStorage(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'normalizePayload');
        $metrics = $method->invoke($service, [
            'success' => true,
            'jumlah' => 8,
            'rata' => 4.375,
            'sebaran' => [1, 0, 1, 2, 4],
            'terbaru' => [['nama' => 'Tidak boleh disimpan', 'isi' => 'Ulasan individual']],
        ]);

        $this->assertCount(7, $metrics);
        $this->assertSame(8, $metrics['jumlah_ulasan']['value']);
        $this->assertSame(4.38, $metrics['rata_ulasan']['value']);
        $this->assertSame(4, $metrics['ulasan_bintang_5']['value']);
        $this->assertArrayNotHasKey('terbaru', $metrics);
        $this->assertArrayNotHasKey('isi', $metrics);
    }

    public function testInvalidAggregatePayloadIsRejected(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'normalizePayload');

        $this->expectException(RuntimeException::class);
        $method->invoke($service, [
            'success' => true,
            'jumlah' => 3,
            'rata' => 4.2,
            'sebaran' => [1, 1, 1],
        ]);
    }

    public function testSyncServiceUsesOnlyPublicAggregateActionAndPersistsCacheAndLogs(): void
    {
        $source = file_get_contents(APPPATH . 'Services/SapaStatisticsSyncService.php');
        $this->assertStringContainsString("'action' => 'ulasanPublik'", $source);
        $this->assertStringContainsString("table('sapa_metrik')", $source);
        $this->assertStringContainsString("table('sapa_log_sinkron')", $source);
        $this->assertStringNotContainsString('$payload[\'terbaru\']', $source);
        $this->assertStringContainsString('strtolower((string) ($parts[\'host\'] ?? \'\')) !== \'script.google.com\'', $source);
    }
}
