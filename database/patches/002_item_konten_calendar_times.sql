-- PPID CMS v3.0 — Kalender: waktu agenda opsional
-- Jalankan satu kali pada database yang sudah memakai schema CMS v3.0.
-- Backup database terlebih dahulu. Patch ini tidak mengubah atau menghapus data lama.

ALTER TABLE item_konten
    ADD COLUMN waktu_mulai TIME NULL AFTER tanggal,
    ADD COLUMN waktu_selesai TIME NULL AFTER tanggal_selesai;
