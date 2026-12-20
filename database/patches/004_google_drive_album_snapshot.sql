-- PPID CMS v3.2 — align existing databases with Google Drive album snapshot schema.
-- Safe to re-run: CREATE TABLE IF NOT EXISTS does not replace existing data.
-- Apply to the application database after taking a verified backup.
-- This patch does not alter users, authentication, settings, or existing content.

CREATE TABLE IF NOT EXISTS drive_album_file (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    source_key VARCHAR(50) NOT NULL,
    folder_id VARCHAR(200) NOT NULL,
    drive_file_id VARCHAR(200) NOT NULL,
    nama_file VARCHAR(255) NOT NULL,
    mime_type VARCHAR(100) NOT NULL,
    modified_time DATETIME NULL,
    ukuran_bytes BIGINT UNSIGNED NULL,
    deskripsi TEXT NULL,
    public_readable TINYINT(1) NOT NULL DEFAULT 0,
    thumbnail_url VARCHAR(2000) NULL,
    web_view_url VARCHAR(2000) NULL,
    available TINYINT(1) NOT NULL DEFAULT 1,
    synced_at DATETIME NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_drive_album_source_file (source_key, drive_file_id),
    KEY idx_drive_album_public (source_key, available, public_readable),
    KEY idx_drive_album_folder (folder_id, available)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS drive_album_sync_log (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    source_key VARCHAR(50) NOT NULL,
    pemicu ENUM('manual','otomatis') NOT NULL DEFAULT 'manual',
    status ENUM('sukses','gagal') NOT NULL,
    jumlah_file INT UNSIGNED NOT NULL DEFAULT 0,
    pesan VARCHAR(500) NULL,
    durasi_ms INT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_drive_album_sync_source_created (source_key, created_at),
    KEY idx_drive_album_sync_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
