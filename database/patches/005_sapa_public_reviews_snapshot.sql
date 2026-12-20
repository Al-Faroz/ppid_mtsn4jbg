-- PPID CMS v3.2 — cached public SAPA reviews.
-- Safe to execute repeatedly; does not alter existing metrics or sync logs.
CREATE TABLE IF NOT EXISTS sapa_ulasan (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    sumber_urut BIGINT UNSIGNED NOT NULL,
    nama VARCHAR(120) NOT NULL,
    layanan VARCHAR(255) NOT NULL,
    bintang TINYINT UNSIGNED NOT NULL,
    komentar TEXT NULL,
    waktu_label VARCHAR(80) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sapa_ulasan_sumber_urut (sumber_urut),
    KEY idx_sapa_ulasan_urut (sumber_urut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
