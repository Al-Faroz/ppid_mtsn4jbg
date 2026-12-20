-- PPID CMS v3.1 — retire legacy page-object and category/content-type taxonomy
-- RUN ONCE after a verified full database backup.
-- WARNING: MySQL/MariaDB DDL implicitly commits. This patch is NOT atomic;
-- a failure after an ALTER/DROP may leave a partially upgraded schema.
-- Use scripts/db-upgrade-v3.1.ps1 and follow the documented restore procedure.
-- This migration preserves legacy page-object placements by moving them into
-- halaman_blok, and preserves category labels as plain item descriptions before
-- removing the obsolete category relation. It does not touch users/auth/settings.


-- Migrate any remaining legacy object placements into the single block mechanism.
INSERT INTO halaman_blok
    (halaman_id, jenis_blok, objek_id, konfigurasi_override, urutan, aktif, created_at, updated_at)
SELECT
    old.halaman_id,
    'objek',
    old.objek_id,
    old.konfigurasi_override,
    old.urutan,
    old.aktif,
    COALESCE(old.created_at, NOW()),
    COALESCE(old.updated_at, NOW())
FROM halaman_objek AS old
WHERE NOT EXISTS (
    SELECT 1
    FROM halaman_blok AS current_block
    WHERE current_block.halaman_id = old.halaman_id
      AND current_block.objek_id = old.objek_id
      AND current_block.jenis_blok = 'objek'
      AND current_block.deleted_at IS NULL
);

-- Preserve any legacy category label in the item summary before dropping its FK.
UPDATE item_konten AS item
LEFT JOIN kategori_data AS category ON category.id = item.kategori_id
SET item.ringkasan = CONCAT(
    '[Kategori arsip: ',
    COALESCE(category.nama, 'kategori tidak ditemukan'),
    '] ',
    COALESCE(item.ringkasan, '')
)
WHERE item.kategori_id IS NOT NULL;

-- Remove page type metadata; page rendering is driven by page blocks.
ALTER TABLE halaman
    DROP FOREIGN KEY fk_halaman_jenis_konten,
    DROP COLUMN jenis_konten_id;

-- Remove legacy category relation from content items.
ALTER TABLE item_konten
    DROP FOREIGN KEY fk_item_kategori,
    DROP COLUMN kategori_id;

-- Drop the superseded mechanisms after data has been migrated.
DROP TABLE halaman_objek;
DROP TABLE jenis_konten;
DROP TABLE kategori_data;

