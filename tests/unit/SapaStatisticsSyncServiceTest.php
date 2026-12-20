<?php

use App\Services\SapaStatisticsSyncService;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class SapaStatisticsSyncServiceTest extends CIUnitTestCase
{
    public function testPublicAggregateAndLatestReviewPayloadIsNormalizedSafely(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'normalizePayload');
        $normalized = $method->invoke($service, [
            'success' => true,
            'jumlah' => 8,
            'rata' => 4.375,
            'sebaran' => [1, 0, 1, 2, 4],
            'perLayanan' => ['layanan-alumni' => ['jumlah' => 8, 'rata' => 4.4]],
            'terbaru' => [[
                'nama' => 'Nama Publik',
                'layanan' => 'Layanan Alumni',
                'bintang' => 5,
                'komentar' => '<b>Pelayanan baik</b>',
                'waktu' => '20 Dec 2026, 10:00',
                'urut' => 1797770400000,
                'data_internal' => 'Tidak boleh disimpan',
            ]],
        ]);

        $this->assertCount(9, $normalized['metrics']);
        $this->assertSame(8, $normalized['metrics']['jumlah_ulasan']['value']);
        $this->assertSame(4.38, $normalized['metrics']['rata_ulasan']['value']);
        $this->assertSame(4, $normalized['metrics']['ulasan_bintang_5']['value']);
        $this->assertSame('perLayanan.layanan-alumni.rata', $normalized['metrics']['layanan_' . substr(sha1('layanan-alumni'), 0, 12) . '_rata']['source']);
        $this->assertCount(1, $normalized['reviews']);
        $this->assertSame('Pelayanan baik', $normalized['reviews'][0]['komentar']);
        $this->assertArrayNotHasKey('data_internal', $normalized['reviews'][0]);
    }

    public function testSapaReviewSnapshotMustRemainAJsonList(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'decodePayload');

        $this->assertSame(
            ['success' => true, 'terbaru' => []],
            $method->invoke($service, '{"success":true,"terbaru":[]}')
        );

        try {
            $method->invoke($service, '{"success":true,"terbaru":{}}');
            $this->fail('Objek JSON kosong tidak boleh diterima sebagai daftar ulasan kosong.');
        } catch (ReflectionException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            $this->assertInstanceOf(RuntimeException::class, $exception->getPrevious() ?? $exception);
            $this->assertStringContainsString('JSON list', $exception->getMessage());
        }
    }

    public function testMalformedReviewTextFieldsAreRejectedInsteadOfStringCoerced(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'normalizePayload');
        $base = [
            'success' => true,
            'jumlah' => 1,
            'rata' => 5,
            'sebaran' => [0, 0, 0, 0, 1],
            'perLayanan' => ['layanan' => ['jumlah' => 1, 'rata' => 5]],
            'terbaru' => [[
                'nama' => 'Nama',
                'layanan' => 'Layanan',
                'bintang' => 5,
                'urut' => 1,
                'komentar' => 'Komentar',
                'waktu' => '20 Dec 2026',
            ]],
        ];

        foreach ([
            ['nama' => ['bukan', 'teks']],
            ['layanan' => ['bukan', 'teks']],
            ['komentar' => ['bukan', 'teks']],
            ['waktu' => ['bukan', 'teks']],
        ] as $malformed) {
            $payload = $base;
            $payload['terbaru'][0] = array_merge($payload['terbaru'][0], $malformed);

            try {
                $method->invoke($service, $payload);
                $this->fail('Field ulasan non-string tidak boleh dipaksakan menjadi teks.');
            } catch (ReflectionException $exception) {
                throw $exception;
            } catch (Throwable $exception) {
                $this->assertInstanceOf(RuntimeException::class, $exception->getPrevious() ?? $exception);
                $this->assertStringContainsString('tipe field ulasan', $exception->getMessage());
            }
        }
    }

    public function testRejectsInconsistentAggregateTotals(): void
    {
        $service = new SapaStatisticsSyncService();
        $method = new ReflectionMethod($service, 'normalizePayload');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('tidak konsisten');
        $method->invoke($service, [
            'success' => true,
            'jumlah' => 8,
            'rata' => 4.2,
            'sebaran' => [1, 0, 1, 2, 3],
            'perLayanan' => ['layanan-alumni' => ['jumlah' => 8, 'rata' => 4.2]],
            'terbaru' => [],
        ]);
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
            'perLayanan' => [],
            'terbaru' => [],
        ]);
    }

    public function testSapaScheduledSyncHonorsConfiguredCacheTtlAndForceBypassesIt(): void
    {
        $command = file_get_contents(APPPATH . 'Commands/SapaSync.php');
        $settings = file_get_contents(APPPATH . 'Database/Seeds/PpidSettingsSeeder.php');
        $manager = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');

        $this->assertStringContainsString("get('Ppid.sapa_ttl') ?? 1800", $command);
        $this->assertStringContainsString("where('status', 'sukses')", $command);
        $this->assertStringContainsString('if (! $force && $ttl > 0)', $command);
        $this->assertStringContainsString("'sapa_ttl' => 1800", $settings);
        $this->assertStringContainsString("'sapa_ttl'", $manager);
        $this->assertStringContainsString("'sapa_ttl'", $view);
    }

    public function testOptionalReviewSnapshotDoesNotBlockAggregateSyncWhenTableIsMissing(): void
    {
        $source = file_get_contents(APPPATH . 'Services/SapaStatisticsSyncService.php');

        $this->assertStringContainsString("if (\$db->tableExists('sapa_ulasan'))", $source);
        $this->assertStringContainsString('Do not block the primary public aggregate snapshot', $source);
        $this->assertStringContainsString("table('sapa_metrik')", $source);
    }

    public function testSyncServiceReportsTheExactDatabaseWriteThatFailed(): void
    {
        $source = file_get_contents(APPPATH . 'Services/SapaStatisticsSyncService.php');

        $this->assertStringContainsString('private function assertDatabaseWrite', $source);
        $this->assertStringContainsString('Database SAPA gagal saat ', $source);
        $this->assertStringContainsString('menyimpan ulasan SAPA dengan urutan ', $source);
        $this->assertStringContainsString('transaksi snapshot SAPA', $source);
    }

    public function testSyncServiceUsesPublicSapaActionAndStoresValidatedPublicReviews(): void
    {
        $source = file_get_contents(APPPATH . 'Services/SapaStatisticsSyncService.php');
        $this->assertStringContainsString("'action' => 'ulasanPublik'", $source);
        $this->assertStringContainsString("table('sapa_metrik')", $source);
        $this->assertStringContainsString("table('sapa_ulasan')", $source);
        $this->assertStringContainsString("table('sapa_log_sinkron')", $source);
        $this->assertStringContainsString("$"."payload['terbaru']", $source);
        $this->assertStringContainsString('strtolower((string) ($parts[\'host\'] ?? \'\')) !== \'script.google.com\'', $source);
        $this->assertStringContainsString('$distributionTotal !== $total || $serviceTotal !== $total', $source);
    }
}
