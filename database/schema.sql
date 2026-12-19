-- PPID MTsN 4 Jombang
-- Master Dokumen: docs/12-skema-database.md
-- Compatible: MySQL 5.7+ / MariaDB 10.4+
-- JSON payloads intentionally use LONGTEXT.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS jenis_objek (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode VARCHAR(30) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    template_render VARCHAR(100) NOT NULL,
    skema_field LONGTEXT NULL,
    konfigurasi_default LONGTEXT NULL,
    kontainer TINYINT(1) NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_jenis_objek_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS jenis_konten (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode VARCHAR(30) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    template_render VARCHAR(100) NOT NULL,
    objek_diizinkan LONGTEXT NOT NULL,
    butuh_file TINYINT(1) NOT NULL DEFAULT 0,
    butuh_kategori TINYINT(1) NOT NULL DEFAULT 0,
    butuh_tahun TINYINT(1) NOT NULL DEFAULT 0,
    sumber_data VARCHAR(30) NOT NULL DEFAULT 'internal',
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_jenis_konten_kode (kode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS kategori_data (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kategori_data_slug (slug),
    KEY idx_kategori_data_aktif (aktif, deleted_at, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tahun (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    tahun SMALLINT UNSIGNED NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_tahun_tahun (tahun),
    KEY idx_tahun_aktif (aktif, deleted_at, tahun)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS file (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jenis ENUM('drive','lokal') NOT NULL,
    judul VARCHAR(200) NOT NULL,
    drive_file_id VARCHAR(100) NULL,
    drive_url VARCHAR(500) NULL,
    view_url VARCHAR(500) NULL,
    download_url VARCHAR(500) NULL,
    mime_type VARCHAR(100) NULL,
    path_lokal VARCHAR(255) NULL,
    lebar INT UNSIGNED NULL,
    tinggi INT UNSIGNED NULL,
    ukuran_byte INT UNSIGNED NULL,
    teks_alt VARCHAR(255) NULL,
    status_link ENUM('belum_dicek','ok','mati') NOT NULL DEFAULT 'belum_dicek',
    dicek_pada DATETIME NULL,
    dibuat_oleh INT UNSIGNED NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_file_jenis (jenis),
    KEY idx_file_status_link (status_link),
    KEY idx_file_deleted_at (deleted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS halaman (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode VARCHAR(10) NULL,
    judul VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL,
    jenis_konten_id INT UNSIGNED NULL,
    rezim ENUM('landing','dinamis') NOT NULL DEFAULT 'dinamis',
    template VARCHAR(50) NOT NULL DEFAULT 'default',
    ringkasan TEXT NULL,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    is_mockup TINYINT(1) NOT NULL DEFAULT 0,
    meta_title VARCHAR(200) NULL,
    meta_description VARCHAR(300) NULL,
    meta_keywords VARCHAR(300) NULL,
    og_file_id INT UNSIGNED NULL,
    canonical_url VARCHAR(255) NULL,
    robots VARCHAR(50) NULL,
    dibuat_oleh INT UNSIGNED NULL,
    diubah_oleh INT UNSIGNED NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_halaman_slug (slug),
    KEY idx_halaman_status_deleted (status, deleted_at),
    KEY idx_halaman_jenis_konten (jenis_konten_id),
    CONSTRAINT fk_halaman_jenis_konten FOREIGN KEY (jenis_konten_id) REFERENCES jenis_konten (id) ON DELETE RESTRICT,
    CONSTRAINT fk_halaman_og_file FOREIGN KEY (og_file_id) REFERENCES file (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS objek (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jenis_objek_id INT UNSIGNED NOT NULL,
    nama VARCHAR(150) NOT NULL,
    data LONGTEXT NOT NULL,
    konfigurasi LONGTEXT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    is_mockup TINYINT(1) NOT NULL DEFAULT 0,
    dibuat_oleh INT UNSIGNED NULL,
    diubah_oleh INT UNSIGNED NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_objek_jenis_aktif (jenis_objek_id, aktif, deleted_at),
    KEY idx_objek_deleted_at (deleted_at),
    CONSTRAINT fk_objek_jenis_objek FOREIGN KEY (jenis_objek_id) REFERENCES jenis_objek (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS halaman_objek (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_id INT UNSIGNED NOT NULL,
    objek_id INT UNSIGNED NOT NULL,
    urutan SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    konfigurasi_override LONGTEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_halaman_objek (halaman_id, objek_id),
    KEY idx_halaman_objek_urutan (halaman_id, urutan),
    CONSTRAINT fk_halaman_objek_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id) ON DELETE RESTRICT,
    CONSTRAINT fk_halaman_objek_objek FOREIGN KEY (objek_id) REFERENCES objek (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS item_konten (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    objek_id INT UNSIGNED NOT NULL,
    kategori_id INT UNSIGNED NULL,
    tahun_id INT UNSIGNED NULL,
    judul VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    ringkasan TEXT NULL,
    isi MEDIUMTEXT NULL,
    file_id INT UNSIGNED NULL,
    tanggal DATE NULL,
    waktu_mulai TIME NULL,
    tanggal_selesai DATE NULL,
    waktu_selesai TIME NULL,
    lokasi VARCHAR(255) NULL,
    dasar_pengecualian TEXT NULL,
    urutan INT NOT NULL DEFAULT 0,
    status ENUM('draft','publish') NOT NULL DEFAULT 'draft',
    dibuat_oleh INT UNSIGNED NULL,
    diubah_oleh INT UNSIGNED NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_item_konten_slug (slug),
    KEY idx_item_objek_status_deleted (objek_id, status, deleted_at),
    KEY idx_item_kategori (kategori_id),
    KEY idx_item_tahun (tahun_id),
    KEY idx_item_judul (judul),
    KEY idx_item_tanggal (tanggal),
    CONSTRAINT fk_item_objek FOREIGN KEY (objek_id) REFERENCES objek (id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_data (id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_tahun FOREIGN KEY (tahun_id) REFERENCES tahun (id) ON DELETE RESTRICT,
    CONSTRAINT fk_item_file FOREIGN KEY (file_id) REFERENCES file (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menu (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode VARCHAR(5) NULL,
    nama VARCHAR(100) NOT NULL,
    halaman_id INT UNSIGNED NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_menu_tampil (aktif, deleted_at, urutan),
    CONSTRAINT fk_menu_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sub_menu (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_id INT UNSIGNED NOT NULL,
    kode VARCHAR(5) NULL,
    nama VARCHAR(150) NOT NULL,
    halaman_id INT UNSIGNED NOT NULL,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_sub_menu_parent (menu_id, aktif, deleted_at, urutan),
    KEY idx_sub_menu_halaman (halaman_id),
    CONSTRAINT fk_sub_menu_menu FOREIGN KEY (menu_id) REFERENCES menu (id) ON DELETE RESTRICT,
    CONSTRAINT fk_sub_menu_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS struktur_organisasi (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    parent_id INT UNSIGNED NULL,
    jabatan VARCHAR(150) NOT NULL,
    nama VARCHAR(150) NOT NULL,
    urutan INT NOT NULL DEFAULT 0,
    foto_file_id INT UNSIGNED NULL,
    tampil_profil TINYINT(1) NOT NULL DEFAULT 0,
    ringkasan_profil TEXT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    is_mockup TINYINT(1) NOT NULL DEFAULT 0,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    KEY idx_struktur_parent_urutan (parent_id, urutan),
    KEY idx_struktur_aktif (aktif, deleted_at),
    CONSTRAINT fk_struktur_parent FOREIGN KEY (parent_id) REFERENCES struktur_organisasi (id) ON DELETE RESTRICT,
    CONSTRAINT fk_struktur_file FOREIGN KEY (foto_file_id) REFERENCES file (id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS redirect (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    dari_path VARCHAR(255) NOT NULL,
    ke_path VARCHAR(255) NOT NULL,
    kode_http SMALLINT UNSIGNED NOT NULL DEFAULT 301,
    created_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_redirect_dari_path (dari_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS indeks_pencarian (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    tipe ENUM('halaman','item','wp') NOT NULL,
    entitas_id INT UNSIGNED NOT NULL,
    judul VARCHAR(255) NOT NULL,
    ringkasan TEXT NULL,
    isi MEDIUMTEXT NULL,
    url_path VARCHAR(255) NOT NULL,
    tanggal DATETIME NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_indeks_tipe_entitas (tipe, entitas_id),
    KEY idx_indeks_aktif_tanggal (aktif, tanggal),
    KEY idx_indeks_judul (judul)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS log_audit (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NULL,
    username VARCHAR(100) NOT NULL,
    aksi VARCHAR(30) NOT NULL,
    entitas VARCHAR(50) NOT NULL,
    entitas_id INT UNSIGNED NULL,
    ringkasan VARCHAR(255) NOT NULL,
    ip VARCHAR(45) NULL,
    user_agent VARCHAR(255) NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_log_audit_created (created_at),
    KEY idx_log_audit_user (user_id),
    KEY idx_log_audit_entitas (entitas, entitas_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_cache_post (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    wp_id INT UNSIGNED NOT NULL,
    judul VARCHAR(255) NOT NULL,
    ringkasan TEXT NULL,
    tautan VARCHAR(500) NOT NULL,
    tanggal_terbit DATETIME NULL,
    gambar_url_asli VARCHAR(500) NULL,
    gambar_path_lokal VARCHAR(255) NULL,
    diambil_pada DATETIME NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_wp_cache_post_wp_id (wp_id),
    KEY idx_wp_cache_tanggal (tanggal_terbit)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS wp_log_sinkron (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pemicu ENUM('manual','otomatis') NOT NULL,
    status ENUM('sukses','gagal') NOT NULL,
    jumlah_data INT UNSIGNED NOT NULL DEFAULT 0,
    pesan VARCHAR(255) NULL,
    durasi_ms INT UNSIGNED NULL,
    user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_wp_log_created (created_at),
    KEY idx_wp_log_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sapa_metrik (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode VARCHAR(50) NOT NULL,
    label VARCHAR(150) NOT NULL,
    nilai DECIMAL(18,2) NULL,
    satuan VARCHAR(30) NULL,
    kunci_sumber VARCHAR(100) NULL,
    tampil_beranda TINYINT(1) NOT NULL DEFAULT 0,
    urutan INT NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    disinkron_pada DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sapa_metrik_kode (kode),
    KEY idx_sapa_metrik_tampil (aktif, tampil_beranda, deleted_at, urutan)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sapa_log_sinkron (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    pemicu ENUM('manual','otomatis') NOT NULL,
    status ENUM('sukses','gagal') NOT NULL,
    jumlah_data INT UNSIGNED NOT NULL DEFAULT 0,
    pesan VARCHAR(255) NULL,
    durasi_ms INT UNSIGNED NULL,
    user_id INT UNSIGNED NULL,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (id),
    KEY idx_sapa_log_created (created_at),
    KEY idx_sapa_log_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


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

SET FOREIGN_KEY_CHECKS = 1;
