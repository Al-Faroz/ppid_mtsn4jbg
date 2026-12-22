# 09 — Technical Standards

**Status:** Kerangka; stack dan standar implementasi belum ditetapkan.

## 1. Prinsip
- Pilih solusi paling sederhana yang memenuhi requirement.
- Pisahkan tanggung jawab domain, presentasi, dan akses data sesuai skala sistem.
- Hindari abstraksi dan pola kompleks tanpa manfaat terukur.
- Semua input tidak tepercaya.
- Keamanan diterapkan dari desain hingga deployment.
- Perubahan schema dan data harus dapat diuji dan dipulihkan.

## 2. Keputusan stack
Bahasa, framework backend/frontend, database, runtime, build tooling, hosting, dan web server belum ditentukan.

## 3. Standar kode
Setelah stack dipilih, tetapkan:
- style guide dan formatter;
- struktur folder dan namespace;
- naming convention;
- batas modul dan dependency;
- error handling;
- logging;
- validasi;
- database access dan transaksi;
- migration dan seeding;
- konfigurasi environment;
- dokumentasi API/kontrak;
- strategi backward compatibility.

## 4. Keamanan minimum
- autentikasi dan otorisasi;
- CSRF bila relevan;
- XSS dan output encoding;
- SQL/command injection;
- SSRF dan URL allowlist bila ada fetch eksternal;
- upload validation, MIME sniffing, ukuran, path traversal;
- secret management;
- rate limiting;
- secure headers dan cookie;
- session lifecycle;
- audit untuk tindakan penting;
- backup, restore, dan retensi.

## 5. Kualitas
Tetapkan standar test coverage yang realistis, static analysis, lint, CI, logging, performance budget, dan accessibility checks setelah stack serta risiko diketahui.

## 6. Operasional
Dokumentasikan konfigurasi dev/test/staging/production, deployment, rollback, backup, restore, monitoring, dan prosedur insiden.
