# 09 — Technical Standards

**Versi:** 0.3.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** Rancangan Tahap 3; standar yang bergantung pada stack tetap bersyarat.  
**Batas:** CMS LT single-site, bukan standar implementasi CMS PPID.

## 1. Tujuan dan prinsip
Standar ini menjadi batas minimum desain dan implementasi CMS LT tanpa mengunci framework, database, hosting, atau vendor yang belum disetujui.

1. Sederhana, modular, dapat diuji, dan mudah dipelihara.
2. Domain bisnis tidak bergantung langsung pada framework, UI library, atau provider eksternal.
3. Validasi dan otorisasi otoritatif berada di server.
4. Satu sumber kebenaran untuk Page, Navigation, Page Block, Object Instance, dan status publikasi.
5. Perubahan lintas entitas atomik atau memiliki strategi pemulihan eksplisit.
6. Konten kosong memakai empty state; data simulasi tidak menjadi konten produksi.
7. Keputusan teknologi/dependency ditelusuri ke register dan keputusan resmi.

## 2. Batas arsitektur
- Single-site: satu instalasi CMS mengelola satu website.
- Modular monolith diusulkan: satu aplikasi deployable dengan batas domain/modul jelas; microservices bukan baseline.
- Management area dan public site dapat berbagi backend, tetapi route, layout, session/permission, cache, dan kebijakan akses dipisahkan.
- Browser mengirim command; server memvalidasi, mengotorisasi, dan menyimpan.
- Google Drive, YouTube, dan penyimpanan file diakses melalui adapter.

## 3. Standar domain dan kode
- Setiap modul memiliki tanggung jawab, input/output, aturan bisnis, dan batas transaksi yang jelas.
- Controller/handler tipis: autentikasi, validasi bentuk request, panggil use case, bentuk response.
- Aturan bisnis berada di application/domain service, bukan tersebar di view atau JavaScript.
- Persistence diakses melalui repository/query service milik modul; hindari query lintas modul tanpa kontrak.
- Istilah domain konsisten: Page, Navigation Menu, Navigation Submenu, Page Block, Object Type, Object Instance, Object Item, Media Asset.
- ID internal stabil dan tidak bergantung judul/slug. Pilih UUID/ULID setelah database ditetapkan.
- Slug Page unik dalam satu website; perubahan judul tidak otomatis mengganti slug.
- Hindari global mutable state, hidden side effects, circular dependency, dan duplikasi sumber kebenaran.
- Tipe data, nullability, timezone, encoding, dan batas panjang dinyatakan eksplisit.

## 4. API dan validasi
- Kontrak request/response konsisten dan terdokumentasi; format final mengikuti framework.
- Semua payload divalidasi server-side: tipe, panjang, enum, relasi, status, dan permission.
- Allowlist untuk Object Type, provider, URL scheme, MIME, dan host embed.
- URL eksternal HTTPS saja kecuali kebutuhan lokal eksplisit; tolak javascript:, data:, file:, protocol-relative, localhost/private IP untuk fetch server-side.
- Bedakan validation, authentication, authorization, conflict, not found, dan server error.
- Error tidak memuat stack trace, SQL, token, secret, atau path server.
- Operasi reorder mengirim target tree/urutan; server memvalidasi seluruh struktur sebelum commit.
- Create-from-page membuat Object Instance dan Page Block dalam satu transaksi.

## 5. Keamanan
- Password menggunakan password hashing framework; tidak pernah plaintext atau reversible encryption.
- Session cookie Secure, HttpOnly, SameSite sesuai kebutuhan; regenerasi session setelah login/perubahan privilege.
- CSRF aktif untuk operasi berbasis cookie/session.
- Otorisasi server-side pada setiap operasi sensitif; menyembunyikan tombol bukan kontrol keamanan.
- Output di-escape sesuai konteks. Rich Text dan Embed HTML disanitasi allowlist di server.
- SQL parameter binding/ORM; dynamic SQL hanya dengan allowlist.
- Upload: validasi MIME aktual, ekstensi, ukuran, nama acak, path traversal, dan lokasi non-executable.
- SSRF: fetch server-side hanya ke provider/host allowlist; blok private/link-local IP dan redirect terlarang.
- Secret/token berada di secret manager atau environment runtime, bukan repository, konten, URL, log, atau frontend.
- Rate limit login, preview token, sinkronisasi, dan operasi sensitif sesuai profil risiko.
- HTTPS, security headers, dependency scanning, dan patch rutin.
- Audit untuk login/security event, perubahan role, publish/unpublish, delete, perubahan Object reusable, dan konfigurasi integrasi. Retensi TBD.

