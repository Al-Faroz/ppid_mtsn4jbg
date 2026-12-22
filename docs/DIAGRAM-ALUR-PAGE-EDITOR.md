# Flowchart — Alur Simpan Page Editor

> Alur ini merangkum method `HalamanController::saveEditor()` dan operasi `PageBlockService` yang dijelaskan dalam `docs/Catatan_siANJING.md`. Diagram tidak menambahkan proses yang tidak tercatat.

## Alur perubahan blok

```mermaid
flowchart TD
    Start([POST aksi dari Page Editor]) --> Load["HalamanController::saveEditor(id)"]
    Load --> PageCheck["Validasi halaman aktif / belum terhapus"]
    PageCheck --> PageLock["Mulai transaksi dan lock row halaman<br/>FOR UPDATE"]
    PageLock --> Action{"Jenis aksi"}

    Action -->|add_text| AddText["PageBlockService<br/>buat blok Teks Kaya"]
    Action -->|attach_object| Attach["PageBlockService<br/>validasi override dan referensi objek"]
    Action -->|save_text| SaveText["PageBlockService<br/>sanitasi HTML dan perbarui teks/media"]
    Action -->|toggle| Toggle["PageBlockService<br/>ubah status aktif blok"]
    Action -->|delete| Delete["PageBlockService<br/>soft delete dan nonaktifkan blok"]
    Action -->|restore| Restore["PageBlockService<br/>validasi ulang referensi lalu pulihkan blok"]
    Action -->|move| Move["PageBlockService<br/>validasi himpunan ID dan tulis ulang urutan"]

    AddText --> Audit["AuditLogger mencatat aksi"]
    Attach --> Audit
    SaveText --> Audit
    Toggle --> Audit
    Delete --> Audit
    Restore --> Audit
    Move --> Audit

    Audit --> Commit["Commit transaksi"]
    Commit --> Success["Kembali ke halaman editor<br/>dengan hasil aksi"]

    PageCheck -->|Gagal| Reject["Aksi ditolak / pesan error"]
    PageLock -->|Exception| Rollback["Rollback transaksi"]
    AddText -->|Exception| Rollback
    Attach -->|Exception| Rollback
    SaveText -->|Exception| Rollback
    Toggle -->|Exception| Rollback
    Delete -->|Exception| Rollback
    Restore -->|Exception| Rollback
    Move -->|Exception| Rollback
    Rollback --> Error["Kembali ke editor dengan pesan kegagalan"]
```

## Ketentuan yang berlaku pada operasi

1. Halaman harus aktif dan belum soft-deleted. Controller mengunci row halaman agar perubahan editor terserialisasi terhadap soft delete.
2. Penempatan konten tetap menggunakan tabel `halaman_blok`; tidak ada model penempatan paralel.
3. `attach_object` hanya dapat memasang objek dan jenis yang aktif serta termasuk allowlist tipe CMS.
4. Teks Kaya disanitasi saat penyimpanan. Media inline harus mengacu pada file Media Library lokal aktif dengan MIME gambar yang diizinkan.
5. `move` harus mengirim ID unik yang tepat sama dengan seluruh blok aktif milik halaman; urutan ditulis ulang mulai dari 1.
6. Soft delete blok juga menonaktifkan blok. Restore memvalidasi ulang objek/jenis atau media inline sebelum mengaktifkan kembali blok.
7. Aksi dicatat melalui AuditLogger. Exception menyebabkan rollback dan pesan kegagalan dikembalikan ke editor.

**Rujukan:** Bagian 18 (`HalamanController.php`), Bagian 24 (`PageBlockService.php`), dan Bagian 37 (`manager/halaman/editor.php`).
