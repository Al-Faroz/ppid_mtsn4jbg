<?php

use App\Services\WordPressNewsSyncService;
use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class WordPressNewsSyncServiceTest extends CIUnitTestCase
{
    public function testOnlyPublicPostFieldsAreNormalizedToPlainText(): void
    {
        $service = new WordPressNewsSyncService();
        $plainText = new ReflectionMethod($service, 'plainText');

        $this->assertSame('Berita Madrasah terbaru', $plainText->invoke($service, '<p>Berita <strong>Madrasah</strong> terbaru</p>'));
    }

    public function testWordPressSourceIsRestrictedToTheConfiguredMatsafourHttpsHost(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'assertBaseUrl');
        $method->invoke($service, 'https://matsafour.mtsn4jombang.sch.id');

        $this->expectException(RuntimeException::class);
        $method->invoke($service, 'https://attacker.example');
    }

    public function testFeaturedImageAcceptsOnlyTrustedMatsafourHttpsMedia(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'featuredImageUrl');

        $trusted = ['_embedded' => ['wp:featuredmedia' => [[
            'source_url' => 'https://matsafour.mtsn4jombang.sch.id/wp-content/uploads/2026/12/foto.jpg',
        ]]]];
        $this->assertSame(
            'https://matsafour.mtsn4jombang.sch.id/wp-content/uploads/2026/12/foto.jpg',
            $method->invoke($service, $trusted)
        );

        $untrusted = ['_embedded' => ['wp:featuredmedia' => [[
            'source_url' => 'https://cdn.attacker.example/foto.jpg',
        ]]]];
        $this->assertNull($method->invoke($service, $untrusted));
    }

    public function testNewsSyncUsesPublicReadOnlyRestEndpointAndRetainsCacheTables(): void
    {
        $source = file_get_contents(APPPATH . 'Services/WordPressNewsSyncService.php');
        $this->assertStringContainsString('/wp-json/wp/v2/posts', $source);
        $this->assertStringContainsString('_fields=id,date,title,excerpt,link,_embedded', $source);
        $this->assertStringContainsString('featuredImageUrl', $source);
        $this->assertStringContainsString("table('wp_cache_post')", $source);
        $this->assertStringContainsString("table('wp_log_sinkron')", $source);
        $this->assertStringContainsString('whereNotIn(\'wp_id\', $currentIds)->delete()', $source);
        $this->assertStringContainsString('if ($posts !== [] && $normalized === [])', $source);
        $this->assertStringContainsString('latest successful public snapshot', $source);
        $this->assertStringContainsString('strip_tags(', $source);
        $this->assertStringContainsString('matsafour.mtsn4jombang.sch.id', $source);
    }
}
