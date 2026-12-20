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

    public function testConfiguredHomepagePostCountCanBeBetweenOneAndTwentyFour(): void
    {
        $source = file_get_contents(APPPATH . 'Services/WordPressNewsSyncService.php');
        $this->assertStringContainsString("$"."limit = max(1, min(24,", $source);
    }

    public function testWordPressSnapshotMustBeAJsonList(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'decodePostList');

        $this->assertSame([], $method->invoke($service, '[]'));
        $this->assertSame(
            [['id' => 42, 'title' => ['rendered' => 'Berita']]],
            $method->invoke($service, '[{"id":42,"title":{"rendered":"Berita"}}]')
        );

        try {
            $method->invoke($service, '{}');
            $this->fail('Objek JSON tidak boleh diterima sebagai daftar artikel kosong.');
        } catch (ReflectionException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            $this->assertInstanceOf(RuntimeException::class, $exception->getPrevious() ?? $exception);
            $this->assertStringContainsString('daftar artikel', $exception->getMessage());
        }
    }

    public function testMalformedPostFieldsAndDuplicateIdsInvalidateTheSnapshot(): void
    {
        $service = new WordPressNewsSyncService();
        $shape = new ReflectionMethod($service, 'hasValidPostShape');
        $unique = new ReflectionMethod($service, 'hasUniquePostIds');

        $valid = [
            'id' => 42,
            'title' => ['rendered' => 'Berita'],
            'link' => 'https://matsafour.mtsn4jombang.sch.id/berita/',
            'excerpt' => ['rendered' => '<p>Ringkasan</p>'],
            'content' => ['rendered' => '<p>Isi</p>'],
            'date' => '2026-12-20T08:00:00',
        ];
        $this->assertTrue($shape->invoke($service, $valid));

        $invalidTitle = $valid;
        $invalidTitle['title']['rendered'] = ['bukan', 'teks'];
        $this->assertFalse($shape->invoke($service, $invalidTitle));

        $invalidExcerpt = $valid;
        $invalidExcerpt['excerpt']['rendered'] = ['bukan', 'teks'];
        $this->assertFalse($shape->invoke($service, $invalidExcerpt));

        $invalidDate = $valid;
        $invalidDate['date'] = ['bukan', 'tanggal'];
        $this->assertFalse($shape->invoke($service, $invalidDate));

        $this->assertTrue($unique->invoke($service, [
            ['wp_id' => 42],
            ['wp_id' => 43],
        ]));
        $this->assertFalse($unique->invoke($service, [
            ['wp_id' => 42],
            ['wp_id' => 42],
        ]));
    }

    public function testWordPressSourceIsRestrictedToTheConfiguredMatsafourHttpsHost(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'assertBaseUrl');
        $method->invoke($service, 'https://matsafour.mtsn4jombang.sch.id');

        foreach ([
            'https://attacker.example',
            'https://matsafour.mtsn4jombang.sch.id:8443',
            'https://matsafour.mtsn4jombang.sch.id/wp-admin',
            'https://matsafour.mtsn4jombang.sch.id/?redirect=1',
            'https://matsafour.mtsn4jombang.sch.id/#fragment',
        ] as $invalidUrl) {
            try {
                $method->invoke($service, $invalidUrl);
                $this->fail('URL WordPress tidak valid harus ditolak: ' . $invalidUrl);
            } catch (ReflectionException $exception) {
                throw $exception;
            } catch (Throwable $exception) {
                $this->assertInstanceOf(RuntimeException::class, $exception->getPrevious() ?? $exception);
            }
        }
    }

    public function testWordPressRedirectsRemainOnTrustedHttpsHost(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'assertRedirectUrl');
        $method->invoke($service, 'https://matsafour.mtsn4jombang.sch.id/wp-json/wp/v2/posts?page=2');

        try {
            $method->invoke($service, 'https://169.254.169.254/latest/meta-data/');
            $this->fail('Redirect ke host lain harus ditolak.');
        } catch (ReflectionException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            $this->assertInstanceOf(RuntimeException::class, $exception->getPrevious() ?? $exception);
        }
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

        $inline = ['content' => ['rendered' => '<p>Berita</p><figure><img src="https://matsafour.mtsn4jombang.sch.id/wp-content/uploads/2026/12/inline.jpg"></figure>']];
        $this->assertSame(
            'https://matsafour.mtsn4jombang.sch.id/wp-content/uploads/2026/12/inline.jpg',
            $method->invoke($service, $inline)
        );

        $untrusted = ['_embedded' => ['wp:featuredmedia' => [[
            'source_url' => 'https://cdn.attacker.example/foto.jpg',
        ]]]];
        $this->assertNull($method->invoke($service, $untrusted));
    }

    public function testRefreshingWordPressPostPreservesLocallyManagedImageOverride(): void
    {
        $service = new WordPressNewsSyncService();
        $method = new ReflectionMethod($service, 'cacheValues');
        $post = ['wp_id' => 42, 'judul' => 'Judul terbaru', 'gambar_url_asli' => 'https://matsafour.mtsn4jombang.sch.id/foto.jpg'];

        $updated = $method->invoke($service, $post, ['id' => 7, 'gambar_path_lokal' => '/media/7'], '2026-12-19 10:00:00');
        $this->assertSame('/media/7', $updated['gambar_path_lokal']);
        $this->assertSame('Judul terbaru', $updated['judul']);

        $inserted = $method->invoke($service, $post, null, '2026-12-19 10:00:00');
        $this->assertNull($inserted['gambar_path_lokal']);
    }

    public function testNewsSyncUsesPublicReadOnlyRestEndpointAndRetainsCacheTables(): void
    {
        $source = file_get_contents(APPPATH . 'Services/WordPressNewsSyncService.php');
        $this->assertStringContainsString('/wp-json/wp/v2/posts', $source);
        $this->assertStringContainsString('_fields=id,date,title,excerpt,link,content,_embedded', $source);
        $this->assertStringContainsString('featuredImageUrl', $source);
        $this->assertStringContainsString("table('wp_cache_post')", $source);
        $this->assertStringContainsString("table('wp_log_sinkron')", $source);
        $this->assertStringContainsString('whereNotIn(\'wp_id\', $currentIds)->delete()', $source);
        $this->assertStringContainsString('if ($posts !== [] && $normalized === [])', $source);
        $this->assertStringContainsString('latest successful public snapshot', $source);
        $this->assertStringContainsString('SELECT id,gambar_path_lokal FROM wp_cache_post WHERE wp_id = ? FOR UPDATE', $source);
        $this->assertStringContainsString('cacheValues($post, $existing, $now)', $source);
        $this->assertStringContainsString('count($normalized) !== count($posts)', $source);
        $this->assertStringContainsString('decodePostList($response->getBody())', $source);
        $this->assertStringContainsString('if (! is_array($decoded))', $source);
        $this->assertStringContainsString("'on_redirect' => function", $source);
        $this->assertStringContainsString('assertRedirectUrl', $source);
        $this->assertStringContainsString('strip_tags(', $source);
        $this->assertStringContainsString('matsafour.mtsn4jombang.sch.id', $source);
    }
}
