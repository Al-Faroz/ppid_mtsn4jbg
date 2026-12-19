-- Minimal MariaDB/MySQL 5.7 legacy schema fixture for patch 003.
CREATE TABLE jenis_konten (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE kategori_data (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE halaman (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    jenis_konten_id INT UNSIGNED NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_halaman_jenis_konten FOREIGN KEY (jenis_konten_id) REFERENCES jenis_konten (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE objek (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE halaman_blok (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_id INT UNSIGNED NOT NULL,
    jenis_blok VARCHAR(30) NOT NULL,
    objek_id INT UNSIGNED NULL,
    konfigurasi_override LONGTEXT NULL,
    urutan INT UNSIGNED NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_halaman_blok_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id),
    CONSTRAINT fk_halaman_blok_objek FOREIGN KEY (objek_id) REFERENCES objek (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE halaman_objek (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    halaman_id INT UNSIGNED NOT NULL,
    objek_id INT UNSIGNED NOT NULL,
    konfigurasi_override LONGTEXT NULL,
    urutan INT UNSIGNED NOT NULL DEFAULT 0,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_halaman_objek_halaman FOREIGN KEY (halaman_id) REFERENCES halaman (id),
    CONSTRAINT fk_halaman_objek_objek FOREIGN KEY (objek_id) REFERENCES objek (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE item_konten (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kategori_id INT UNSIGNED NULL,
    ringkasan TEXT NULL,
    PRIMARY KEY (id),
    CONSTRAINT fk_item_kategori FOREIGN KEY (kategori_id) REFERENCES kategori_data (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO jenis_konten (id, nama) VALUES (1, 'Legacy');
INSERT INTO kategori_data (id, nama) VALUES (1, 'Kategori Lama');
INSERT INTO halaman (id, jenis_konten_id) VALUES (1, 1);
INSERT INTO objek (id) VALUES (1), (2);
INSERT INTO halaman_blok (halaman_id, jenis_blok, objek_id, urutan, aktif)
VALUES (1, 'objek', 1, 1, 1);
INSERT INTO halaman_objek (halaman_id, objek_id, urutan, aktif)
VALUES (1, 1, 1, 1), (1, 2, 2, 1);
INSERT INTO item_konten (id, kategori_id, ringkasan)
VALUES (1, 1, 'Ringkasan lama');
