# 10 — Security & Access Control

**Versi:** 0.3.0-draft | **Tahap:** 5 — Infrastruktur, keamanan, dan pengujian  
**Status:** Threat model dan kontrol rancangan V1. Bukan audit keamanan aplikasi yang telah berjalan.

## 1. Security objectives

1. Confidentiality: Draft, akun, konfigurasi, credential, dan media privat tidak dapat diakses pihak tanpa izin.
2. Integrity: Page, Navigation, Object, Media, permission, dan status publikasi tidak dapat dimanipulasi tanpa otorisasi.
3. Availability: kegagalan provider/upload/request tidak merusak data atau menjatuhkan seluruh website.
4. Accountability: tindakan sensitif dapat ditelusuri tanpa menyimpan secret.
5. Privacy: data pribadi diminimalkan dan tidak disebarkan melalui log/fixture.

## 2. Trust boundary diagram

~~~mermaid
flowchart TB
  subgraph UNTRUSTED["Untrusted zone — Internet / Browser"]
    PUB["Public visitor"]
    ADM["Admin / Content manager browser"]
    ATT["Untrusted input: form, URL, HTML, upload"]
  end
  subgraph APP["Application trust boundary — HTTPS"]
    PUBROUTE["Public routes"]
    ADMINROUTE["Management routes"]
    AUTH["Authentication + Session"]
    AUTHZ["Authorization / Permission Policy"]
    USE["Management Application Use Cases"]
    PUBLICUSE["Public read use case"]
    VAL["Validation + Sanitization"]
    RENDER["Public / Preview Renderer"]
    MEDIA["Media Delivery Controller"]
    AUD["Audit Event Writer"]
  end
  subgraph DATA["Private data boundary"]
    DB[("Relational Database")]
    FILE[("Private / public media storage")]
    SECRET["Environment secrets"]
    LOG["Protected logs"]
  end
  EXT["External providers: Google Drive / YouTube"]
  PUB --> PUBROUTE
  ADM --> ADMINROUTE
  ATT --> ADMINROUTE
  PUBROUTE --> PUBLICUSE
  PUBLICUSE --> RENDER
  USE --> RENDER
  PUBLICUSE --> DB
  ADMINROUTE --> AUTH
  AUTH --> AUTHZ
  AUTHZ --> USE
  USE --> VAL
  USE --> DB
  USE --> AUD
  AUD --> DB
  USE --> MEDIA
  MEDIA --> FILE
  RENDER --> DB
  RENDER --> MEDIA
  USE --> EXT
  USE --> SECRET
  AUTH --> LOG
  USE --> LOG
~~~

## 3. Role and access model

Role produk yang telah disetujui:
- **Administrator Sistem:** akun, role/permission, konfigurasi sistem, integrasi, audit, dan fungsi konten.
- **Pengelola Konten:** Page, Navigation, Page Block, Object, Media, preview, publish/unpublish, dan delete sesuai permission.
- **Pengunjung Publik:** membaca halaman/aset yang dipublikasikan; bukan akun CMS.

Rekomendasi implementasi: RBAC server-side dengan satu role utama per akun pada V1. Permission bersifat action-resource, misalnya page.update, page.publish, object.delete, media.create, settings.manage. UI boleh menyembunyikan kontrol yang tidak berhak, tetapi server wajib memeriksa setiap request dan resource ID. Tidak ada multi-role UI V1 sebelum kebutuhan disetujui.

## 4. Authorization matrix

| Resource / aksi | Administrator | Pengelola Konten | Publik |
|---|:---:|:---:|:---:|
| Dashboard/area CMS | Ya | Ya | Tidak |
| Page CRUD/preview/publish | Ya | Ya | Tidak |
| Navigation CRUD/reorder | Ya | Ya | Tidak |
| Page Block CRUD/reorder | Ya | Ya | Tidak |
| Object Library/instance CRUD | Ya | Ya | Tidak |
| Media upload/manage | Ya | Ya | Tidak |
| Account/Role/Permission | Ya | Tidak | Tidak |
| Site Settings/Integration | Ya | Tidak | Tidak |
| Audit log | Ya | Tidak | Tidak |
| Published public page | Ya | Ya | Ya |
| Draft/private preview | Ya | Ya | Tidak |

