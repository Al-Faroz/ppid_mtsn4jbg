<?php

namespace App\Services;

use App\Libraries\TrustedSourceRegistry;
use CodeIgniter\Database\BaseConnection;

class PageRendererService
{
    private const OBJECT_CODES = ['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal', 'embed_html'];

    public function __construct(private ?BaseConnection $db = null)
    {
        $this->db ??= db_connect();
    }

    public function findPublishedBySlug(string $slug): ?array
    {
        return $this->db->table('halaman')
            ->where('slug', $slug)->where('rezim', 'dinamis')
            ->where('status', 'publish')->where('deleted_at', null)
            ->get()->getRowArray() ?: null;
    }

    public function findLandingPage(): ?array
    {
        // The canonical homepage is the seeded "beranda" page. Older installations
        // may contain legacy landing rows with smaller IDs; never let those shadow
        // the page whose content is managed through the current block editor.
        // Beranda is the site's canonical Landing Page, not an optional
        // published content page. Keep its shell reachable even while it is
        // still draft/seed-owned; renderPage() independently suppresses all
        // mockup Objects and seeded placeholder copy on public requests.
        $canonical = $this->db->table('halaman')
            ->where('slug', 'beranda')->where('rezim', 'landing')
            ->where('deleted_at', null)
            ->get()->getRowArray();
        if ($canonical) return $canonical;

        // Only use a different Landing Page as a fallback when it is genuinely
        // published and operator-owned. Never expose a draft/mockup fallback.
        return $this->db->table('halaman')
            ->where('rezim', 'landing')->where('status', 'publish')
            ->where('is_mockup', 0)->where('deleted_at', null)->orderBy('id', 'ASC')
            ->get()->getRowArray() ?: null;
    }

    public function findPreviewPage(int $id): ?array
    {
        return $this->db->table('halaman')
            ->where('id', $id)->where('deleted_at', null)
            ->get()->getRowArray() ?: null;
    }

