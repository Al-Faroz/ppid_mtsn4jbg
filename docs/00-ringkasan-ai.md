# 00 — Ringkasan dan Peta Master Dokumen

> **Master CMS v3.0 — 18 Desember 2026.** Acuan normatif: [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md).

## Sumber kebenaran
- Spesifikasi normatif sistem: [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md).
- Progres aktif: [STATUS.md](STATUS.md).\n- Rencana implementasi v3.0: [PLAN-REFACTORING-v3.0.md](PLAN-REFACTORING-v3.0.md).
- Pertanyaan/data menunggu: [OPEN-QUESTIONS.md](OPEN-QUESTIONS.md).
- Riwayat: [CHANGELOG.md](CHANGELOG.md).
- Dokumen spesifikasi v2.4 lainnya dipertahankan sebagai arsip/referensi. Jika bertentangan dengan v3.0, v3.0 berlaku.
- [11-struktur-menu-halaman.md](11-struktur-menu-halaman.md) adalah rancangan seed lama dan tidak boleh dipakai untuk seed konten baru. Pemilik proyek menyusun rancangan isi website secara terpisah.

## Keputusan inti
1. CMS dibangun lebih dahulu; konten website diisi setelah CMS diterima.
2. Setiap halaman dinamis baru otomatis memiliki editor Teks Kaya.
3. Gambar dapat disisipkan langsung di dalam Teks Kaya.
4. Editor berbasis blok; objek khusus: CTA, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal.
5. Album Foto memakai folder Drive internal tepercaya dan sinkronisasi otomatis.
6. Embed Internal menampilkan subdomain/aplikasi madrasah melalui iframe yang dibatasi allowlist.
7. Fase 1 mencakup template Landing Page dengan data dummy. Saat data nyata diperlukan, minta kepada pemilik proyek.
8. Pemilik proyek menyusun sendiri rancangan isi dan naskah setiap halaman.
9. Data konten lama disusun ulang hanya setelah audit repository/dump SQL dan Plan Refactoring disetujui.
10. Pola Git: edit main → commit/push → pemilik proyek pull/test → evaluasi/perbaikan → acceptance.

## Urutan wajib
1. Penyusunan ulang Master Dokumen.
2. Audit repository aktual (`app/`, `public/`, `tests/`, konfigurasi, database, seeder) dan dump SQL.
3. Plan Refactoring.
4. Implementasi CMS bertahap.
5. Pengisian konten website berdasarkan rancangan pemilik proyek.

**Tahap 1 tidak mencakup audit kode, perubahan kode, perubahan schema, atau reset data.** Audit dimulai setelah Master v3.0 disetujui.
