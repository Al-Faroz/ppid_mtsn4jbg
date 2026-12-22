# Test Strategy — CMS LT

**Versi:** 0.3.0-draft | **Tahap:** 5 — Infrastruktur, keamanan, dan pengujian  
**Status:** Strategi pengujian V1. Semua tes aplikasi Not Ready sampai implementasi dan environment tersedia.

## 1. Tujuan

Membuktikan requirement fungsional, permission, integritas data, keamanan, deployment, dan pengalaman pengguna berjalan sesuai acceptance. Hasil harus dapat diulang, terhubung ke requirement, dan memiliki bukti aktual.

## 2. Prinsip

1. Risk-based: prioritas auth, permission, publish, editor persistence, reusable object, media, integrasi.
2. Test pyramid: banyak unit test, integration untuk boundary/persistence, E2E untuk alur kritis.
3. Isolasi: test database/storage tidak menyentuh production.
4. Deterministik: fixture sintetis eksplisit, waktu/provider dikontrol atau dimock.
5. Traceability: setiap test mengacu FR, AC, SEC, atau NFR.
6. Fail safe: gagal/blocked tidak dihitung pass.
7. Evidence-based: hasil aktual hanya diisi setelah eksekusi.
8. No production dummy: fixture hanya di environment test.

## 3. Environment

| Environment | Tujuan | Aturan |
|---|---|---|
| Local development | Coding/manual check | XAMPP 3.3.0/PHP 8.2 compatibility floor; production target PHP 8.4.1+ |
| Automated test | Unit/integration/DB | DB/schema/storage khusus test |
| Staging | Release rehearsal/E2E/acceptance | Build mendekati production; data sintetis/tersanitasi |
| Production | Operasional | Tidak menjalankan test destruktif/fixture |

Jika staging tidak tersedia, lakukan release rehearsal lokal dengan versi PHP/database sedekat mungkin dan dokumentasikan gap.

## 4. Lapisan pengujian

| Layer | Fokus | Tooling rancangan |
|---|---|---|
| Static/lint | Syntax, style, unsafe patterns | PHP lint, PHPStan/Psalm bila dipilih, ESLint, formatter |
| Unit | Domain rules, validator, policy, state transitions | PHPUnit |
| Integration | Use case, repository, DB transaction, storage | PHPUnit + DB test |
| Contract | Object schema/renderer, provider adapter, URL allowlist | PHPUnit + mocked provider |
| Migration | Fresh install, upgrade, rollback/restore | Database fixture |
| API/HTTP | Auth, CSRF, status, validation, permission | CI4 HTTP/feature tests |
| UI/component | Editor blocks, form, feedback state | Browser/component test |
| E2E | Alur admin dan public visitor | Playwright atau browser automation setara |
| Security | Authorization, XSS, SQLi, upload, SSRF, headers | Automated + manual |
| Accessibility | Keyboard, focus, label, contrast, screen reader smoke | axe-core + manual |
| Responsive | Viewport, touch, overflow, editor | Browser tests |
| Performance | Query, render, payload, concurrency | Profiling/load test setelah target ditetapkan |
| Operational | Build, deploy, backup, restore, rollback | Release rehearsal/restore drill |

Tool adalah rancangan sampai package manifest implementasi dikunci. Jangan menambah alat hanya untuk memenuhi checklist.

## 5. Test data dan fixture

- Buat factory/fixture sintetis dengan label test.
- Buat dua akun test: Administrator Sistem dan Pengelola Konten.
- Buat Page Draft/Terbit, Menu/Submenu, 14 jenis Object, placement reuse, media aman/invalid, provider mock.
- Fixture tidak masuk seed production.
- Jangan memakai data siswa/guru/pribadi sungguhan.
- Test file memakai temporary storage yang dibersihkan setelah test.
- Test schema memakai database disposable khusus.

## 6. Prioritas dan severity

- **P0 Critical:** auth bypass, privilege escalation, kebocoran Draft/secret, data corruption, kehilangan konten, SQLi/RCE.
- **P1 High:** publish salah, Object/media integrity, upload unsafe, XSS/SSRF, migration/backup failure, core workflow unusable.
- **P2 Medium:** responsive/accessibility issue dengan workaround, filter/sorting, visual inconsistency.
- **P3 Low:** kosmetik non-blocking.

P0 harus diperbaiki sebelum release. P1 hanya dapat dikecualikan melalui persetujuan tertulis, dampak dan mitigasi jelas; security high tidak boleh ditutup sebagai kosmetik.

## 7. Quality gates

### Gate A — Pull request/perubahan kode
- PHP syntax/lint lulus.
- JS lint/format dan Vite production build lulus.
- Unit dan integration test terkait lulus.
- Migration test pada DB test lulus.
- Lockfile berubah hanya dengan alasan dan review.
- Secret scanning tidak menemukan credential.