    public function blocksForPage(int $pageId, bool $preview = false): array
    {
        $blocks = $this->db->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('aktif', 1)->where('deleted_at', null)
            ->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();

        $richTextSanitizer = new PageBlockService($this->db);
        $datasets = new IntegrationDatasetService($this->db);
        foreach ($blocks as &$block) {
            if ($block['jenis_blok'] === 'teks_kaya') {
                $block['konten'] = $richTextSanitizer->sanitizeRichTextForOutput((string) ($block['konten'] ?? ''));
            }
            $block['object'] = null;
            $block['items'] = [];
            if ($block['jenis_blok'] !== 'objek' || empty($block['objek_id'])) continue;

            $objectQuery = $this->db->table('objek o')
                ->select('o.id,o.nama,o.data,o.konfigurasi,o.aktif,o.is_mockup,jo.kode,jo.nama AS jenis_nama')
                ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
                ->where('o.id', (int) $block['objek_id'])
                ->where('o.aktif', 1)->where('o.deleted_at', null)
                ->where('jo.aktif', 1)
                ->whereIn('jo.kode', self::OBJECT_CODES);
            if (! $preview) {
                $objectQuery->groupStart()->where('o.is_mockup', 0)->orWhere('jo.kode', 'tombol_cta')->groupEnd();
            }
            $object = $objectQuery->get()->getRowArray();
            if (!$object) continue;

            $object['data'] = json_decode((string) $object['data'], true) ?: [];
            $object['config'] = json_decode((string) ($object['konfigurasi'] ?? '{}'), true) ?: [];
            $override = json_decode((string) ($block['konfigurasi_override'] ?? 'null'), true);
            if (is_array($override)) $object['config'] = array_replace($object['config'], $override);
            $block['object'] = $object;

            if ($object['kode'] === 'album_foto_drive') {
                $sourceKey = (string) ($object['data']['sumber_kode'] ?? '');
                $source = TrustedSourceRegistry::driveSources()[$sourceKey] ?? null;
                $object['album_photos'] = [];
                $object['album_sync_meta'] = [
                    'status' => 'belum_disinkronkan',
                    'last_attempt' => null,
                    'last_success' => null,
                ];
                if ($source !== null) {
                    if ($this->db->tableExists('drive_album_sync_log')) {
                        $lastAttempt = $this->db->table('drive_album_sync_log')
                            ->where('source_key', $sourceKey)->where('folder_id', $source['folder_id'])
                            ->orderBy('id', 'DESC')->get(1)->getRowArray();
                        $lastSuccess = $this->db->table('drive_album_sync_log')
                            ->where('source_key', $sourceKey)->where('folder_id', $source['folder_id'])
                            ->where('status', 'sukses')->orderBy('id', 'DESC')->get(1)->getRowArray();
                        $object['album_sync_meta'] = [
                            'status' => (string) ($lastAttempt['status'] ?? 'belum_disinkronkan'),
                            'last_attempt' => $lastAttempt['created_at'] ?? null,
                            'last_success' => $lastSuccess['created_at'] ?? null,
                        ];
                    }
                    $photos = $this->db->table('drive_album_file')
                        ->select('drive_file_id,nama_file,deskripsi,thumbnail_url,web_view_url,modified_time')
                        ->where('source_key', $sourceKey)
                        ->where('folder_id', $source['folder_id'])
                        ->where('available', 1)
                        ->where('public_readable', 1)
                        ->orderBy('modified_time', 'DESC')
                        ->orderBy('id', 'DESC')
                        ->limit(100)
                        ->get()->getResultArray();

                    foreach ($photos as $photo) {
                        $thumbnail = $this->safeDriveUrl((string) ($photo['thumbnail_url'] ?? ''));
                        $webView = $this->safeDriveUrl((string) ($photo['web_view_url'] ?? ''));
                        if ($thumbnail === null || $webView === null) continue;
                        $object['album_photos'][] = $photo;
                    }
                }
                $block['object'] = $object;
            }

            if ($object['kode'] === 'embed_html') {
                $package = is_array($object['data']['file_html'] ?? null) ? $object['data']['file_html'] : [];
                $embedFile = (new \App\Libraries\EmbedHtmlFile())->filePath((int) $object['id'], $package);
                $checksum = preg_match('/^[a-f0-9]{64}$/', (string) ($package['checksum'] ?? ''))
                    ? (string) $package['checksum']
                    : '';
                $object['embed_html_url'] = $embedFile !== null && $checksum !== ''
                    ? site_url('embed-html/' . (int) $object['id']) . '?v=' . $checksum
                    : null;
                $object['embed_height'] = max(200, min(2000, (int) ($object['config']['tinggi'] ?? 720)));
                $object['embed_package'] = $package;
                $block['object'] = $object;
            }

            if ($object['kode'] === 'embed_internal') {
                $embedUrl = TrustedSourceRegistry::resolveEmbedUrl(
                    (string) ($object['data']['sumber_kode'] ?? ''),
                    (string) ($object['data']['path'] ?? '')
                );
                $object['embed_url'] = $embedUrl;
                $object['embed_height'] = max(200, min(2000, (int) ($object['config']['tinggi'] ?? 640)));
                if ($embedUrl !== null) {
                    $scheme = (string) parse_url($embedUrl, PHP_URL_SCHEME);
                    $host = (string) parse_url($embedUrl, PHP_URL_HOST);
                    $port = parse_url($embedUrl, PHP_URL_PORT);
                    $origin = $scheme . '://' . $host . ($port !== null ? ':' . $port : '');
                    if ($scheme === 'https' && $host !== '') $block['embed_origin'] = $origin;
                }
                $block['object'] = $object;
            }

            if ($object['kode'] === 'statistik') {
                $datasetCode = (string) ($object['config']['dataset_kode'] ?? '');
                if ($datasetCode === 'sapa.overview') {
                    $object['sapa_overview'] = $datasets->sapaOverview();
                    $object['dataset_meta'] = $object['sapa_overview']['meta'];
                } elseif ($datasetCode !== '') {
                    // A selected integration dataset is authoritative: never expose
                    // stale manual values when its validated snapshot is unavailable.
                    $metric = $datasets->sapaMetric($datasetCode);
                    $object['sapa_metric'] = $metric;
                    if ($metric !== null) {
                        $object['data']['label'] = $metric['label'];
                        $object['data']['nilai'] = $metric['value'];
                        $object['data']['satuan'] = $metric['unit'];
                        $object['dataset_meta'] = $metric['meta'];
                    }
                }
                $block['object'] = $object;
            }

            if ($object['kode'] === 'kalender') {
                $block['items'] = $this->db->table('item_konten')
                    ->where('objek_id', (int) $object['id'])
                    ->where('status', 'publish')->where('deleted_at', null)
                    ->orderBy('tanggal', 'ASC')->orderBy('waktu_mulai', 'ASC')
                    ->get()->getResultArray();
            } elseif ($object['kode'] === 'datatable') {
                $objectId = (int) $object['id'];
                $config = $object['config'];
                $columns = $config['kolom'] ?? [['field' => 'judul', 'label' => 'Judul']];
                $searchEnabled = ! empty($config['search']);
                $request = service('request');
                $queryKey = 'dt_' . $objectId . '_q';
                $pageKey = 'dt_' . $objectId . '_page';
                $search = $searchEnabled ? trim((string) $request->getGet($queryKey)) : '';
                $search = mb_substr($search, 0, 100);
                $pageSize = (int) ($config['jumlah_baris'] ?? 10);
                $pageSize = max(1, min(100, $pageSize));
                $datasetKey = (string)($config['dataset_sumber'] ?? '');
                if ($datasetKey === 'wordpress.berita') {
                    $dataset=$datasets->wordpressNews(100);
                    $rows=$dataset['rows'];
                    if ($search !== '') {
                        $needle=mb_strtolower($search);
                        $rows=array_values(array_filter($rows,static fn(array $r):bool =>
                            str_contains(mb_strtolower($r['judul']),$needle) || str_contains(mb_strtolower($r['ringkasan']),$needle)
                        ));
                    }
                    $total=count($rows);
                    $pages=max(1,(int)ceil($total/$pageSize));
                    $page=max(1,min($pages,(int)$request->getGet($pageKey)));
                    $block['items']=array_slice($rows,($page-1)*$pageSize,$pageSize);
                    $object['dataset_source']=$dataset['source'];
                    $object['dataset_meta']=$dataset['meta'];
                    $block['object']=$object;
                } else {
                    $base=$this->db->table('item_konten i')
                        ->select('i.*, f.judul AS file_judul, f.status_link AS file_status')
                        ->select('CASE WHEN f.id IS NULL THEN 0 ELSE 1 END AS file_verified',false)
                        ->join('file f','f.id=i.file_id AND f.deleted_at IS NULL','left')
                        ->where('i.objek_id',$objectId)->where('i.status','publish')->where('i.deleted_at',null);
                    if ($search !== '') {
                        $searchFields=array_values(array_intersect(array_column($columns,'field'),['judul','ringkasan','tanggal','tanggal_selesai','lokasi','isi']));
                        if ($searchFields===[]) $searchFields=['judul'];
                        $base->groupStart();
                        foreach($searchFields as $index=>$field) {
                            if($index===0)$base->like('i.'.$field,$search); else $base->orLike('i.'.$field,$search);
                        }
                        $base->groupEnd();
                    }
                    $total=(clone $base)->countAllResults();
                    $pages=max(1,(int)ceil($total/$pageSize));
                    $page=max(1,min($pages,(int)$request->getGet($pageKey)));
                    $sortFields=['urutan'=>'i.urutan','judul'=>'i.judul','tanggal'=>'i.tanggal','tanggal_selesai'=>'i.tanggal_selesai'];
                    $sortKey=(string)($config['urutkan_berdasarkan'] ?? 'urutan');
                    $sortColumn=$sortFields[$sortKey] ?? 'i.urutan';
                    $sortDirection=strtolower((string)($config['arah_urutan'] ?? 'asc'))==='desc'?'DESC':'ASC';
                    if(in_array($sortKey,['tanggal','tanggal_selesai'],true))$base->orderBy("{$sortColumn} IS NULL",'ASC',false);
                    $block['items']=$base->orderBy($sortColumn,$sortDirection)->orderBy('i.urutan','ASC')->orderBy('i.id','DESC')
                        ->limit($pageSize,($page-1)*$pageSize)->get()->getResultArray();
                }
                $block['pagination']=[
                    'enabled'=>$pages>1 || $searchEnabled,
                    'search_enabled'=>$searchEnabled,
                    'search'=>$search,
                    'page'=>$page,
                    'pages'=>$pages,
                    'total'=>$total,
                    'query_key'=>$queryKey,
                    'page_key'=>$pageKey,
                ];
            }
        }
        unset($block);

        return $blocks;
    }


