# 08 — State Lifecycle

**Versi:** 0.3.0-draft | **Status:** State bisnis V1 dan transisi utama dirumuskan; revision/rollback tidak termasuk baseline.

## 1. Page publication lifecycle

Status publikasi hanya Draft dan Terbit. Tidak ada Review/Approved/Scheduled pada baseline.

```mermaid
stateDiagram-v2
  [*] --> Draft: create
  Draft --> Terbit: publish / permission + validation
  Terbit --> Draft: unpublish / permission
  Draft --> [*]: delete / permission + no blocking reference
  Terbit --> Draft: unpublish before delete
```

| Dari | Ke | Trigger | Guard | Efek |
|---|---|---|---|---|
| Baru | Draft | Create Page | page.create; metadata valid | Simpan Page |
| Draft | Terbit | Publish | page.publish; konten valid | published_at/by; invalidate cache |
| Terbit | Draft | Unpublish | page.publish; konfirmasi | Hilangkan dari publik; invalidate cache |
| Draft | Deleted | Delete | page.delete; relasi aman | Audit; hapus sesuai aturan |
| Terbit | Draft | Sebelum delete | Unpublish dahulu | Tidak menghapus konten yang masih publik |

Deleted adalah kondisi penghapusan data, bukan status publikasi. Strategi soft delete/restore final mengikuti keputusan data dan audit; tidak boleh diasumsikan.

## 2. Navigation node lifecycle

```mermaid
stateDiagram-v2
  [*] --> Nonaktif: create default
  Nonaktif --> Aktif: activate
  Aktif --> Nonaktif: deactivate
  Aktif --> Deleted: delete / no blocking relation
  Nonaktif --> Deleted: delete / no blocking relation
```

Aktif/nonaktif tidak sama dengan Draft/Terbit. Node aktif hanya tampil jika tujuan valid dan Page tujuan dapat diakses publik. Deactivate tidak menghapus Page.

## 3. Object Instance lifecycle

```mermaid
stateDiagram-v2
  [*] --> DraftObject: create
  DraftObject --> Aktif: activate after validation
  Aktif --> Nonaktif: deactivate
  Nonaktif --> Aktif: activate
  DraftObject --> Deleted: delete if unused
  Aktif --> Deleted: delete if unused
  Nonaktif --> Deleted: delete if unused
```

Status Object Instance (aktif/nonaktif) adalah usulan model operasional untuk mencegah placement memakai konfigurasi yang tidak siap. Jika status ini tidak dibutuhkan pada implementasi, transisi dapat disederhanakan tanpa mengubah status Page. Object yang masih direferensikan tidak dapat dihapus.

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
  Unused --> Deleted: delete + permission
```

Status Selected/Validating/Uploading adalah proses UI, bukan status database. Registered/InUse/Unused diturunkan dari metadata dan relasi. File yang masih digunakan tidak boleh dihapus.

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

Scheduled publishing, revision history, rollback, archive/restore, soft-delete retention, approval workflow, collaborative editing, dan automatic recurring event rules tetap di luar baseline sampai diputuskan.
