-- CMS PPID v3.0 — Tahap 4A
-- Patch 001: fondasi halaman dan blok.
-- Target: database aplikasi yang sudah ada. Backup wajib sebelum eksekusi.
-- DDL sengaja non-destruktif; dapat dijalankan ulang untuk CREATE TABLE IF NOT EXISTS.
-- Jalankan pada clone/test database terlebih dahulu. Jangan menjalankan pada ppid
-- sebelum backup terverifikasi dan persetujuan pelaksanaan diberikan.

ALTER TABLE halaman
    MODIFY jenis_konten_id INT UNSIGNED NULL;


CREATE TABLE IF NOT EXISTS halaman_blok (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_id INT UNSIGNED NOT NULL,
    jenis_blok VARCHAR(30) NOT NULL,
    objek_id INT UNSIGNED NULL,
    konten LONGTEXT NULL,
    konfigurasi_override LONGTEXT NULL,
    urutan INT UNSIGNED NOT NULL DEFAULT 1,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_halaman_blok_urutan (halaman_id, aktif, deleted_at, urutan, id),
    KEY idx_halaman_blok_objek (objek_id, halaman_id, deleted_at),
    CONSTRAINT fk_halaman_blok_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id) ON DELETE RESTRICT,
    CONSTRAINT fk_halaman_blok_objek FOREIGN KEY (objek_id) REFERENCES objek (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS halaman_blok_media (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_blok_id INT UNSIGNED NOT NULL,
    file_id INT UNSIGNED NOT NULL,
    created_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_halaman_blok_media_blok (halaman_blok_id),
    KEY idx_halaman_blok_media_file (file_id),
    CONSTRAINT fk_halaman_blok_media_blok FOREIGN KEY (halaman_blok_id) REFERENCES halaman_blok (id) ON DELETE CASCADE,
    CONSTRAINT fk_halaman_blok_media_file FOREIGN KEY (file_id) REFERENCES file (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