    /**
     * Only render canonical HTTPS URLs returned by the Google Drive API.
     * Cached database values are still treated as untrusted at render time.
     */
    private function safeDriveUrl(string $value): ?string
    {
        if ($value === '' || filter_var($value, FILTER_VALIDATE_URL) === false) return null;
        $parts = parse_url($value);
        if (! is_array($parts)
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || ! in_array(strtolower((string) ($parts['host'] ?? '')), [
                'drive.google.com',
                'lh3.googleusercontent.com',
                'drive.usercontent.google.com',
            ], true)
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['port'])
            || isset($parts['fragment'])
        ) return null;
        return $value;
    }

    /**
     * Return the published public navigation tree in configured order.
     * Menu groups without a landing page remain visible as labels.
     */
    public function navigation(): array
    {
        $menus = $this->db->table('menu m')
            ->select('m.id,m.nama,m.halaman_id,h.slug,h.rezim,h.status,h.is_mockup,h.deleted_at')
            ->join('halaman h', 'h.id=m.halaman_id', 'left')
            ->where('m.aktif', 1)->where('m.deleted_at', null)
            ->orderBy('m.urutan', 'ASC')->orderBy('m.id', 'ASC')
            ->get()->getResultArray();

        $navigation = [];
        foreach ($menus as $menu) {
            if (!empty($menu['halaman_id']) && ($menu['status'] !== 'publish' || $menu['deleted_at'] !== null)) {
                continue;
            }

            $url = null;
            if (!empty($menu['halaman_id'])) {
                $url = ($menu['rezim'] ?? '') === 'landing'
                    ? site_url('/')
                    : site_url((string) $menu['slug']);
            }

            $children = $this->db->table('sub_menu sm')
                ->select('sm.nama,h.slug')
                ->join('halaman h', 'h.id=sm.halaman_id')
                ->where('sm.menu_id', (int) $menu['id'])
                ->where('sm.aktif', 1)->where('sm.deleted_at', null)
                ->where('h.status', 'publish')->where('h.deleted_at', null)
                ->orderBy('sm.urutan', 'ASC')->orderBy('sm.id', 'ASC')
                ->get()->getResultArray();

            if ($url === null && $children === []) {
                continue;
            }

            $navigation[] = [
                'nama' => $menu['nama'],
                'url' => $url,
                'children' => array_map(
                    static fn (array $child): array => [
                        'nama' => $child['nama'],
                        'url' => site_url((string) $child['slug']),
                    ],
                    $children
                ),
            ];
        }

        return $navigation;
    }

    public function renderPage(array $page, bool $preview = false): string
    {
        $blocks = $this->blocksForPage((int) $page['id'], $preview);
        if (! $preview) {
            // Seeded placeholder Rich Text is never published as verified editorial copy.
            $blocks = array_values(array_filter($blocks, static function (array $block): bool {
                if (($block['jenis_blok'] ?? '') !== 'teks_kaya') return true;
                $marker = json_decode((string) ($block['konfigurasi_override'] ?? ''), true) ?: [];
                if (! is_string($marker['_seed_key'] ?? null)) return true;
                // Seed ownership alone is not proof that editorial copy is fake.
                // Suppress explicit simulation/placeholder markers only.
                return ! preg_match('/simulasi|\\[(?:SIMULASI|lengkapi|periksa)|placeholder|dummy/i', (string) ($block['konten'] ?? ''));
            }));
        }
        if (($page['rezim'] ?? '') === 'landing' && ! $preview) {
            // Public landing pages hide starter/mockup content, but retain valid
            // manually managed Statistik Madrasah objects. Preview keeps all blocks
            // (including empty albums and mockups) so editors can review them.
            $blocks = array_values(array_filter($blocks, static function (array $block): bool {
                $object = $block['object'] ?? null;
                if (is_array($object)) {
                    $code = (string) ($object['kode'] ?? '');
                    // Galeri is a dedicated page, never a Landing Page section.
                    if ($code === 'album_foto_drive') return false;
                    if ($code === 'statistik' && ! empty($object['is_mockup'])) return false;
                    if ($code === 'datatable'
                        && (!empty($object['is_mockup'])
                            || str_contains((string) ($object['nama'] ?? ''), 'Pengumuman Simulasi')
                            || str_contains((string) ($object['config']['pengantar'] ?? ''), 'Konten simulasi untuk pengujian'))) return false;
                    if ($code === 'tombol_cta'
                        && str_contains((string) ($object['data']['url'] ?? ''), '/program-madrasah')) return false;
                }
                if (($block['jenis_blok'] ?? '') === 'teks_kaya') {
                    $marker = json_decode((string) ($block['konfigurasi_override'] ?? ''), true) ?: [];
                    $seedKey = (string) ($marker['_seed_key'] ?? '');
                    if (in_array($seedKey, ['landing.gallery_heading', 'landing.contact_heading'], true)) return false;
                }
                return true;
            }));

            // Legacy seed revisions can leave the same Rich Text section
            // attached more than once. Keep the first occurrence in page order.
            $seenLandingText = [];
            $blocks = array_values(array_filter($blocks, static function (array $block) use (&$seenLandingText): bool {
                if (($block['jenis_blok'] ?? '') !== 'teks_kaya') return true;
                $plain = html_entity_decode(strip_tags((string) ($block['konten'] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $plain = mb_strtolower(preg_replace('/\\s+/u', ' ', trim($plain)) ?? trim($plain));
                if ($plain === '') return false;
                $fingerprint = hash('sha256', $plain);
                if (isset($seenLandingText[$fingerprint])) return false;
                $seenLandingText[$fingerprint] = true;
                return true;
            }));

            // Repeated portal cards can exist in legacy landing data. Render one
            // public card per destination while preserving distinct services.
            $seenLandingCtas = [];
            $blocks = array_values(array_filter($blocks, static function (array $block) use (&$seenLandingCtas): bool {
                $object = $block['object'] ?? null;
                if (($block['jenis_blok'] ?? '') !== 'objek' || ! is_array($object) || ($object['kode'] ?? '') !== 'tombol_cta') return true;
                $data = is_array($object['data'] ?? null) ? $object['data'] : [];
                $url = trim((string) ($data['url'] ?? ''));
                $label = mb_strtolower(trim((string) ($data['label'] ?? '')));
                if ($url === '' || $label === '') return true;
                $key = mb_strtolower(rtrim($url, '/')) . '|' . $label;
                if (isset($seenLandingCtas[$key])) return false;
                $seenLandingCtas[$key] = true;
                return true;
            }));

            // Program content belongs to its own page. The homepage only gets one
            // CTA, and only when the canonical program page is publicly available.
            $programPage = $this->db->table('halaman')
                ->where('slug', 'program-madrasah')->where('rezim', 'dinamis')
                ->where('status', 'publish')->where('is_mockup', 0)->where('deleted_at', null)
                ->get()->getRowArray();
            if (! $programPage) {
                // Do not publish an orphaned Program heading when its destination
                // page is still a seed/draft. The homepage CTA must never lead to
                // a page that the public router correctly returns as unavailable.
                $blocks = array_values(array_filter($blocks, static function (array $block): bool {
                    if (($block['jenis_blok'] ?? '') !== 'teks_kaya') return true;
                    $marker = json_decode((string) ($block['konfigurasi_override'] ?? ''), true) ?: [];
                    return ($marker['_seed_key'] ?? '') !== 'landing.program.heading';
                }));
            }
            if ($programPage) {
                $programCta = [
                    'jenis_blok' => 'objek',
                    'objek_id' => null,
                    'urutan' => 30,
                    'object' => [
                        'kode' => 'tombol_cta',
                        'data' => ['label' => 'Lihat Program Madrasah', 'url' => '/program-madrasah', 'teks_aksesibilitas' => 'Buka halaman Program Madrasah'],
                        'config' => ['gaya' => 'primary', 'buka_tab_baru' => false],
                    ],
                    'items' => [],
                ];
                $insertAt = count($blocks);
                foreach ($blocks as $index => $candidate) {
                    $marker = json_decode((string) ($candidate['konfigurasi_override'] ?? ''), true) ?: [];
                    if (($marker['_seed_key'] ?? '') === 'landing.program.heading') {
                        $insertAt = $index + 1;
                        break;
                    }
                }
                array_splice($blocks, $insertAt, 0, [$programCta]);
            }
            // Remove stale/manual statistic instances with no verified value.
            // A section title without any usable statistic cards is misleading.
            $hasPublicMadrasahStatistics = false;
            $blocks = array_values(array_filter($blocks, static function (array $block) use (&$hasPublicMadrasahStatistics): bool {
                $object = $block['object'] ?? null;
                if (($block['jenis_blok'] ?? '') !== 'objek' || ! is_array($object) || ($object['kode'] ?? '') !== 'statistik') return true;
                $datasetCode = (string) ($object['config']['dataset_kode'] ?? '');
                if ($datasetCode === 'sapa.overview') return true;
                $value = trim((string) ($object['data']['nilai'] ?? ''));
                $description = trim((string) ($object['data']['keterangan'] ?? ''));
                $valid = $value !== '' && $value !== '—'
                    && ! preg_match('/simulasi|dummy|placeholder|contoh/i', $description);
                if ($valid) $hasPublicMadrasahStatistics = true;
                return $valid;
            }));
            if (! $hasPublicMadrasahStatistics) {
                $blocks = array_values(array_filter($blocks, static function (array $block): bool {
                    if (($block['jenis_blok'] ?? '') !== 'teks_kaya') return true;
                    $marker = json_decode((string) ($block['konfigurasi_override'] ?? ''), true) ?: [];
                    if (($marker['_seed_key'] ?? '') === 'landing.statistics_heading') return false;
                    return ! preg_match('~<h[1-6]\\b[^>]*>\\s*Statistik\\s+Madrasah\\s*</h[1-6]>~iu', (string) ($block['konten'] ?? ''));
                }));
            }

            $statisticsHeadingRendered = false;
            foreach ($blocks as $blockIndex => &$landingBlock) {
                if (($landingBlock['jenis_blok'] ?? '') !== 'teks_kaya') continue;
                $marker = json_decode((string) ($landingBlock['konfigurasi_override'] ?? ''), true) ?: [];
                if (($marker['_seed_key'] ?? '') === 'landing.contact_heading'
                    || preg_match('~(?:Hubungi(?:\s+MTsN\s+4\s+Jombang)?|Informasi\s+Kontak)~iu', strip_tags((string) ($landingBlock['konten'] ?? '')))) {
                    $landingBlock['konten'] = '';
                    continue;
                }
                $landingBlock['konten'] = str_replace([
                    'Naskah ini merupakan konten simulasi yang dapat diperbarui melalui Page Editor.',
                    'Seluruh keterangan awal merupakan konten simulasi dan dapat diperbarui melalui CMS.',
                    'Seluruh keterangan awal merupakan konten simulasi.',
                    'Tautan awal ini perlu diverifikasi sebelum publikasi.',
                ], '', (string) ($landingBlock['konten'] ?? ''));
                $landingBlock['konten'] = preg_replace(
                    '~<p>Alamat:\s*\[SIMULASI.*?</p>~isu',
                    '',
                    $landingBlock['konten']
                ) ?? $landingBlock['konten'];

                // Keep the first Statistik Madrasah heading; remove repeated copies but retain any distinct paragraph content.
                if (preg_match('~<h[1-6]\\b[^>]*>\\s*Statistik\\s+Madrasah\\s*</h[1-6]>~iu', $landingBlock['konten'])) {
                    if ($statisticsHeadingRendered) {
                        $landingBlock['konten'] = preg_replace(
                            '~<h[1-6]\\b[^>]*>\\s*Statistik\\s+Madrasah\\s*</h[1-6]>~iu',
                            '',
                            $landingBlock['konten']
                        ) ?? $landingBlock['konten'];
                    } else {
                        $statisticsHeadingRendered = true;
                    }
                }
                $landingBlock['konten'] = trim($landingBlock['konten']);
            }
            unset($landingBlock);
            $blocks = array_values(array_filter($blocks, static function (array $block): bool {
                return ($block['jenis_blok'] ?? '') !== 'teks_kaya'
                    || trim(strip_tags((string) ($block['konten'] ?? ''))) !== '';
            }));
        }
        if (($page['rezim'] ?? '') === 'landing' && ! $preview) {
            // The canonical homepage shell is production content; the legacy
            // is_mockup flag describes seeded starter blocks, not the shell.
            $page['is_mockup'] = 0;
        }
        $landingHero = null;
        if (($page['rezim'] ?? '') === 'landing') {
            $settings = service('settings');
            $slides = \App\Libraries\LandingHeroSlides::decode($settings->get('Ppid.landing_hero_slides') ?? null);
            $background = trim((string) ($settings->get('Ppid.landing_hero_background') ?? ''));
            if (!preg_match('~^/media/[1-9][0-9]*$~D', $background)) $background = '';
            $autoplay = (int) ($settings->get('Ppid.landing_hero_autoplay') ?? 7);
            $heroSapa = null;
            $bodyBlocks = [];
            $sapaPanelSeen = false;
            foreach ($blocks as $block) {
                $object = $block['object'] ?? null;
                $isSapaPanel = is_array($object)
                    && ($object['kode'] ?? '') === 'statistik'
                    && (($object['config']['dataset_kode'] ?? '') === 'sapa.overview');
                if ($isSapaPanel) {
                    if (! $sapaPanelSeen) {
                        $heroSapa = $block;
                        $sapaPanelSeen = true;
                    }
                    continue;
                }
                $bodyBlocks[] = $block;
            }
            $sapaContent = $heroSapa ? view('public/page', ['page' => $page, 'blocks' => [$heroSapa]]) : '';
            $landingHero = view('public/landing_hero', [
                'slides' => $slides, 'background' => $background,
                'autoplay' => $autoplay, 'sapaContent' => $sapaContent,
                'isMockup' => $preview && !empty($page['is_mockup']),
            ]);
            $blocks = $bodyBlocks;
        }
        $hasMockupObject = false;
        $embedOrigins = [];
        foreach ($blocks as $block) {
            if (! empty($block['object']['is_mockup'])) $hasMockupObject = true;
            if (! empty($block['embed_origin'])) $embedOrigins[] = $block['embed_origin'];
        }
        if (! $preview && ($page['rezim'] ?? '') !== 'landing' && ($page['status'] ?? '') === 'publish' && ! $hasMockupObject) {
            // Legacy seeded pages can contain verified operator copy while the
            // old mockup flag remains set. The public renderer has already
            // removed explicit placeholders; do not hide the real page.
            $page['is_mockup'] = 0;
        }
        $page['has_mockup_content'] = $hasMockupObject;
        $page['embed_frame_origins'] = array_values(array_unique($embedOrigins));

        $content = view('public/page', [
            'page' => $page,
            'blocks' => $blocks,
        ]);
        if (($page['rezim'] ?? '') === 'landing') {
            $content .= view('public/landing_contact', [
                'address' => service('settings')->get('Ppid.alamat') ?? '',
                'email' => service('settings')->get('Ppid.email') ?? '',
                'phone' => service('settings')->get('Ppid.telepon') ?? '',
            ]);
        }

        return view('public/layout', [
            'page' => $page,
            'content' => $content,
            'hasPageContent' => $blocks !== [],
            'landingHero' => $landingHero,
            'navigation' => $this->navigation(),
            'preview' => $preview,
            // Landing is a curated presentation variant; content still comes from the shared block renderer.
            'template' => ($page['rezim'] ?? 'dinamis') === 'landing'
                ? 'landing'
                : (in_array(($page['template'] ?? 'default'), ['article', 'wide'], true) ? $page['template'] : 'default'),
        ]);
    }
}
