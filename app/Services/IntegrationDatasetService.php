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

    public function wordpressNews(int $limit = 100): array
    {
        $rows = $this->db->table('wp_cache_post')
            ->select('wp_id,judul,ringkasan,tautan,tanggal_terbit')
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
            ];
        }
        return [
            'code'=>'wordpress.berita',
            'source'=>'WordPress Matsafour',
            'fields'=>['judul'=>'string','ringkasan'=>'string','tanggal'=>'datetime|null','tautan'=>'https-url'],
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
