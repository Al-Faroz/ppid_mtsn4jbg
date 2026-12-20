<?php
namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/** Read-only facade for normalized integration snapshots. */
class IntegrationDatasetService
{
    private const SAPA_METRICS = [
        'sapa.jumlah_ulasan'=>'jumlah_ulasan',
        'sapa.rata_ulasan'=>'rata_ulasan',
        'sapa.ulasan_bintang_1'=>'ulasan_bintang_1',
        'sapa.ulasan_bintang_2'=>'ulasan_bintang_2',
        'sapa.ulasan_bintang_3'=>'ulasan_bintang_3',
        'sapa.ulasan_bintang_4'=>'ulasan_bintang_4',
        'sapa.ulasan_bintang_5'=>'ulasan_bintang_5',
    ];

    public function __construct(private ?BaseConnection $db = null)
    {
        $this->db ??= db_connect();
    }

    public static function sapaMetricCodes(): array
    {
        return array_keys(self::SAPA_METRICS);
    }

    public function sapaMetric(string $code): ?array
    {
        $metricCode = self::SAPA_METRICS[$code] ?? null;
        if ($metricCode === null) return null;
        $row = $this->db->table('sapa_metrik')->where('kode',$metricCode)
            ->where('aktif',1)->where('deleted_at',null)->get()->getRowArray();
        if (!$row) return null;
        return [
            'label'=>(string)$row['label'],
            'value'=>(float)$row['nilai'],
            'unit'=>(string)($row['satuan'] ?? ''),
            'meta'=>$this->syncMetadata('sapa_log_sinkron','sapa_ttl'),
        ];
    }

    public function sapaOverview(): array
    {
        $codes = [
            'jumlah_ulasan' => 'jumlah_ulasan',
            'rata_ulasan' => 'rata_ulasan',
            'ulasan_bintang_1' => 'ulasan_bintang_1',
            'ulasan_bintang_2' => 'ulasan_bintang_2',
            'ulasan_bintang_3' => 'ulasan_bintang_3',
            'ulasan_bintang_4' => 'ulasan_bintang_4',
            'ulasan_bintang_5' => 'ulasan_bintang_5',
        ];
        $rows = $this->db->table('sapa_metrik')->where('aktif', 1)
            ->where('deleted_at', null)->get()->getResultArray();
        $metrics = [];
        $services = [];
        foreach ($rows as $row) {
            $metrics[(string) $row['kode']] = $row;
            $source = (string) ($row['kunci_sumber'] ?? '');
            if (preg_match('/^perLayanan\\.(.+)\\.(rata|jumlah)$/u', $source, $match) !== 1) continue;
            $id = $match[1];
            $services[$id] ??= ['layanan' => (string) $row['label'], 'rata_rata' => null, 'jumlah' => 0];
            if ($match[2] === 'rata') $services[$id]['rata_rata'] = (float) $row['nilai'];
            if ($match[2] === 'jumlah') $services[$id]['jumlah'] = (int) $row['nilai'];
        }

        $summary = [];
        foreach ($codes as $code => $key) {
            $row = $metrics[$key] ?? null;
            $summary[$code] = $row ? (float) $row['nilai'] : null;
        }
        $distribution = [];
        foreach (range(1, 5) as $star) {
            $distribution[$star] = (int) ($summary['ulasan_bintang_' . $star] ?? 0);
        }
        $services = array_values(array_filter($services, static fn (array $service): bool => $service['rata_rata'] !== null));
        usort($services, static fn (array $a, array $b): int => ($b['rata_rata'] <=> $a['rata_rata']) ?: ($b['jumlah'] <=> $a['jumlah']));
        // Keep the full valid count for an accurate presentation note, while
        // exposing only the five highest-ranked services to the public page.
        $totalServiceCount = count($services);
        $services = array_slice($services, 0, 5);
        $serviceCount = count($services);

        return [
            'jumlah_ulasan' => (int) ($summary['jumlah_ulasan'] ?? 0),
            'rata_rata' => $summary['rata_ulasan'],
            'sebaran_bintang' => $distribution,
            'per_layanan' => $services,
            'jumlah_layanan' => $serviceCount,
            'jumlah_layanan_total' => $totalServiceCount,
            'ulasan_terbaru' => $this->sapaRecentReviews(5),
            'meta' => $this->syncMetadata('sapa_log_sinkron', 'sapa_ttl'),
            'available' => $summary['jumlah_ulasan'] !== null && $summary['rata_ulasan'] !== null,
        ];
    }


