# State Diagram — Lifecycle Konten CMS

> Diagram ini hanya memuat status dan transisi yang dinyatakan dalam catatan implementasi. State `soft-deleted` menggambarkan `deleted_at` terisi; bukan status enum tambahan di database.

## 1. Halaman

```mermaid
stateDiagram-v2
    [*] --> Draft: halaman dibuat
    Draft --> Published: publish
    Published --> Draft: unpublish
    Draft --> SoftDeleted: delete halaman non-landing
    Published --> SoftDeleted: delete halaman non-landing
    SoftDeleted --> Draft: restore
    note right of SoftDeleted
      Delete ditolak untuk landing.
      Delete juga ditolak bila halaman
      masih direferensikan menu/sub_menu.
    end note
```

- Status editorial pada kolom `halaman.status`: `draft` atau `publish`.
- Restore halaman non-landing mengembalikan `deleted_at` menjadi null dan status menjadi Draft.
- Perubahan slug membuat atau memperbarui redirect 301 dari slug lama.

## 2. Blok halaman

```mermaid
stateDiagram-v2
    [*] --> Active: blok dibuat / dipasang
    Active --> Inactive: toggle nonaktif
    Inactive --> Active: toggle aktif
    Active --> SoftDeleted: soft delete
    Inactive --> SoftDeleted: soft delete
    SoftDeleted --> Active: restore
```

- Soft delete blok juga menonaktifkannya.
- Restore mengembalikan `deleted_at = null` dan `aktif = 1`.
- Restore blok objek memeriksa ulang jenis dan instance objek aktif/diizinkan; restore Teks Kaya memeriksa ulang media inline.

## 3. Objek reusable

```mermaid
stateDiagram-v2
    [*] --> Active: instance dibuat
    Active --> Inactive: dinonaktifkan
    Inactive --> Active: diaktifkan
    Active --> SoftDeleted: delete jika tidak direferensikan
    Inactive --> SoftDeleted: delete jika tidak direferensikan
    SoftDeleted --> Restorable: restore dan validasi lolos
    Restorable --> Active: registry jenis aktif
    Restorable --> Inactive: registry jenis nonaktif
```

- Jenis objek instance tidak dapat diganti setelah dibuat.
- Delete ditolak jika masih ada referensi halaman (termasuk blok nonaktif/terhapus) atau item konten.
- Restore memeriksa tipe yang masih didukung, JSON data, dan source Drive/Embed yang masih diizinkan. Status aktif hanya dapat dipulihkan bila registry jenis aktif.

## 4. Item konten

```mermaid
stateDiagram-v2
    [*] --> Draft: item dibuat sebagai draft
    Draft --> Published: status diubah menjadi publish
    Published --> Draft: status diubah menjadi draft
    Draft --> SoftDeleted: delete
    Published --> SoftDeleted: delete
    SoftDeleted --> ActiveRecord: restore
    state ActiveRecord {
      [*] --> DraftOrPublished
      state DraftOrPublished <<choice>>
    }
```

- Item konten dikelola pada objek Datatable atau Kalender.
- Dataset WordPress bersifat read-only dan tidak melalui CRUD item lokal.
- Restore item menghapus `deleted_at`; catatan implementasi tidak menyebut perubahan status editorial saat restore, sehingga diagram tidak menetapkan status hasil restore.

## Batas model

- Diagram membedakan status editorial (`draft/publish`), flag aktif/nonaktif, dan soft delete. Ketiganya bukan satu field status yang sama.
- Tidak ada transisi otomatis antarhalaman, blok, objek, dan item yang ditambahkan di sini.
- Sumber: Bagian 18, 20, 22, 24, 37, dan 71 pada `docs/Catatan_siANJING.md`.
