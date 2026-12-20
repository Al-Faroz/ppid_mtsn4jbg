<?php

namespace App\Services;

use App\Libraries\AuditLogger;
use CodeIgniter\HTTP\CURLRequest;
use RuntimeException;
use Throwable;

class SapaStatisticsSyncService
{
    private const DEFAULT_ENDPOINT = 'https://script.google.com/macros/s/AKfycbw3mqDLX-l3pJn4VYjQHUkhUk-S3qHIf9RlNF0rgUHw9i8hPmbk--mCAndQhvmv6y3khw/exec';

    public function sync(string $trigger = 'manual'): array
    {
        $started = microtime(true);
        $db = db_connect();
        $settings = service('settings');
        $timeout = max(1, min(60, (int) ($settings->get('Ppid.sapa_timeout') ?? 10)));
        $endpoint = trim((string) ($settings->get('Ppid.sapa_url_sumber') ?? '')) ?: self::DEFAULT_ENDPOINT;

        $transactionStarted = false;
        $syncLockAcquired = false;
        $lockName = 'ppid_sync_sapa';
        try {
            $lockRow = $db->query('SELECT GET_LOCK(?, 0) AS acquired', [$lockName])->getRowArray();
            if ((int) ($lockRow['acquired'] ?? 0) !== 1) {
                throw new RuntimeException('Sinkronisasi sedang berjalan. Coba lagi setelah proses sebelumnya selesai.');
            }
            $syncLockAcquired = true;
            $this->assertEndpoint($endpoint);
            /** @var CURLRequest $client */
            $client = service('curlrequest');
            // Google Apps Script responds with 302 to a one-time googleusercontent URL.
            // Follow it explicitly with GET: some HTTP clients replay POST on redirect.
            $response = $client->request('POST', $endpoint, [
                'headers' => [
                    'Accept' => 'application/json',
                    'Content-Type' => 'text/plain;charset=utf-8',
                ],
                'body' => json_encode(['action' => 'ulasanPublik'], JSON_THROW_ON_ERROR),
                'timeout' => $timeout,
                'http_errors' => false,
                'allow_redirects' => false,
            ]);

            if (in_array($response->getStatusCode(), [301, 302, 303, 307, 308], true)) {
                $redirectUrl = trim($response->getHeaderLine('Location'));
                $this->assertGoogleContentRedirect($redirectUrl);
                $response = $client->request('GET', $redirectUrl, [
                    'headers' => ['Accept' => 'application/json'],
                    'timeout' => $timeout,
                    'http_errors' => false,
                    'allow_redirects' => false,
                ]);
            }

            if ($response->getStatusCode() < 200 || $response->getStatusCode() >= 300) {
                throw new RuntimeException('Endpoint SAPA mengembalikan HTTP ' . $response->getStatusCode() . '.');
            }

            try {
                $payload = $this->decodePayload($response->getBody());
            } catch (\JsonException $exception) {
                throw new RuntimeException('Respons SAPA bukan JSON yang valid.', 0, $exception);
            }

            $normalized = $this->normalizePayload($payload);
            $metrics = $normalized['metrics'];
            $reviews = $normalized['reviews'];
            $now = date('Y-m-d H:i:s');
            $db->transBegin();
            $transactionStarted = true;

            $db->table('sapa_metrik')->where('kunci_sumber LIKE', 'perLayanan.%')->update([
                'aktif' => 0,
                'updated_at' => $now,
            ]);
            $this->assertDatabaseWrite($db, 'menonaktifkan metrik layanan lama');

            foreach ($metrics as $code => $metric) {
                $existing = $db->table('sapa_metrik')->select('id')->where('kode', $code)->get()->getRowArray();
                $values = [
                    'label' => $metric['label'],
                    'nilai' => $metric['value'],
                    'satuan' => $metric['unit'],
                    'kunci_sumber' => $metric['source'],
                    'tampil_beranda' => 1,
                    'urutan' => $metric['order'],
                    'aktif' => 1,
                    'disinkron_pada' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ];
                if ($existing) {
                    $db->table('sapa_metrik')->where('id', (int) $existing['id'])->update($values);
                    $this->assertDatabaseWrite($db, 'memperbarui metrik ' . $code);
                } else {
                    $values['kode'] = $code;
                    $values['created_at'] = $now;
                    $db->table('sapa_metrik')->insert($values);
                    $this->assertDatabaseWrite($db, 'menambahkan metrik ' . $code);
                }
            }

            // Review snapshots are an optional extension introduced by patch 005.
            // Older local databases may have aggregate SAPA tables but not this table yet.
            // Do not block the primary public aggregate snapshot on that optional table.
            if ($db->tableExists('sapa_ulasan')) {
                $db->table('sapa_ulasan')->where('id >', 0)->delete();
                $this->assertDatabaseWrite($db, 'mengosongkan snapshot ulasan lama');
                foreach ($reviews as $review) {
                    $db->table('sapa_ulasan')->insert($review + ['created_at' => $now, 'updated_at' => $now]);
                    $this->assertDatabaseWrite($db, 'menyimpan ulasan SAPA dengan urutan ' . $review['sumber_urut']);
                }
            }

            $db->table('sapa_log_sinkron')->insert([
                'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                'status' => 'sukses',
                'jumlah_data' => count($metrics),
                'pesan' => 'Statistik agregat SAPA berhasil diperbarui.',
                'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                'created_at' => $now,
            ]);
            // The snapshot, success log, last-sync setting, and audit event
            // represent one successful publication and must commit together.
            $settings->set('Ppid.sapa_terakhir_sinkron', $now);
            (new AuditLogger($db))->record(
                'sinkronisasi',
                'integrasi_sapa',
                null,
                'Sinkronisasi statistik SAPA: ' . count($metrics) . ' metrik dan ' . count($reviews) . ' ulasan'
            );

            if ($db->transStatus() === false) {
                $this->assertDatabaseWrite($db, 'transaksi snapshot SAPA');
                throw new RuntimeException('Transaksi snapshot SAPA gagal tanpa rincian kesalahan driver database.');
            }
            $db->transCommit();
            $transactionStarted = false;

            return ['success' => true, 'count' => count($metrics), 'review_count' => count($reviews), 'synced_at' => $now, 'metrics' => $metrics];
        } catch (Throwable $exception) {
            if ($transactionStarted) {
                $db->transRollback();
            }
            $message = substr($exception->getMessage(), 0, 240);
            try {
                $db->table('sapa_log_sinkron')->insert([
                    'pemicu' => $trigger === 'otomatis' ? 'otomatis' : 'manual',
                    'status' => 'gagal',
                    'jumlah_data' => 0,
                    'pesan' => $message,
                    'durasi_ms' => (int) round((microtime(true) - $started) * 1000),
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            } catch (Throwable $logException) {
                log_message('error', 'Gagal mencatat sinkronisasi SAPA: {message}', ['message' => $logException->getMessage()]);
            }
            log_message('warning', 'Sinkronisasi statistik SAPA gagal: {message}', ['message' => $message]);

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
     * Report the exact failed SQL operation instead of hiding it behind
     * a generic transaction-status message.
     */
    private function assertDatabaseWrite($db, string $operation): void
    {
        $error = $db->error();
        $code = (int) ($error['code'] ?? 0);
        if ($code !== 0) {
            $detail = trim((string) ($error['message'] ?? ''));
            throw new RuntimeException(
                'Database SAPA gagal saat ' . $operation . ' (kode ' . $code . '): '
                . ($detail !== '' ? $detail : 'pesan driver tidak tersedia')
            );
        }
    }

    public function cachedMetrics(): array
    {
        $rows = db_connect()->table('sapa_metrik')
            ->where('aktif', 1)
            ->where('tampil_beranda', 1)
            ->where('deleted_at', null)
            ->orderBy('urutan', 'ASC')
            ->get()->getResultArray();

        $metrics = [];
        foreach ($rows as $row) {
            $metrics[$row['kode']] = [
                'label' => $row['label'],
                'value' => (float) $row['nilai'],
                'unit' => (string) ($row['satuan'] ?? ''),
                'synced_at' => $row['disinkron_pada'] ?? null,
            ];
        }

        return $metrics;
    }

    private function assertEndpoint(string $endpoint): void
    {
        $parts = parse_url($endpoint);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== 'script.google.com'
            || ! str_starts_with((string) ($parts['path'] ?? ''), '/macros/s/')
            || ! str_ends_with((string) ($parts['path'] ?? ''), '/exec')
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])
        ) {
            throw new RuntimeException('URL SAPA harus berupa endpoint HTTPS Google Apps Script yang diizinkan.');
        }
    }

    private function assertGoogleContentRedirect(string $url): void
    {
        $parts = parse_url($url);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || strtolower((string) ($parts['host'] ?? '')) !== 'script.googleusercontent.com'
            || ($parts['path'] ?? '') !== '/macros/echo'
            || empty($parts['query'])
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])
        ) {
            throw new RuntimeException('Redirect SAPA bukan URL konten Google Apps Script yang diizinkan.');
        }
    }

    /**
     * Preserve JSON container types before associative decoding. In particular,
     * an empty object ({}) and an empty list ([]) both become [] with assoc=true.
     * Accepting {} for "terbaru" could erase the last successful review snapshot.
     */
    private function decodePayload(string $body): array
    {
        $decoded = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
        if (! $decoded instanceof \stdClass) {
            throw new RuntimeException('Respons SAPA harus berupa objek JSON.');
        }
        if (! property_exists($decoded, 'terbaru') || ! is_array($decoded->terbaru)) {
            throw new RuntimeException('Daftar ulasan terbaru SAPA harus berupa JSON list.');
        }

        return json_decode($body, true, 512, JSON_THROW_ON_ERROR);
    }

    private function normalizePayload(mixed $payload): array
    {
        if (! is_array($payload) || ($payload['success'] ?? false) !== true) {
            throw new RuntimeException('SAPA tidak mengembalikan status sukses.');
        }

        $total = filter_var($payload['jumlah'] ?? null, FILTER_VALIDATE_INT);
        $average = filter_var($payload['rata'] ?? null, FILTER_VALIDATE_FLOAT);
        $distribution = $payload['sebaran'] ?? null;
        $services = $payload['perLayanan'] ?? [];

        if ($total === false || $total < 0 || $average === false || $average < 0 || $average > 5
            || ! is_array($distribution) || count($distribution) !== 5 || ! is_array($services)
        ) {
            throw new RuntimeException('Struktur statistik SAPA tidak sesuai kontrak publik.');
        }

        $normalized = [
            'jumlah_ulasan' => ['label' => 'Total Ulasan', 'value' => $total, 'unit' => 'ulasan', 'source' => 'jumlah', 'order' => 1],
            'rata_ulasan' => ['label' => 'Rata-rata Penilaian', 'value' => round((float) $average, 2), 'unit' => '/ 5', 'source' => 'rata', 'order' => 2],
        ];

        foreach (range(1, 5) as $star) {
            $value = filter_var($distribution[$star - 1] ?? null, FILTER_VALIDATE_INT);
            if ($value === false || $value < 0) {
                throw new RuntimeException('Sebaran penilaian SAPA tidak valid.');
            }
            $normalized['ulasan_bintang_' . $star] = [
                'label' => 'Penilaian ' . $star . ' Bintang',
                'value' => $value,
                'unit' => 'ulasan',
                'source' => 'sebaran[' . ($star - 1) . ']',
                'order' => 2 + $star,
            ];
        }

        foreach ($services as $serviceId => $service) {
            if (! is_array($service)) {
                throw new RuntimeException('Data per layanan SAPA tidak valid.');
            }
            $serviceId = trim((string) $serviceId);
            $label = ctype_digit($serviceId) ? 'Layanan ' . $serviceId : ucwords(str_replace(['-', '_'], ' ', trim(strip_tags($serviceId))));
            $rating = filter_var($service['rata'] ?? null, FILTER_VALIDATE_FLOAT);
            $count = filter_var($service['jumlah'] ?? null, FILTER_VALIDATE_INT);
            if ($label === '' || strlen($serviceId) > 80 || $rating === false || $rating < 0 || $rating > 5 || $count === false || $count < 0) {
                throw new RuntimeException('Nilai statistik per layanan SAPA tidak valid.');
            }
            $key = substr(sha1((string) $serviceId), 0, 12);
            $normalized['layanan_' . $key . '_rata'] = [
                'label' => $label,
                'value' => round((float) $rating, 1),
                'unit' => '/ 5',
                'source' => 'perLayanan.' . (string) $serviceId . '.rata',
                'order' => 20,
            ];
            $normalized['layanan_' . $key . '_jumlah'] = [
                'label' => $label,
                'value' => $count,
                'unit' => 'ulasan',
                'source' => 'perLayanan.' . (string) $serviceId . '.jumlah',
                'order' => 21,
            ];
        }

        $distributionTotal = array_sum(array_map(
            static fn (mixed $value): int => (int) $value,
            $distribution
        ));
        $serviceTotal = 0;
        foreach ($services as $service) {
            if (is_array($service)) {
                $serviceCount = filter_var($service['jumlah'] ?? null, FILTER_VALIDATE_INT);
                if ($serviceCount !== false && $serviceCount >= 0) {
                    $serviceTotal += $serviceCount;
                }
            }
        }
        if ($distributionTotal !== $total || $serviceTotal !== $total) {
            throw new RuntimeException('Jumlah ulasan SAPA tidak konsisten antara total, sebaran bintang, dan rincian layanan.');
        }

        if (!array_key_exists('terbaru', $payload) || !is_array($payload['terbaru'])) {
            throw new RuntimeException('Respons SAPA tidak menyertakan daftar ulasan terbaru. Snapshot sebelumnya dipertahankan.');
        }
        $recent = $payload['terbaru'];
        if (!is_array($recent) || ($recent !== [] && !array_is_list($recent))) {
            throw new RuntimeException('Daftar ulasan terbaru SAPA tidak valid.');
        }
        $reviews = [];
        foreach (array_slice($recent, 0, 20) as $review) {
            if (!is_array($review)
                || ! is_string($review['nama'] ?? null)
                || ! is_string($review['layanan'] ?? null)
                || (isset($review['komentar']) && ! is_string($review['komentar']))
                || (isset($review['waktu']) && ! is_string($review['waktu']))
            ) {
                throw new RuntimeException('Format atau tipe field ulasan SAPA tidak valid.');
            }
            $name = trim(strip_tags($review['nama']));
            $service = trim(strip_tags($review['layanan']));
            $comment = trim(strip_tags($review['komentar'] ?? ''));
            $stars = filter_var($review['bintang'] ?? null, FILTER_VALIDATE_INT);
            $sort = filter_var($review['urut'] ?? null, FILTER_VALIDATE_INT);
            $date = trim(strip_tags($review['waktu'] ?? ''));
            if ($name === '' || $service === '' || $stars === false || $stars < 1 || $stars > 5
                || $sort === false || $sort < 0 || strlen($name) > 120 || strlen($service) > 255
                || strlen($date) > 80 || strlen($comment) > 10000) {
                throw new RuntimeException('Isi ulasan terbaru SAPA tidak lolos validasi.');
            }
            $reviews[] = [
                'sumber_urut' => $sort,
                'nama' => mb_substr($name, 0, 120),
                'layanan' => mb_substr($service, 0, 255),
                'bintang' => $stars,
                'komentar' => mb_substr($comment, 0, 10000),
                'waktu_label' => mb_substr($date, 0, 80),
            ];
        }

        return ['metrics' => $normalized, 'reviews' => $reviews];
    }
}