    public function sapaRecentReviews(int $limit = 5): array
    {
        if (! $this->db->tableExists('sapa_ulasan')) return [];
        return $this->db->table('sapa_ulasan')
            ->select('nama,layanan,bintang,komentar,waktu_label')
            ->orderBy('sumber_urut', 'DESC')
            ->limit(max(1, min(20, $limit)))
            ->get()->getResultArray();
    }

    public function wordpressNews(int $limit = 100): array
    {
        $rows = $this->db->table('wp_cache_post')
            ->select('wp_id,judul,ringkasan,tautan,tanggal_terbit,gambar_url_asli,gambar_path_lokal')
            ->orderBy('tanggal_terbit','DESC')->orderBy('wp_id','DESC')
            ->limit(max(1,min(100,$limit)))->get()->getResultArray();
        $items = [];
        foreach ($rows as $row) {
            $url = $this->safeMatsafourUrl((string)($row['tautan'] ?? ''));
            if ($url === null) continue;
            $items[] = [
                'wp_id'=>(int)$row['wp_id'],
                'judul'=>(string)$row['judul'],
                'ringkasan'=>(string)($row['ringkasan'] ?? ''),
                'tanggal'=>$row['tanggal_terbit'] ?? null,
                'tautan'=>$url,
                'gambar'=>$this->safeLocalImagePath((string)($row['gambar_path_lokal'] ?? '')) ?? $this->safeMatsafourUrl((string)($row['gambar_url_asli'] ?? '')),
            ];
        }
        return [
            'code'=>'wordpress.berita',
            'source'=>'WordPress Matsafour',
            'fields'=>['judul'=>'string','ringkasan'=>'string','tanggal'=>'datetime|null','tautan'=>'https-url','gambar'=>'url|null'],
            'rows'=>$items,
            'meta'=>$this->syncMetadata('wp_log_sinkron','wp_ttl'),
        ];
    }

    private function syncMetadata(string $table,string $ttlKey): array
    {
        $attempt=$this->db->table($table)->orderBy('id','DESC')->get(1)->getRowArray();
        $success=$this->db->table($table)->where('status','sukses')->orderBy('id','DESC')->get(1)->getRowArray();
        $ttl=max(0,(int)(service('settings')->get('Ppid.'.$ttlKey) ?? 0));
        $successAt=$success['created_at'] ?? null;
        return [
            'status'=>(string)($attempt['status'] ?? 'belum_disinkronkan'),
            'last_attempt'=>$attempt['created_at'] ?? null,
            'last_success'=>$successAt,
            'stale'=>$successAt === null || ($ttl > 0 && strtotime((string)$successAt) < time()-$ttl),
        ];
    }

    /**
     * Local editorial image overrides reference an active Media Library record.
     * Files live under WRITEPATH and must be served through the validated
     * /media/{id} controller, never by constructing a public uploads URL.
     */
    private function safeLocalImagePath(string $path): ?string
    {
        if (! preg_match('~^/media/([1-9][0-9]*)$~D', trim($path), $match)) return null;

        $id = (int) $match[1];
        $media = $this->db->table('file')->select('id')
            ->where('id', $id)->where('jenis', 'lokal')->where('deleted_at', null)
            ->whereIn('mime_type', ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->get()->getRowArray();

        return $media ? site_url('media/' . $id) : null;
    }

    private function safeMatsafourUrl(string $url): ?string
    {
        if ($url === '' || !filter_var($url,FILTER_VALIDATE_URL)) return null;
        $p=parse_url($url);
        if (!is_array($p) || strtolower((string)($p['scheme'] ?? ''))!=='https'
            || strtolower((string)($p['host'] ?? ''))!=='matsafour.mtsn4jombang.sch.id'
            || isset($p['user']) || isset($p['pass']) || isset($p['port']) || isset($p['fragment'])) return null;
        return $url;
    }
}
