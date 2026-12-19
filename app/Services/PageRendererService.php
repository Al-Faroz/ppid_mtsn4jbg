<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

class PageRendererService
{
    private const OBJECT_CODES = ['tombol_cta', 'datatable', 'grafik', 'statistik', 'kalender', 'album_foto_drive', 'embed_internal'];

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
        return $this->db->table('halaman')
            ->where('rezim', 'landing')->where('status', 'publish')
            ->where('deleted_at', null)->orderBy('id', 'ASC')
            ->get()->getRowArray() ?: null;
    }

    public function findPreviewPage(int $id): ?array
    {
        return $this->db->table('halaman')
            ->where('id', $id)->where('rezim', 'dinamis')->where('deleted_at', null)
            ->get()->getRowArray() ?: null;
    }

    public function blocksForPage(int $pageId): array
    {
        $blocks = $this->db->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('aktif', 1)->where('deleted_at', null)
            ->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray();

        $richTextSanitizer = new PageBlockService($this->db);
        foreach ($blocks as &$block) {
            if ($block['jenis_blok'] === 'teks_kaya') {
                $block['konten'] = $richTextSanitizer->sanitizeRichTextForOutput((string) ($block['konten'] ?? ''));
            }
            $block['object'] = null;
            $block['items'] = [];
            if ($block['jenis_blok'] !== 'objek' || empty($block['objek_id'])) continue;

            $object = $this->db->table('objek o')
                ->select('o.id,o.nama,o.data,o.konfigurasi,o.aktif,o.is_mockup,jo.kode,jo.nama AS jenis_nama')
                ->join('jenis_objek jo', 'jo.id=o.jenis_objek_id')
                ->where('o.id', (int) $block['objek_id'])
                ->where('o.aktif', 1)->where('o.deleted_at', null)
                ->whereIn('jo.kode', self::OBJECT_CODES)
                ->get()->getRowArray();
            if (!$object) continue;

            $object['data'] = json_decode((string) $object['data'], true) ?: [];
            $object['config'] = json_decode((string) ($object['konfigurasi'] ?? '{}'), true) ?: [];
            $override = json_decode((string) ($block['konfigurasi_override'] ?? 'null'), true);
            if (is_array($override)) $object['config'] = array_replace($object['config'], $override);
            $block['object'] = $object;

            if (in_array($object['kode'], ['datatable', 'kalender'], true)) {
                $query = $this->db->table('item_konten')
                    ->where('objek_id', (int) $object['id'])
                    ->where('status', 'publish')->where('deleted_at', null);
                if ($object['kode'] === 'kalender') {
                    $query->orderBy('tanggal', 'ASC')->orderBy('waktu_mulai', 'ASC');
                } else {
                    $query->orderBy('urutan', 'ASC')->orderBy('id', 'DESC');
                }
                $block['items'] = $query->get()->getResultArray();
            }
        }
        unset($block);

        return $blocks;
    }

    public function renderPage(array $page, bool $preview = false): string
    {
        return view('public/page', [
            'page' => $page,
            'blocks' => $this->blocksForPage((int) $page['id']),
            'preview' => $preview,
        ]);
    }
}