## 6. Data dan transaksi
- Page Block ke Object Instance memakai FK dengan RESTRICT selama instance digunakan.
- Melepas Page Block tidak menghapus Object Instance.
- Delete Object memeriksa referensi dalam transaksi/lock konsisten.
- Save Page layout atomik; kegagalan tidak meninggalkan susunan parsial.
- Publish/unpublish mengubah status dan metadata publikasi secara atomik.
- Unique constraint untuk slug, registry code, dan key konfigurasi yang unik.
- Urutan disimpan eksplisit dan deterministik.
- Waktu disimpan konsisten; UTC disarankan dan timezone presentasi ditetapkan pada konfigurasi situs.
- JSON untuk konfigurasi fleksibel per jenis Objek, bukan pengganti relasi inti dan constraint.

## 7. Frontend dan aksesibilitas
- Editor.js sebagai page builder blok; CKEditor 5 untuk Rich Text dalam blok Teks Kaya.
- Editor.js mengendalikan lifecycle dan urutan blok; SortableJS tidak mengambil alih elemen yang sama.
- SortableJS untuk tree/item ordering umum yang disetujui, dengan alternatif tombol/keyboard.
- Adapter memetakan payload editor ke kontrak domain; format final perlu prototipe dan pengujian.
- Semua aksi drag-and-drop punya alternatif non-drag-and-drop.
- Komponen memiliki loading, empty, error, disabled, dan success state.
- Dependency UI dimuat hanya pada halaman/jenis Objek yang memerlukannya bila memungkinkan.

## 8. Media dan integrasi
- Media Asset dipisahkan dari Page dan Object Instance.
- File disimpan melalui Storage Adapter; lokasi local/object storage menunggu keputusan deployment.
- Metadata media mencatat storage key, MIME, ukuran, checksum, nama asli, status, dan uploader.
- Google Drive Album memakai adapter API server-side; credential tidak dikirim ke browser.
- Video YouTube memakai provider embed resmi.
- Embed Internal memakai host/path allowlist.
- Embed HTML memakai sanitasi ketat dan isolasi yang sesuai; arbitrary script tidak diasumsikan.
- Kegagalan provider dibedakan dari data kosong.

## 9. Kualitas dan pengujian
- Unit test aturan domain; integration test persistence/transaksi/provider; feature/API test permission; browser test editor dan public rendering.
- Fixture sintetis hanya pada environment/database test terisolasi.
- Uji negatif: permission bypass, XSS, SSRF, upload berbahaya, slug conflict, invalid object type, object masih direferensikan, dan transaksi gagal.
- CI minimum: formatter/linter, static analysis sesuai stack, unit/integration test, dependency audit, build frontend.
- Coverage target ditentukan setelah stack dan baseline test tersedia.
- Test pass tidak otomatis berarti acceptance pemilik.

## 10. Operasi
- Log terstruktur dengan request/correlation ID; jangan log credential, token, atau konten sensitif secara default.
- Pisahkan application log, security/audit log, dan access log.
- Health/readiness check tidak membocorkan konfigurasi.
- Backup database dan media harus konsisten; restore diuji sebelum produksi.
- Dev/test/staging/production dipisahkan.
- Deployment mendukung rollback; destructive migration memerlukan backup dan verifikasi.
- RPO/RTO, SLA, hosting, monitoring, dan deployment final TBD.

## 11. Standar yang menunggu stack
Setelah backend, database, build tool, dan hosting dipilih, tetapkan versi/konfigurasi konkret formatter, static analysis, migration, ORM, test runner, browser automation, bundler, CSP, cache, queue, observability, dan deployment pipeline.

## 12. Sumber
Master Dokumen Utama CMS LT §§4–13; Product Overview; Functional Requirements; Data & Content Rules; keputusan Editor.js + CKEditor 5, SortableJS, single-site, dua role, dan workflow Draft/Terbit. Standar teknis yang belum disetujui adalah proposal, bukan fakta implementasi.
