<?php

namespace App\Services;

use App\Libraries\AuditLogger;
use RuntimeException;
use Throwable;

class WordPressNewsSyncService
{
    private const DEFAULT_BASE_URL = 'https://matsafour.mtsn4jombang.sch.id';

    public function sync(string $trigger = 'manual'): array
    {
        $started = microtime(true);
        $db = db_connect();
        $settings = service('settings');
        $baseUrl = rtrim(trim((string) ($settings->get('Ppid.wp_base_url') ?? '')) ?: self::DEFAULT_BASE_URL, '/');
        $timeout = max(1, min(60, (int) ($settings->get('Ppid.wp_timeout') ?? 10)));
        $limit = max(1, min(24, (int) ($settings->get('Ppid.wp_jumlah_beranda') ?? 6)));

        $transactionStarted = false;
        $syncLockAcquired = false;
        $lockName = 'ppid_sync_wordpress';
        try {
            $lockRow = $db->query('SELECT GET_LOCK(?, 0) AS acquired', [$lockName])->getRowArray();
            if ((int) ($lockRow['acquired'] ?? 0) !== 1) {
                throw new RuntimeException('Sinkronisasi sedang berjalan. Coba lagi setelah proses sebelumnya selesai.');
            }
            $syncLockAcquired = true;
            $this->assertBaseUrl($baseUrl);
            $url = $baseUrl . '/wp-json/wp/v2/posts?per_page=' . $limit . '&_embed=wp%3Afeaturedmedia&_fields=id,date,title,excerpt,link,content,_embedded';
            $response = service('curlrequest')->get($url, [
                'headers' => ['Accept' => 'application/json'],
                'timeout' => $timeout,
                'http_errors' => false,
                'allow_redirects' => [
                    'max' => 3,
                    'strict' => true,
                    'on_redirect' => function ($request, $response, $uri): void {
                        $this->assertRedirectUrl((string) $uri);
                    },
                ],
            ]);
            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                throw new RuntimeException('WordPress mengembalikan HTTP ' . $response->getStatusCode() . '.');
            }

            try {
                $posts = $this->decodePostList($response->getBody());
            } catch (\JsonException $exception) {
                throw new RuntimeException('Respons WordPress bukan JSON yang valid.', 0, $exception);
            }

            $normalized = [];
            foreach ($posts as $post) {
                if (! $this->hasValidPostShape($post)) {
                    continue;
                }
                $id = filter_var($post['id'], FILTER_VALIDATE_INT);
                $link = filter_var($post['link'], FILTER_VALIDATE_URL);
                $linkHost = strtolower((string) parse_url((string) $post['link'], PHP_URL_HOST));
                $linkScheme = strtolower((string) parse_url((string) $post['link'], PHP_URL_SCHEME));
                if ($id === false || $id < 1 || $link === false || $linkScheme !== 'https' || $linkHost !== 'matsafour.mtsn4jombang.sch.id') {
                    continue;
                }
                $title = $this->plainText((string) $post['title']['rendered']);
                $excerpt = $this->plainText((string) ($post['excerpt']['rendered'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $date = null;
                if (!empty($post['date'])) {
                    try {
                        $date = (new \DateTimeImmutable((string) $post['date']))->format('Y-m-d H:i:s');
                    } catch (Throwable) {
                        $date = null;
                    }
                }
                $normalized[] = ['wp_id' => $id, 'judul' => substr($title, 0, 255), 'ringkasan' => substr($excerpt, 0, 5000), 'tautan' => (string) $post['link'], 'tanggal_terbit' => $date, 'gambar_url_asli' => $this->featuredImageUrl($post)];
            }

            if ($posts !== [] && $normalized === []) {
                throw new RuntimeException('WordPress mengembalikan data, tetapi tidak ada artikel publik yang lolos validasi; cache lama dipertahankan.');
            }
            if ($posts !== [] && count($normalized) !== count($posts)) {
                throw new RuntimeException('Snapshot WordPress berisi artikel yang tidak valid; cache lama dipertahankan untuk mencegah penghapusan data parsial.');
            }

            if (! $this->hasUniquePostIds($normalized)) {
                throw new RuntimeException('Snapshot WordPress memuat ID artikel duplikat; cache lama dipertahankan.');
            }

            $now = date('Y-m-d H:i:s');
            $db->transBegin();
            $transactionStarted = true;

            // Treat the cache as the latest successful public snapshot, not an
            // append-only archive. Remove posts no longer returned (for example,
            // unpublished/deleted posts) only after the response was validated
            // and inside the same transaction as the upserts.
            $currentIds = array_values(array_unique(array_map(
                static fn (array $post): int => (int) $post['wp_id'],
                $normalized
            )));
            $staleQuery = $db->table('wp_cache_post');
            if ($currentIds === []) {
                $staleQuery->delete();
            } else {
                $staleQuery->whereNotIn('wp_id', $currentIds)->delete();
            }

            foreach ($normalized as $post) {
                // Serialize metadata refresh with the editorial image override action.
                $existing = $db->query(
                    'SELECT id,gambar_path_lokal FROM wp_cache_post WHERE wp_id = ? FOR UPDATE',
                    [$post['wp_id']]
                )->getRowArray();
                $values = $this->cacheValues($post, $existing, $now);
                if ($existing) {
                    $db->table('wp_cache_post')->where('id', (int) $existing['id'])->update($values);
                } else {
                    $db->table('wp_cache_post')->insert($values);
                }
            }
            $db->table('wp_log_sinkron')->insert([
                'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                'status' => 'sukses',
                'jumlah_data' => count($normalized),
                'pesan' => 'Artikel publik WordPress berhasil diperbarui.',
                'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                'created_at' => $now,
            ]);
            // Publish cache, sync log, and audit event atomically. A failed
            // audit must never leave a cache snapshot marked as successful.
            (new AuditLogger($db))->record(
                'sinkronisasi',
                'integrasi_wordpress',
                null,
                'Sinkronisasi artikel WordPress Matsafour: ' . count($normalized) . ' artikel'
            );
            if ($db->transStatus() === false) {
                throw new RuntimeException('Penyimpanan cache WordPress gagal.');
            }
            $db->transCommit();
            $transactionStarted = false;

            return ['success' => true, 'count' => count($normalized), 'synced_at' => $now];
        } catch (Throwable $exception) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            $message = substr($exception->getMessage(), 0, 240);
            try {
                $db->table('wp_log_sinkron')->insert([
                    'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                    'status' => 'gagal',
                    'jumlah_data' => 0,
                    'pesan' => $message,
                    'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (Throwable $logException) {
                log_message('error', 'Gagal mencatat sinkronisasi WordPress: {message}', ['message' => $logException->getMessage()]);
            }
            log_message('warning', 'Sinkronisasi WordPress gagal: {message}', ['message' => $message]);
            return ['success' => false, 'message' => $message];
        } finally {
            if ($syncLockAcquired) {
                try {
                    $db->query('SELECT RELEASE_LOCK(?)', [$lockName]);
                } catch (Throwable $releaseException) {
                    log_message('error', 'Gagal melepas lock sinkronisasi: {message}', ['message' => $releaseException->getMessage()]);
                }
            }
        }
    }

    /**
     * Validate the fields consumed by normalization before casting or parsing.
     * A malformed article invalidates the whole non-empty snapshot upstream.
     */
    private function hasValidPostShape(mixed $post): bool
    {
        if (! is_array($post) || ! isset($post['id'])
            || (! is_int($post['id']) && ! is_string($post['id']))) {
            return false;
        }

        $title = $post['title'] ?? null;
        if (! is_array($title) || ! isset($title['rendered']) || ! is_string($title['rendered'])) {
            return false;
        }

        if (! isset($post['link']) || ! is_string($post['link'])) {
            return false;
        }

        foreach (['excerpt', 'content'] as $field) {
            if (isset($post[$field])
                && (! is_array($post[$field])
                    || ! isset($post[$field]['rendered'])
                    || ! is_string($post[$field]['rendered']))) {
                return false;
            }
        }

        return ! (array_key_exists('date', $post)
            && $post['date'] !== null
            && ! is_string($post['date']));
    }

    /** Duplicate upstream IDs make a snapshot ambiguous and must be rejected. */
    private function hasUniquePostIds(array $posts): bool
    {
        $ids = array_column($posts, 'wp_id');

        return count($ids) === count(array_unique($ids));
    }

    /**
     * Decode only a top-level JSON list. Associative decoding alone makes both
     * an empty list ([]) and an empty object ({}) look like an empty PHP array;
     * accepting the latter could incorrectly erase the last successful cache.
     */
    private function decodePostList(string $body): array
    {
        $decoded = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
        if (! is_array($decoded)) {
            throw new RuntimeException('Struktur daftar artikel WordPress tidak valid.');
        }

        return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * Preserve locally managed image overrides when refreshing remote post metadata.
     */
    private function cacheValues(array $post, ?array $existing, string $now): array
    {
        return $post + [
            'gambar_path_lokal' => $existing['gambar_path_lokal'] ?? null,
            'diambil_pada' => $now,
        ];
    }

    public function cachedPosts(int $limit = 3): array
    {
        return db_connect()->table('wp_cache_post')
            ->orderBy('tanggal_terbit', 'DESC')
            ->limit(max(1, min(24, $limit)))
            ->get()->getResultArray();
    }

    /**
     * Resolve the post image from the featured-media relation first, then
     * from the first inline image in the rendered post body. WordPress sites
     * often publish photographs inside post content without setting a
     * featured image, so relying on _embedded alone leaves every card blank.
     */
    private function featuredImageUrl(array $post): ?string
    {
        $media = $post['_embedded']['wp:featuredmedia'][0] ?? null;
        $candidates = [];
        if (is_array($media)) {
            foreach (['medium_large', 'large', 'medium', 'full'] as $size) {
                $candidate = $media['media_details']['sizes'][$size]['source_url'] ?? null;
                if (is_string($candidate)) $candidates[] = $candidate;
            }
            if (is_string($media['source_url'] ?? null)) $candidates[] = $media['source_url'];
        }

        $html = (string) ($post['content']['rendered'] ?? '');
        if ($html !== '') {
            if (preg_match_all('~<img\\b[^>]*>~isu', $html, $tags)) {
                foreach ($tags[0] as $tag) {
                    foreach (['data-src', 'data-lazy-src', 'src'] as $attribute) {
                        if (preg_match('~\\b' . preg_quote($attribute, '~') . '\\s*=\\s*"([^"]+)"~iu', $tag, $match)) {
                            $candidates[] = html_entity_decode($match[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        }
                    }
                    if (preg_match('~\\bsrcset\\s*=\\s*"([^"]+)"~iu', $tag, $match)) {
                        $first = trim(explode(',', $match[1])[0]);
                        $candidate = preg_split('/\\s+/', $first)[0] ?? '';
                        if ($candidate !== '') $candidates[] = html_entity_decode($candidate, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    }
                }
            }
        }

        foreach ($candidates as $candidate) {
            $url = $this->safeMatsafourMediaUrl((string) $candidate);
            if ($url !== null) return $url;
        }
        return null;
    }

    private function safeMatsafourMediaUrl(string $url): ?string
    {
        $url = trim($url);
        if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL)) return null;
        $parts = parse_url($url);
        if (!is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== 'matsafour.mtsn4jombang.sch.id'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])) return null;
        return substr($url, 0, 500);
    }

    private function assertRedirectUrl(string $url): void
    {
        $parts = parse_url($url);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== 'matsafour.mtsn4jombang.sch.id'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])
        ) {
            throw new RuntimeException('Redirect WordPress berada di luar host HTTPS yang diizinkan.');
        }
    }

    private function assertBaseUrl(string $baseUrl): void
    {
        $parts = parse_url($baseUrl);
        if (!is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== 'matsafour.mtsn4jombang.sch.id'
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['query']) || isset($parts['fragment'])
            || (isset($parts['path']) && !in_array($parts['path'], ['', '/'], true))
        ) {
            throw new RuntimeException('URL WordPress harus menggunakan HTTPS pada domain Matsafour yang ditetapkan.');
        }
    }

    private function plainText(string $html): string
    {
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }
}