Matriks rinci mengikuti specifications/07-ROLE-PERMISSION-MATRIX.md. Hak tidak diberikan hanya karena menu terlihat atau identifier diketahui.

## 5. Authentication and session controls

- Password memakai password hashing adaptif framework/PHP (Argon2id bila tersedia dan diuji; bcrypt sebagai fallback aman); jangan plaintext/reversible encryption.
- Login memakai rate limiting, pesan gagal generik, dan security event tanpa password.
- Session ID diregenerasi setelah login dan perubahan privilege; logout menginvalidasi session server.
- Cookie session: Secure pada HTTPS, HttpOnly, SameSite=Lax atau lebih ketat jika alur tidak rusak.
- Idle timeout dan absolute lifetime harus dikonfigurasi; usulan awal 30 menit idle dan 12 jam absolute menunggu persetujuan operasional.
- CSRF aktif pada request berbasis session/cookie; mutasi tidak menggunakan GET.
- Password reset token (bila diaktifkan) acak kriptografis, sekali pakai, expiry, dan tidak dicatat.
- MFA bukan baseline V1; dapat ditambahkan bila dibutuhkan dan didukung.

## 6. Authorization controls

- Deny by default; permission diberikan eksplisit.
- Periksa permission pada controller/use case untuk setiap aksi; tidak cukup menyembunyikan tombol.
- Object-level authorization: periksa resource yang diminta, bukan hanya permission umum.
- Validasi relasi dan status resource sebelum mutate.
- Pengelola Konten tidak dapat mengelola akun, role, credential, atau konfigurasi sistem.
- Preview Draft memerlukan login dan permission; response no-store/noindex dan tidak masuk cache publik.
- Admin awal dibuat melalui provisioning aman; tidak ada password default di seed/repository.

## 7. Input, output, dan content security

- Validasi tipe, panjang, enum, referensi, URL, dan status di server.
- Output encoding sesuai konteks HTML, attribute, URL, JavaScript, dan CSS.
- Rich Text dan Embed HTML disanitasi dengan allowlist elemen/atribut/protokol; script, inline event handler, javascript: URL, object/embed berisiko ditolak.
- Embed provider dibatasi allowlist host; jangan menerima arbitrary iframe URL.
- SQL menggunakan parameter binding/query builder; identifier/order-by dinamis memakai allowlist.
- Header baseline: Content-Security-Policy yang diuji terhadap editor/provider, X-Content-Type-Options: nosniff, Referrer-Policy, frame-ancestors sesuai kebutuhan, HSTS setelah HTTPS stabil.
- Hindari CORS lintas origin tanpa kebutuhan.

## 8. Upload dan media

- Allowlist ekstensi dan MIME aktual; jangan percaya Content-Type browser.
- Batas ukuran/jumlah; nama storage acak; cek file signature bila sesuai.
- Tolak executable, script, file polyglot tidak didukung, dan arsip berisiko.
- Simpan media privat di luar webroot; delivery melalui controller yang memeriksa visibility/permission.
- File publik disajikan dengan content type benar dan nosniff.
- Cegah path traversal, overwrite, symlink abuse, dan eksekusi file.
- Delete memeriksa semua relasi; file yang digunakan tidak dihapus diam-diam.

## 9. Integrations and SSRF

