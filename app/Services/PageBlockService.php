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
     * Landing pages deliberately receive no page block.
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

            if ($regime === 'dinamis') {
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
        $this->assertDynamicPage($pageId);
        $builder = $this->db->table('halaman_blok')
            ->where('halaman_id', $pageId)
            ->orderBy('urutan', 'ASC')
            ->orderBy('id', 'ASC');

        if (! $includeDeleted) {
            $builder->where('deleted_at', null);
        }

        return $builder->get()->getResultArray();
    }

    public function createRichText(int $pageId, string $html = ''): int
    {
        $this->assertDynamicPage($pageId);
        $now = date('Y-m-d H:i:s');
        $nextOrder = $this->nextOrder($pageId);

        $this->db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'teks_kaya',
            'objek_id' => null,
            'konten' => $this->sanitizeRichText($html),
            'konfigurasi_override' => null,
            'urutan' => $nextOrder,
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) $this->db->insertID();
    }

    public function updateRichText(int $pageId, int $blockId, string $html): void
    {
        $this->assertDynamicPage($pageId);
        $block = $this->db->table('halaman_blok')
            ->where(['id' => $blockId, 'halaman_id' => $pageId, 'jenis_blok' => 'teks_kaya'])
            ->where('deleted_at', null)->get()->getRowArray();

        if (! $block) {
            throw new RuntimeException('Blok Teks Kaya tidak ditemukan pada halaman ini.');
        }

        $this->db->table('halaman_blok')->where('id', $blockId)->where('halaman_id', $pageId)->update([
            'konten' => $this->sanitizeRichText($html),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function attachObject(int $pageId, int $objectId, ?string $override = null): int
    {
        $this->assertDynamicPage($pageId);
        $object = $this->db->table('objek o')
            ->select('o.id, o.aktif, jo.kode')
            ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
            ->where('o.id', $objectId)
            ->where('o.deleted_at', null)
            ->get()->getRowArray();

        if (! $object || (int) $object['aktif'] !== 1 || ! in_array($object['kode'], self::OBJECT_TYPES, true)) {
            throw new RuntimeException('Objek tidak aktif atau bukan jenis Objek CMS v3.0.');
        }

        if ($override !== null && json_decode($override, true) === null && trim($override) !== 'null') {
            throw new RuntimeException('Konfigurasi override harus berupa JSON valid.');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'objek',
            'objek_id' => $objectId,
            'konten' => null,
            'konfigurasi_override' => $override,
            'urutan' => $this->nextOrder($pageId),
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return (int) $this->db->insertID();
    }

    /** Reorder all active blocks; IDs must belong to the requested page exactly once. */
    public function reorder(int $pageId, array $orderedBlockIds): void
    {
        $this->assertDynamicPage($pageId);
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
        $this->assertDynamicPage($pageId);
        $block = $this->db->table('halaman_blok')
            ->where(['id' => $blockId, 'halaman_id' => $pageId])
            ->where('deleted_at IS NOT NULL', null, false)
            ->get()->getRowArray();

        if (! $block) {
            throw new RuntimeException('Blok terhapus tidak ditemukan pada halaman ini.');
        }

        if ($block['jenis_blok'] === 'objek') {
            $object = $this->db->table('objek o')
                ->select('o.id, o.aktif, jo.kode')
                ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
                ->where('o.id', $block['objek_id'])
                ->where('o.deleted_at', null)
                ->get()->getRowArray();

            if (! $object || (int) $object['aktif'] !== 1 || ! in_array($object['kode'], self::OBJECT_TYPES, true)) {
                throw new RuntimeException('Objek tidak lagi tersedia untuk dipulihkan.');
            }
        }

        $this->updateOwnedBlock($pageId, $blockId, [
            'deleted_at' => null,
            'aktif' => 1,
            'updated_at' => date('Y-m-d H:i:s'),
        ], true);
    }

    private function assertDynamicPage(int $pageId): void
    {
        $page = $this->db->table('halaman')->select('id')
            ->where('id', $pageId)->where('rezim', 'dinamis')->where('deleted_at', null)
            ->get()->getRowArray();

        if (! $page) {
            throw new RuntimeException('Halaman dinamis tidak ditemukan.');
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
        $this->assertDynamicPage($pageId);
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

    private function sanitizeRichText(string $html): string
    {
        $config = HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,h2,h3,h4,ul,ol,li,blockquote,a[href|title],hr');
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);

        return (new HTMLPurifier($config))->purify($html);
    }
}
