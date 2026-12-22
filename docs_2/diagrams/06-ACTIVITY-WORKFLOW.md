# 06 — Activity / Workflow Diagrams

**Versi:** 0.3.0-draft | **Status:** Diagram aktivitas V1 untuk alur utama dan jalur gagal.

## WF-002/003 — Create Page dan save block layout

```mermaid
flowchart TD
  A([Mulai]) --> B["Buka Page Manager"]
  B --> C["Buat Halaman"]
  C --> D["Isi judul, slug, metadata"]
  D --> E{"Validasi server lolos?"}
  E -- Tidak --> F["Tampilkan error; pertahankan input"]
  F --> D
  E -- Ya --> G["Buat Page status Draft"]
  G --> H["Buka Page Editor"]
  H --> I["Tambah/edit blok dan Object placement"]
  I --> J["Klik Simpan"]
  J --> K{"Permission dan payload valid?"}
  K -- Tidak --> L["Tampilkan error; state editor dipertahankan"]
  L --> I
  K -- Ya --> M["BEGIN: simpan Page Block + relasi media"]
  M --> M2["Tulis Audit Event + enqueue cache invalidation job"]
  M2 --> N{"COMMIT berhasil?"}
  N -- Tidak --> O["Tampilkan kegagalan dan opsi retry"]
  O --> I
  N -- Ya --> P["Proses cache invalidation setelah commit; jika gagal, bypass cache terdampak dan retry"]
  P --> P2["Tampilkan status tersimpan"]
  P2 --> Q([Selesai])
```

## WF-005 — Publish / Unpublish

```mermaid
flowchart TD
  A([Mulai]) --> B["Buka Page"]
  B --> C{"Aksi dan permission valid?"}
  C -- Tidak --> X["Tolak; status tidak berubah"]
  C -- Ya --> D{"Status saat ini"}
  D -- Draft --> E["Pilih Terbitkan"]
  D -- Terbit --> F["Pilih Tarik dari publik"]
  E --> G["Validasi kelengkapan + konfirmasi"]
  F --> G
  G --> H{"Konfirmasi dan validasi lolos?"}
  H -- Tidak --> I["Batalkan; status tetap"]
  H -- Ya --> J["BEGIN: update status + actor + timestamp"]
  J --> J2["Tulis Audit Event + enqueue cache invalidation job"]
  J2 --> K{"Commit berhasil?"}
  K -- Tidak --> X
  K -- Ya --> L["Proses invalidasi setelah commit; bila gagal, bypass cache terdampak dan retry"]
  L --> M["Tampilkan hasil"]
  M --> N([Selesai])
```

## WF-007 — Reorder Navigation

```mermaid
flowchart TD
  A([Mulai]) --> B["Buka Navigation Manager"]
  B --> C["Drag item atau pilih Move up/down/parent"]
  C --> D["UI susun ulang secara lokal"]
  D --> E["Tinjau tree baru"]
  E --> F["Simpan"]
  F --> G{"Tree, parent, tujuan, permission valid?"}
  G -- Tidak --> H["Tampilkan item bermasalah; jangan buang perubahan"]
  H --> E
  G -- Ya --> I["BEGIN: update tree + Audit Event + cache invalidation job"]
  I --> J{"Commit berhasil?"}
  J -- Tidak --> H
  J -- Ya --> K["Proses cache invalidation setelah commit; jika gagal bypass cache dan retry"]
  K --> K2["Tampilkan urutan tersimpan"]
  K2 --> L([Selesai])
```

## WF-010 — Update reusable Object

```mermaid
flowchart TD
  A([Mulai]) --> B["Buka Object detail"]
  B --> C["Muat daftar Page yang memakai instance"]
  C --> D["Tampilkan dampak perubahan"]
  D --> E["Edit konfigurasi dan preview"]
  E --> F["Simpan"]
  F --> G{"Schema, referensi, permission valid?"}
  G -- Tidak --> H["Tampilkan error; pertahankan input"]
  H --> E
  G -- Ya --> I["BEGIN: update Object + Audit Event + cache invalidation jobs"]
  I --> J{"Commit berhasil?"}
  J -- Tidak --> H
  J -- Ya --> K["Proses invalidasi setelah commit; bila gagal, bypass cache Page terdampak dan retry"]
  K --> L["Tampilkan hasil"]
  L --> M([Selesai])
```

## WF-011 — Move Page/Object/Media to Trash, Restore, Permanent Purge

```mermaid
flowchart TD
  A([Mulai]) --> B["Pilih item Hapus"]
  B --> C["Periksa permission, target Navigation, dan relasi/pemakaian"]
  C --> D{"Masih direferensikan?"}
  D -- Ya --> E["Tampilkan daftar referensi dan blokir delete"]
  D -- Tidak --> F["Tampilkan konfirmasi destruktif"]
  F --> G{"Pengguna konfirmasi?"}
  G -- Tidak --> H["Batalkan"]
  G -- Ya --> I["BEGIN: set deleted_at/deleted_by; Menu mencakup Submenu; tulis Audit Event + cache job"]
  I --> J{"Commit berhasil?"}
  J -- Tidak --> K["Tampilkan error; data tetap konsisten"]
  J -- Ya --> L["Tampilkan item pada Trash; proses cache invalidation setelah commit"]
  L --> M["Restore: cek konflik dan pulihkan metadata; atau Purge: cek relasi + permission + konfirmasi lalu hard delete"]
  M --> N["Audit Event purge/restore dipertahankan; invalidasi cache pasca-commit"]
```

## WF-012 — Upload media

```mermaid
flowchart TD
  A([Mulai]) --> B["Pilih file"]
  B --> C["Validasi awal browser"]
  C --> D["Upload ke server"]
  D --> E["Validasi MIME, ukuran, nama, permission"]
  E --> F{"Valid?"}
  F -- Tidak --> G["Tolak dan jelaskan alasan"]
  F -- Ya --> H["Simpan binary ke Storage Adapter"]
  H --> I{"Binary tersimpan?"}
  I -- Tidak --> J["Bersihkan file sementara; laporkan gagal"]
  I -- Ya --> K["BEGIN: simpan metadata + Audit Event"]
  K --> L{"Commit berhasil?"}
  L -- Tidak --> M["ROLLBACK dan kompensasi hapus binary"]
  L -- Ya --> N["Tampilkan asset di Library"]
```

## WF-013 — Preview saved Draft

```mermaid
flowchart TD
  A([Mulai]) --> B["Klik Preview pada Page Editor"]
  B --> C{"Ada perubahan lokal belum tersimpan?"}
  C -- Ya --> D{"Simpan atau batalkan preview?"}
  D -- Batal --> E([Kembali ke Editor])
  D -- Simpan --> F["Simpan Draft + Audit Event + cache job dalam transaksi"]
  C -- Tidak --> G["Muat Draft tersimpan"]
  F --> G
  G --> H["Render preview terproteksi; noindex/no-store"]
  H --> I([Selesai])
```

## Catatan

Diagram menggambarkan alur desain, bukan bukti implementasi. Permission, validasi, dan integritas transaksi tetap otoritas server. Jalur login, preview, object create-from-page, account/role, dan integration test dijelaskan dalam Workflow Specification dan Sequence Diagram.