- URL eksternal divalidasi dengan allowlist provider/host dan HTTPS.
- Tolak localhost, private/link-local IP, metadata endpoint, IP literal tidak diizinkan, dan redirect ke host terlarang.
- Validasi DNS/IP saat koneksi; jangan hanya memeriksa string URL.
- Timeout dan batas response size; retry terbatas dengan backoff.
- Credential disimpan di environment/config private, bukan konten atau browser.
- Log hanya provider, operation, status, correlation ID, dan error code aman.
- Integrasi gagal dibedakan dari data kosong yang sah.

## 10. Data protection and audit

- Kumpulkan data minimum; hindari data pribadi pada fixture.
- Database dan backup hanya dapat diakses akun yang diperlukan.
- Audit append-only untuk login/security, role changes, publish/unpublish, delete, perubahan Object reusable, dan konfigurasi integrasi.
- Audit event minimal: actor ID, action, resource type/ID, timestamp UTC, outcome, request/correlation ID, ringkasan perubahan non-sensitif.
- Jangan simpan password, token, session ID, secret, isi dokumen privat, atau payload pribadi penuh di audit.
- Retensi audit/backup ditetapkan sebelum go-live.
- Error publik generik; stack trace hanya di log private.

## 11. Threat register

| ID | Threat | Dampak | Kontrol utama | Test ID |
|---|---|---|---|---|
| TH-01 | Credential stuffing/brute force | Account takeover | Rate limit, generic response, event log | TC-AUTH-003 |
| TH-02 | Session fixation/theft | Unauthorized admin | Regenerate ID, secure cookie, expiry | TC-AUTH-004/005 |
| TH-03 | CSRF | Mutasi atas nama user | CSRF token, SameSite, non-GET mutation | TC-AUTH-006 |
| TH-04 | Broken access control/IDOR | Data/action lintas izin | Deny-by-default, object-level check | TC-AUTH-008/009 |
| TH-05 | Stored/reflected XSS | Session/data compromise | Contextual encoding, sanitizer, CSP | TC-SEC-001 |
| TH-06 | SQL injection | Data disclosure/corruption | Parameter binding, allowlist | TC-SEC-002 |
| TH-07 | Malicious upload | Code execution/data theft | MIME/signature validation, private storage | TC-MEDIA-002/003 |
| TH-08 | SSRF/open redirect | Internal service exposure | Provider allowlist, DNS/IP/redirect check | TC-SEC-003 |
| TH-09 | Secret leakage | Provider/account compromise | Private env config, log redaction | TC-SEC-004 |
| TH-10 | Race condition delete/update | Orphan/corrupt relation | Transaction, FK, lock, usage recheck | TC-SEC-008 |
| TH-11 | Preview/cache leakage | Draft exposed publicly | Authenticated preview, no-store/noindex | TC-AUTH-010/TC-PUB-004 |
| TH-12 | Backup compromise/loss | Breach/outage | Restricted backup, separate destination, restore drill | TC-SEC-007 |
| TH-13 | Dependency compromise | Supply-chain attack | Lockfile, audit, license review | TC-SEC-005 |
| TH-14 | Misconfigured webroot/debug | Source/secret exposure | Public-only document root, production checks | TC-SEC-006 |

## 12. Security acceptance gates

- Semua security test kritis/tinggi lulus sebelum go-live.
- Tidak ada credential default, secret di repository, atau akses .env/vendor/app/writable dari web.
- Endpoint mutation memeriksa auth, CSRF (cookie session), permission, dan resource authorization.
- Tidak ada critical/high vulnerability tanpa mitigasi atau exception tertulis.
- Upload, HTML, URL, preview, dan integrasi diuji terhadap input berbahaya.
- Backup restore dan incident/rollback procedure tersedia.
- Security review diulang setelah perubahan auth, permission, editor, upload, atau integrasi.

## 13. Perlu persetujuan/operasional

Idle/absolute session lifetime; MFA; RPO/RTO dan retensi backup/audit; password reset policy; CSP final sesuai provider; jadwal security review. Nilai usulan bukan kebijakan final sebelum pemilik menyetujui.