### Gate B — Modul selesai
- Requirement dan acceptance terkait memiliki test.
- Positive, negative, validation, permission, dan failure path diuji.
- Tidak ada P0/P1 terbuka tanpa keputusan tertulis.
- Keyboard dan responsive smoke test modul selesai.

### Gate C — Release candidate
- Regression P0/P1 lulus.
- E2E alur kritis lulus.
- Security test dan dependency/license review lulus.
- Accessibility dan responsive acceptance lulus pada viewport target.
- Production build, migration, backup, rollback direhearsal.
- Evidence dan release notes lengkap.

### Gate D — Go-live
- Checklist deployment dan security lulus.
- Backup awal tersedia dan restore drill dibuktikan.
- Production smoke test non-destruktif lulus.
- Pemilik menerima hasil dan known issues.

## 8. Minimum regression suite

1. Login/logout dan session invalidation.
2. Tanpa login tidak dapat membuka management/preview.
3. Pengelola Konten tidak dapat mengelola account/role/settings.
4. Create/edit/save Page dan ordered blocks.
5. Save failure mempertahankan konten.
6. Publish/unpublish sesuai permission.
7. Navigation CRUD/reorder melalui drag dan tombol.
8. Object create, placement, reuse, impact preview, detach, delete guard.
9. 14 Object validators dan renderer/fallback.
10. Upload, delivery, usage guard, delete media.
11. HTML sanitization, URL allowlist, SSRF protection.
12. Public render hanya Page Terbit; preview noindex/no-store.
13. Migration fresh/upgrade dan referential integrity.
14. Backup/restore media + database.
15. Responsive dan keyboard critical path.

## 9. Browser and viewport matrix

Baseline browser test: Chromium current stable; Firefox current stable; Safari/iOS dan Android Chrome bila perangkat tersedia. Viewport: 360×800, 390×844, 768×1024, 1024×768, 1366×768, 1920×1080. Uji zoom 200%, keyboard-only, touch, portrait/landscape. Ini adalah matriks test, bukan klaim seluruh perangkat telah terwakili.

## 10. Security and accessibility testing

Security: authorization negative test, CSRF, XSS, SQL injection, upload validation, SSRF/redirect, session, headers, secret exposure, dependency audit.  
Accessibility: semantic structure, labels, focus order/visibility, keyboard, modal focus trap, status announcement, contrast, reduced motion, editor operability.  
Automated scan bukan pengganti manual review. Penetration test eksternal bukan baseline wajib kecuali risiko/permintaan pemilik mengharuskan.

## 11. Performance testing

Target angka belum ditetapkan tanpa profil hosting dan beban nyata. Sebelum load test, tetapkan concurrent public/admin users, jumlah Page/Object/media, p95 public render dan admin save, error rate, DB query count, upload size/duration, cache hit/miss. Jangan mengklaim target lulus sebelum workload dan environment tercatat.

## 12. Evidence and reporting

Setiap run mencatat commit SHA/build ID, tanggal/waktu, OS/browser/PHP/DB/Node, command/langkah manual, test IDs/requirement IDs, pass/fail/blocked/not run counts, log/screenshot/trace, dan defect/reproduction steps.

Status: Not Ready, Not Run, Pass, Fail, Blocked, Not Applicable. Hanya Pass dengan bukti yang dihitung lulus. Not Ready berarti implementasi/prasyarat belum ada.

## 13. Definition of Test Complete

- Semua test P0/P1 untuk scope release memiliki hasil.
- Tidak ada P0 terbuka; P1 ditangani atau memiliki exception tertulis.
- Regression suite lulus.
- Security, accessibility, responsive, migration, backup/restore gates dijalankan sesuai scope.
- Evidence dan defect register diperbarui.
- Acceptance pemilik tetap terpisah dari test pass.

## 14. Batas saat ini

CMS LT belum memiliki source aplikasi dan test environment yang dibangun. Dokumen ini menetapkan strategi dan gerbang; tidak ada test aplikasi yang diklaim sudah dijalankan.


## Runtime dan test runner
- Source aplikasi harus tetap kompatibel PHP 8.2 untuk lingkungan lokal pemilik. Production direkomendasikan PHP 8.4.1+ karena security support PHP 8.2 berakhir 31 Desember 2026.
- PHPUnit 11.5.x dapat berjalan pada PHP 8.2 tetapi hanya Life Support sejak 6 Februari 2026; ini baseline sementara, bukan versi dengan bug-fix support.
- Target toolchain yang menerima bug fixes: PHP 8.4.1+ dan PHPUnit 13.5.x. Sebelum beralih, jalankan compatibility matrix pada PHP 8.2 dan versi production hosting.
