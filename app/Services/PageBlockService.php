<?php

namespace App\Services;

use App\Libraries\AuditLogger;
use CodeIgniter\Database\BaseConnection;
use HTMLPurifier;
use HTMLPurifier_Config;
use RuntimeException;
use Throwable;

class PageBlockService
{
    private const OBJECT_TYPES = [
        'tombol_cta',
        'datatable',
        'grafik',
        'statistik',
        'kalender',
        'album_foto_drive',
        'embed_internal',
    ];

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /**
     * Create page metadata and its initial native Rich Text block atomically.
     * Every page regime receives the same initial native Rich Text block.
     */
    public function createPage(array $pageData): int
    {
        $regime = $pageData['rezim'] ?? 'dinamis';
        if (! in_array($regime, ['dinamis', 'landing'], true)) {
            throw new RuntimeException('Rezim halaman tidak valid.');
        }

        $this->db->transBegin();

        try {
            $this->db->table('halaman')->insert($pageData);
            $pageId = (int) $this->db->insertID();

            if ($pageId < 1) {
                throw new RuntimeException('Halaman gagal dibuat.');
            }

            {
                $now = date('Y-m-d H:i:s');
                $this->db->table('halaman_blok')->insert([
                    'halaman_id' => $pageId,
                    'jenis_blok' => 'teks_kaya',
                    'objek_id' => null,
                    'konten' => '',
                    'konfigurasi_override' => null,
                    'urutan' => 1,
                    'aktif' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            (new AuditLogger($this->db))->record('buat', 'halaman', $pageId, 'Membuat Halaman');
            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Transaksi pembuatan Halaman gagal.');
            }

            $this->db->transCommit();
            return $pageId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    /** @return array<int, array<string, mixed>> */
    public function listForPage(int $pageId, bool $includeDeleted = false): array
    {
        $this->assertEditablePage($pageId);
        $builder = $this->db->table('halaman_blok')
            ->select('halaman_blok.*, o.nama AS objek_nama, jo.nama AS jenis_objek_nama, jo.aktif AS jenis_objek_aktif')
            ->join('objek o', 'o.id = halaman_blok.objek_id', 'left')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id', 'left')
            ->where('halaman_id', $pageId)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC');

        if (! $includeDeleted) {
            $builder->where('halaman_blok.deleted_at', null);
        }

        return $builder->get()->getResultArray();
    }

    public function createRichText(int $pageId, string $html = ''): int
    {
        $safeHtml = $this->sanitizeRichText($html);
        $mediaIds = $this->inlineMediaIds($safeHtml);

        $this->db->transBegin();
        try {
            $this->assertEditablePage($pageId);
            $this->lockEditablePage($pageId);

            // Match updateRichText and MediaController::delete lock ordering.
            $this->lockInlineMediaFiles($mediaIds);

            $now = date('Y-m-d H:i:s');
            $this->db->table('halaman_blok')->insert([
                'halaman_id' => $pageId,
                'jenis_blok' => 'teks_kaya',
                'objek_id' => null,
                'konten' => $safeHtml,
                'konfigurasi_override' => null,
                'urutan' => $this->nextOrder($pageId),
                'aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $blockId = (int) $this->db->insertID();
            if ($blockId < 1) throw new RuntimeException('Blok Teks Kaya gagal dibuat.');

            foreach ($mediaIds as $mediaId) {
                $this->db->table('halaman_blok_media')->insert([
                    'halaman_blok_id' => $blockId,
                    'file_id' => $mediaId,
                    'created_at' => $now,
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Penyimpanan blok Teks Kaya dan referensi media gagal.');
            }
            $this->db->transCommit();
            return $blockId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function updateRichText(int $pageId, int $blockId, string $html): void
    {
        $safeHtml = $this->sanitizeRichText($html);
        $mediaIds = $this->inlineMediaIds($safeHtml);

        $this->db->transBegin();
        try {
            $this->assertEditablePage($pageId);
            $this->lockEditablePage($pageId);
            $block = $this->db->query(
                'SELECT id FROM halaman_blok
                 WHERE id = ? AND halaman_id = ? AND jenis_blok = ? AND deleted_at IS NULL
                 FOR UPDATE',
                [$blockId, $pageId, 'teks_kaya']
            )->getRowArray();
            if (! $block) {
                throw new RuntimeException('Blok Teks Kaya tidak ditemukan pada halaman ini.');
            }

            // Lock every referenced Media Library row before writing the
            // junction rows. Media deletion takes the same file-row lock first.
            if ($mediaIds !== []) {
                $placeholders = implode(',', array_fill(0, count($mediaIds), '?'));
                $mimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                $mimePlaceholders = implode(',', array_fill(0, count($mimeTypes), '?'));
                $lockedFiles = $this->db->query(
                    'SELECT id FROM file
                     WHERE id IN (' . $placeholders . ')
                       AND jenis = ? AND deleted_at IS NULL
                       AND path_lokal IS NOT NULL
                       AND mime_type IN (' . $mimePlaceholders . ')
                     ORDER BY id ASC FOR UPDATE',
                    array_merge($mediaIds, ['lokal'], $mimeTypes)
                )->getResultArray();
                $lockedIds = array_map('intval', array_column($lockedFiles, 'id'));
                if ($lockedIds !== $mediaIds) {
                    throw new RuntimeException('Satu atau lebih gambar Media Library sudah tidak tersedia. Periksa kembali gambar sebelum menyimpan.');
                }
            }

            $this->db->table('halaman_blok')->where('id', $blockId)->where('halaman_id', $pageId)->update([
                'konten' => $safeHtml,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $this->db->table('halaman_blok_media')->where('halaman_blok_id', $blockId)->delete();
            foreach ($mediaIds as $mediaId) {
                $this->db->table('halaman_blok_media')->insert([
                    'halaman_blok_id' => $blockId,
                    'file_id' => $mediaId,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Penyimpanan Teks Kaya dan referensi media gagal.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function attachObject(int $pageId, int $objectId, ?string $override = null): int
    {
        $this->assertEditablePage($pageId);

        if ($override !== null && json_decode($override, true) === null && trim($override) !== 'null') {
            throw new RuntimeException('Konfigurasi override harus berupa JSON valid.');
        }

        $this->db->transBegin();
        try {
            // Serialize attachment against page soft-deletion. If deletion wins,
            // this locking read observes deleted_at and rejects the new block.
            $this->lockEditablePage($pageId);

            // Match ObjekController::delete() lock order to serialize attach/delete.
            $candidate = $this->db->table('objek')->select('jenis_objek_id')
                ->where('id', $objectId)->where('deleted_at', null)->get()->getRowArray();
            if (! $candidate) {
                throw new RuntimeException('Objek tidak aktif atau bukan jenis Objek CMS yang didukung.');
            }

            // Match object create/update/restore lock order: type first, object second.
            $type = $this->db->query(
                'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE',
                [(int) $candidate['jenis_objek_id']]
            )->getRowArray();
            $object = $this->db->query(
                'SELECT id, aktif FROM objek WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                [$objectId]
            )->getRowArray();

            if (! $object || ! $type || (int) $object['aktif'] !== 1
                || (int) $type['aktif'] !== 1 || ! in_array($type['kode'], self::OBJECT_TYPES, true)) {
                throw new RuntimeException('Objek tidak aktif atau bukan jenis Objek CMS yang didukung.');
            }

            $now = date('Y-m-d H:i:s');
            $this->db->table('halaman_blok')->insert([
                'halaman_id' => $pageId,
                'jenis_blok' => 'objek',
                'konten' => null,
                'objek_id' => $objectId,
                'konfigurasi_override' => $override,
                'urutan' => $this->nextOrder($pageId),
                'aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $blockId = (int) $this->db->insertID();

            if ($blockId < 1 || $this->db->transStatus() === false) {
                throw new RuntimeException('Referensi Objek gagal ditambahkan ke Halaman.');
            }

            $this->db->transCommit();
            return $blockId;
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    /** Reorder all active blocks; IDs must belong to the requested page exactly once. */
    public function reorder(int $pageId, array $orderedBlockIds): void
    {
        $this->assertEditablePage($pageId);
        $current = array_map('intval', array_column(
            $this->db->table('halaman_blok')->select('id')
                ->where('halaman_id', $pageId)->where('deleted_at', null)
                ->get()->getResultArray(),
            'id'
        ));
        $submitted = array_map('intval', $orderedBlockIds);

        if (count($submitted) !== count(array_unique($submitted))
            || count($submitted) !== count($current)
            || array_diff($current, $submitted) !== []
            || array_diff($submitted, $current) !== []) {
            throw new RuntimeException('Susunan blok tidak sesuai dengan blok aktif pada halaman.');
        }

        $this->db->transBegin();
        try {
            foreach ($submitted as $index => $blockId) {
                $this->db->table('halaman_blok')->where('id', $blockId)->where('halaman_id', $pageId)
                    ->update(['urutan' => $index + 1, 'updated_at' => date('Y-m-d H:i:s')]);
            }
            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Urutan blok gagal disimpan.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    public function setActive(int $pageId, int $blockId, bool $active): void
    {
        $this->updateOwnedBlock($pageId, $blockId, [
            'aktif' => $active ? 1 : 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function softDelete(int $pageId, int $blockId): void
    {
        $now = date('Y-m-d H:i:s');
        $this->updateOwnedBlock($pageId, $blockId, [
            'aktif' => 0,
            'deleted_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function restore(int $pageId, int $blockId): void
    {
        $this->db->transBegin();
        try {
            $this->assertEditablePage($pageId);
            $this->lockEditablePage($pageId);

            // Lock order: page -> object type -> object -> block.
            $candidate = $this->db->table('halaman_blok')
                ->select('objek_id,jenis_blok')
                ->where(['id' => $blockId, 'halaman_id' => $pageId])
                ->where('deleted_at IS NOT NULL', null, false)
                ->get()->getRowArray();

            if (! $candidate) {
                throw new RuntimeException('Blok terhapus tidak ditemukan pada halaman ini.');
            }

            if ($candidate['jenis_blok'] === 'objek') {
                $objectCandidate = $this->db->table('objek')->select('jenis_objek_id')
                    ->where('id', (int) $candidate['objek_id'])
                    ->where('deleted_at', null)
                    ->get()->getRowArray();
                if (! $objectCandidate) {
                    throw new RuntimeException('Objek tidak lagi tersedia untuk dipulihkan.');
                }

                $type = $this->db->query(
                    'SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE',
                    [(int) $objectCandidate['jenis_objek_id']]
                )->getRowArray();
                $object = $this->db->query(
                    'SELECT id, aktif FROM objek WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
                    [(int) $candidate['objek_id']]
                )->getRowArray();

                if (! $object || ! $type || (int) $object['aktif'] !== 1
                    || (int) $type['aktif'] !== 1 || ! in_array($type['kode'], self::OBJECT_TYPES, true)) {
                    throw new RuntimeException('Objek atau jenis Objek tidak lagi aktif untuk dipulihkan.');
                }
            }

            $block = $this->db->query(
                'SELECT id,konten FROM halaman_blok
                 WHERE id = ? AND halaman_id = ? AND deleted_at IS NOT NULL
                 FOR UPDATE',
                [$blockId, $pageId]
            )->getRowArray();
            if (! $block) {
                throw new RuntimeException('Blok sudah berubah atau tidak dapat dipulihkan.');
            }
            if ($candidate['jenis_blok'] === 'teks_kaya') {
                $this->lockInlineMediaFiles($this->inlineMediaIds((string) ($block['konten'] ?? '')));
            }

            $this->db->table('halaman_blok')->where('id', $blockId)->where('halaman_id', $pageId)->update([
                'deleted_at' => null,
                'aktif' => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            if ($this->db->transStatus() === false) {
                throw new RuntimeException('Pemulihan blok gagal disimpan.');
            }
            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    private function lockEditablePage(int $pageId): void
    {
        $page = $this->db->query(
            'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
            [$pageId]
        )->getRowArray();

        if (! $page) {
            throw new RuntimeException('Halaman tidak ditemukan atau telah dihapus.');
        }
    }

    private function assertEditablePage(int $pageId): void
    {
        $page = $this->db->table('halaman')->select('id')
            ->where('id', $pageId)->where('deleted_at', null)
            ->get()->getRowArray();

        if (! $page) {
            throw new RuntimeException('Halaman tidak ditemukan atau telah dihapus.');
        }
    }

    private function nextOrder(int $pageId): int
    {
        $row = $this->db->table('halaman_blok')->selectMax('urutan')
            ->where('halaman_id', $pageId)->where('deleted_at', null)
            ->get()->getRowArray();

        return ((int) ($row['urutan'] ?? 0)) + 1;
    }

    private function updateOwnedBlock(int $pageId, int $blockId, array $data, bool $includeDeleted = false): void
    {
        $this->assertEditablePage($pageId);
        $builder = $this->db->table('halaman_blok')
            ->where(['id' => $blockId, 'halaman_id' => $pageId]);
        if (! $includeDeleted) {
            $builder->where('deleted_at', null);
        }
        $exists = (clone $builder)->countAllResults() > 0;
        if (! $exists) {
            throw new RuntimeException('Blok tidak ditemukan pada halaman ini.');
        }
        $builder->update($data);
    }

    /**
     * Sanitize stored Rich Text again at the rendering boundary. This protects
     * public output from legacy rows or writes that bypassed the editor service.
     */
    public function sanitizeRichTextForOutput(string $html): string
    {
        return $this->sanitizeRichText($html);
    }

    private function sanitizeRichText(string $html): string
    {
        $html = $this->normalizeInlineImages($html);
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p[align],br,strong,b,em,i,u,h2[align],h3[align],h4[align],ul,ol,li,blockquote,a[href|title],hr,table[summary],caption,thead,tbody,tfoot,tr,th[colspan|rowspan|scope],td[colspan|rowspan],colgroup,col[span|width],figure[class],figcaption,img[src|alt|title|width|height]');
        $config->set('HTML.DefinitionID', 'ppid-rich-text-html5');
        $config->set('HTML.DefinitionRev', 1);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $definition = $config->maybeGetRawHTMLDefinition();
        if ($definition) {
            if (! isset($definition->info['figure'])) {
                $definition->addElement('figure', 'Block', 'Flow', 'Common');
            }
            if (! isset($definition->info['figcaption'])) {
                $definition->addElement('figcaption', 'Block', 'Flow', 'Common');
            }
        }

        return (new HTMLPurifier($config))->purify($html);
    }

    /**
     * Only Media Library records may be embedded. Arbitrary remote/data URLs are
     * removed before HTMLPurifier sees the fragment.
     */
    private function normalizeInlineImages(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }
        if (! class_exists(\DOMDocument::class)) {
            return preg_replace('~<img\\b[^>]*>~i', '', $html) ?? '';
        }

        $previous = libxml_use_internal_errors(true);
        try {
            $document = new \DOMDocument('1.0', 'UTF-8');
            $loaded = $document->loadHTML('<?xml encoding="UTF-8"><div id="ppid-rich-root">' . $html . '</div>', LIBXML_HTML_NODEFDTD);
            if (! $loaded) {
                return '';
            }

            $containers = $document->getElementsByTagName('div');
            $root = $containers->item(0);
            if (! $root) {
                return '';
            }

            foreach (['p', 'h2', 'h3', 'h4'] as $tag) {
                foreach ($root->getElementsByTagName($tag) as $block) {
                    $alignment = strtolower($block->getAttribute('align'));
                    if (! in_array($alignment, ['left', 'center', 'right', 'justify'], true)) {
                        $block->removeAttribute('align');
                    } else {
                        $block->setAttribute('align', $alignment);
                    }
                }
            }

            // Enforce the editor's link policy on the server as well; client-side
            // validation alone can be bypassed with a crafted POST request.
            foreach ($root->getElementsByTagName('a') as $anchor) {
                $href = trim($anchor->getAttribute('href'));
                if ($href !== '' && ! preg_match('~^(?:https?://|mailto:|/(?![/\\\\])|#)~i', $href)) {
                    $anchor->removeAttribute('href');
                } elseif ($href !== '') {
                    $anchor->setAttribute('href', $href);
                }
            }

            $images = [];
            foreach ($root->getElementsByTagName('img') as $image) {
                $images[] = $image;
            }

            foreach ($images as $image) {
                $mediaId = filter_var($image->getAttribute('data-media-id'), FILTER_VALIDATE_INT);
                if ($mediaId === false || $mediaId < 1) {
                    $path = parse_url($image->getAttribute('src'), PHP_URL_PATH);
                    if (is_string($path) && preg_match('~/media/([1-9][0-9]*)$~', $path, $matches)) {
                        $mediaId = (int) $matches[1];
                    }
                }

                $media = $mediaId !== false && $mediaId > 0
                    ? $this->db->table('file')->select('id,mime_type,lebar,tinggi')
                        ->where('id', (int) $mediaId)->where('jenis', 'lokal')
                        ->where('deleted_at', null)->get()->getRowArray()
                    : null;

                if (! $media || ! in_array($media['mime_type'], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], true)) {
                    $image->parentNode?->removeChild($image);
                    continue;
                }

                $image->setAttribute('src', site_url('media/' . (int) $media['id']));
                $width = filter_var($image->getAttribute('width'), FILTER_VALIDATE_INT);
                if ($width === false || $width < 1 || $width > 1080) {
                    $width = min(1080, max(1, (int) ($media['lebar'] ?? 1080)));
                }
                $image->setAttribute('width', (string) $width);
                $image->removeAttribute('height');
                $figure = $image->parentNode;
                if ($figure instanceof \DOMElement && strtolower($figure->tagName) === 'figure') {
                    $classes = preg_split('/\\s+/', trim((string) $figure->getAttribute('class'))) ?: [];
                    $alignment = 'center';
                    $flow = '';
                    foreach ($classes as $class) {
                        if (in_array($class, ['align-left', 'align-center', 'align-right'], true)) {
                            $alignment = substr($class, 6);
                        } elseif (in_array($class, ['wrap-left', 'wrap-right', 'shape-left', 'shape-right'], true)) {
                            $flow = $class;
                        }
                    }
                    $figure->setAttribute('class', 'align-' . $alignment . ($flow !== '' ? ' ' . $flow : ''));
                }
                $image->removeAttribute('style');
                $image->removeAttribute('onerror');
                $image->removeAttribute('onclick');
            }

            $fragment = '';
            foreach ($root->childNodes as $child) {
                $fragment .= $document->saveHTML($child);
            }
            return $fragment;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    /** @return list<int> One entry per image occurrence, including repeated use. */
    /** Lock all active local image rows referenced by rich text content. */
    private function lockInlineMediaFiles(array $mediaIds): void
    {
        $mediaIds = array_values(array_unique(array_map('intval', $mediaIds)));
        sort($mediaIds);
        if ($mediaIds === []) return;

        $placeholders = implode(',', array_fill(0, count($mediaIds), '?'));
        $mimeTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $mimePlaceholders = implode(',', array_fill(0, count($mimeTypes), '?'));
        $lockedFiles = $this->db->query(
            'SELECT id FROM file
             WHERE id IN (' . $placeholders . ')
               AND jenis = ? AND deleted_at IS NULL
               AND path_lokal IS NOT NULL
               AND mime_type IN (' . $mimePlaceholders . ')
             ORDER BY id ASC FOR UPDATE',
            array_merge($mediaIds, ['lokal'], $mimeTypes)
        )->getResultArray();
        $lockedIds = array_map('intval', array_column($lockedFiles, 'id'));
        if ($lockedIds !== $mediaIds) {
            throw new RuntimeException('Satu atau lebih gambar Media Library sudah tidak tersedia. Periksa kembali gambar sebelum menyimpan.');
        }
    }

    private function inlineMediaIds(string $html): array
    {
        $ids = [];
        if (preg_match_all('~(?:https?://[^/]+)?(?:/[^/]+)*/media/([1-9][0-9]*)~', $html, $matches)) {
            foreach ($matches[1] as $id) {
                $ids[] = (int) $id;
            }
        }
        return $ids;
    }
}
