# 08 — State Lifecycle

**Versi:** 0.3.0-draft | **Status:** State bisnis V1 diselaraskan dengan keputusan pemilik 22-12-2026; revision history dan rollback konten tidak termasuk baseline.

## 1. Page publication lifecycle

Status publikasi hanya Draft dan Terbit. Tidak ada Review/Approved/Scheduled pada baseline.

```mermaid
stateDiagram-v2
  [*] --> Draft: create
  Draft --> Terbit: publish / permission + validation
  Terbit --> Draft: unpublish / permission
  Terbit --> Draft: unpublish before Trash
  Draft --> Trash: move to Trash / permission + no blocking reference
  Trash --> Draft: restore if prior status was Draft
  Trash --> Aktif: restore if prior status was Aktif
  Trash --> Nonaktif: restore if prior status was Nonaktif
  Trash --> [*]: permanent purge / permission + no references
```

| Dari | Ke | Trigger | Guard | Efek |
|---|---|---|---|---|
| Baru | Draft | Create Page | page.create; metadata valid | Simpan Page |
| Draft | Terbit | Publish | page.publish; konten valid | published_at/by; invalidate cache |
| Terbit | Draft | Unpublish | page.publish; konfirmasi | Hilangkan dari publik; invalidate cache |
| Draft | Trash | Move to Trash | page.delete; tidak menjadi target Navigation | deleted_at/deleted_by; audit |
| Terbit | Draft | Sebelum delete | Unpublish dahulu | Tidak menghapus konten yang masih publik |

Trash adalah lifecycle penghapusan terpisah dari status publikasi. Page Terbit harus di-unpublish sebelum masuk Trash. Page yang masih menjadi target Menu/Submenu harus dilepas atau dialihkan dahulu. Restore memeriksa slug/relasi; permanent purge adalah operasi terpisah dan tidak menghapus Audit Event. Cache invalidation job dibuat dalam transaksi yang sama dan diproses setelah commit.

## 2. Navigation node lifecycle

```mermaid
stateDiagram-v2
  [*] --> Nonaktif: create default
  Nonaktif --> Aktif: activate
  Aktif --> Nonaktif: deactivate
  Aktif --> Trash: move to Trash / no blocking relation
  Nonaktif --> Trash: move to Trash / no blocking relation
  Trash --> Aktif: restore if prior status was Aktif
  Trash --> Nonaktif: restore if prior status was Nonaktif
  Trash --> [*]: permanent purge / no references
```

Aktif/nonaktif tidak sama dengan Draft/Terbit. Node aktif hanya tampil jika tujuan valid dan Page tujuan dapat diakses publik. Deactivate tidak menghapus Page.

## 3. Object Instance lifecycle

```mermaid
stateDiagram-v2
  [*] --> Draft: create
  Draft --> Aktif: activate after validation
  Aktif --> Nonaktif: deactivate if no published placement
  Nonaktif --> Aktif: activate after validation
  Draft --> Trash: move to Trash if unused
  Aktif --> Trash: move to Trash if unused
  Nonaktif --> Trash: move to Trash if unused
  Trash --> Draft: restore if prior status was Draft
  Trash --> Aktif: restore if prior status was Aktif
  Trash --> Nonaktif: restore if prior status was Nonaktif
  Trash --> [*]: permanent purge / no references
```

Status Object Instance Draft/Aktif/Nonaktif telah disetujui. Hanya Aktif yang dapat dipasang dan dirender publik. Object yang masih dipakai Page Terbit tidak dapat dinonaktifkan atau dipindah ke Trash sampai placement diselesaikan. Restore mengembalikan status sebelum Trash (status tetap tersimpan saat deleted_at diisi); permanent purge hanya bila tidak ada referensi.

## 4. Page Block / placement lifecycle

```mermaid
stateDiagram-v2
  [*] --> LocalUnsaved: add/edit/reorder in editor
  LocalUnsaved --> Persisted: save success
  LocalUnsaved --> LocalUnsaved: validation/network failure
  Persisted --> LocalUnsaved: edit/reorder/remove
  Persisted --> Detached: remove placement + save
  Detached --> [*]
```

Perubahan canvas sebelum Save adalah state UI lokal. Detached berarti relasi placement dilepas; Object Instance tetap ada di Library. Tidak ada cascade delete.

## 5. Media lifecycle

```mermaid
stateDiagram-v2
  [*] --> Selected
  Selected --> Validating
  Validating --> Rejected: invalid
  Validating --> Uploading: valid
  Uploading --> Stored: binary stored
  Stored --> Registered: metadata commit
  Stored --> Failed: metadata commit failed / compensation
  Registered --> InUse: referenced
  Registered --> Unused: no references
  InUse --> Unused: all references detached
  Unused --> Trash: move to Trash + permission
  Trash --> Registered: restore / conflict checks
  Trash --> [*]: permanent purge + permission
```

Status Selected/Validating/Uploading adalah proses UI, bukan status database. Registered/InUse/Unused diturunkan dari metadata dan relasi. File yang masih digunakan tidak dapat dipindah ke Trash. Trash dapat dipulihkan; permanent purge hanya setelah seluruh referensi hilang.

## 6. Integration lifecycle

```mermaid
stateDiagram-v2
  [*] --> NotConfigured
  NotConfigured --> Configured: credentials/settings saved
  Configured --> Connected: test success
  Configured --> Error: test failed
  Connected --> Error: provider request failure
  Error --> Connected: retry success
  Connected --> Disabled: administrator disables
  Error --> Disabled: administrator disables
  Disabled --> Configured: re-enable
```

Connected adalah hasil tes/permintaan terakhir, bukan jaminan provider selalu tersedia. UI harus menampilkan last checked/error tanpa membocorkan credential.

## 7. Account lifecycle (baseline konseptual)

```mermaid
stateDiagram-v2
  [*] --> Active: account provisioned
  Active --> Disabled: administrator disables
  Disabled --> Active: administrator enables
  Active --> Locked: security policy
  Locked --> Active: authorized recovery
```

Mekanisme lockout, reset password, invitation, dan MFA belum ditetapkan. Jangan mengimplementasikan state tambahan tanpa keputusan keamanan.

## 8. Cross-state invariants

1. Page Draft tidak muncul pada public renderer.
2. Page Terbit hanya dapat diubah statusnya oleh aktor dengan permission.
3. Navigation Active tidak otomatis membuat Page Terbit.
4. Object Nonaktif tidak boleh dirender tanpa fallback/policy eksplisit.
5. Menghapus Page Block tidak menghapus Object Instance.
6. Object/Media yang masih direferensikan tidak dihapus.
7. UI local unsaved state tidak boleh dianggap persisted.
8. Integrasi gagal tidak boleh disamarkan sebagai data kosong yang valid.
9. Setiap transisi sensitif diperiksa server-side dan dicatat sesuai audit policy.

## 9. Isu yang tidak dimasukkan ke lifecycle V1

Scheduled publishing, revision history, rollback konten, soft-delete retention duration, approval workflow, collaborative editing, dan automatic recurring event rules tetap di luar baseline. Trash/restore/purge dasar termasuk V1.
