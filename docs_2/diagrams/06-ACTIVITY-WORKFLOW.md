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
  K -- Ya --> M["Simpan perubahan atomik"]
  M --> N{"Transaksi berhasil?"}
  N -- Tidak --> O["Tampilkan kegagalan dan opsi retry"]
  O --> I
  N -- Ya --> P["Tampilkan status tersimpan"]
  P --> Q([Selesai])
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
  H -- Ya --> J["Transaksi update status + actor + timestamp"]
  J --> K{"Commit berhasil?"}
  K -- Tidak --> X
  K -- Ya --> L["Invalidasi cache publik"]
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
  G -- Ya --> I["Simpan tree atomik"]
  I --> J{"Commit berhasil?"}
  J -- Tidak --> H
  J -- Ya --> K["Tampilkan urutan tersimpan"]
  K --> L([Selesai])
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
  G -- Ya --> I["Commit perubahan Object atomik"]
  I --> J{"Berhasil?"}
  J -- Tidak --> H
  J -- Ya --> K["Invalidasi cache semua Page terdampak"]
  K --> L["Tampilkan hasil"]
  L --> M([Selesai])
```

## WF-011 — Delete Page/Object/Media

```mermaid
flowchart TD
  A([Mulai]) --> B["Pilih item Hapus"]
  B --> C["Periksa permission dan relasi/pemakaian"]
  C --> D{"Masih direferensikan?"}
  D -- Ya --> E["Tampilkan daftar referensi dan blokir delete"]
  D -- Tidak --> F["Tampilkan konfirmasi destruktif"]
  F --> G{"Pengguna konfirmasi?"}
  G -- Tidak --> H["Batalkan"]
  G -- Ya --> I["Hapus dalam transaksi / kompensasi storage"]
  I --> J{"Berhasil?"}
  J -- Tidak --> K["Tampilkan error; data tetap konsisten"]
  J -- Ya --> L["Audit dan feedback sukses"]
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
  I -- Ya --> K["Simpan metadata"]
  K --> L{"Metadata commit?"}
  L -- Tidak --> M["Kompensasi hapus binary"]
  L -- Ya --> N["Tampilkan asset di Library"]
```

## Catatan

Diagram menggambarkan alur desain, bukan bukti implementasi. Permission, validasi, dan integritas transaksi tetap otoritas server. Jalur login, preview, object create-from-page, account/role, dan integration test dijelaskan dalam Workflow Specification dan Sequence Diagram.
