# AGENTS — CMS LT

Aturan kerja AI/kontributor. Baca dokumen relevan sebelum mengubah pekerjaan.

## Aturan
- Kerjakan permintaan secara langsung; jangan mengganti pelaksanaan dengan audit/penjelasan.
- Periksa branch, kondisi file, dan perubahan aktual sebelum mengedit.
- Ikuti instruksi terbaru pemilik dan keputusan berstatus Disetujui.
- Pisahkan fakta, Usulan, Belum diputuskan, Perlu verifikasi, Ditolak, dan Tergantikan.
- Jangan mengarang requirement, data, hasil tes, commit, push, atau deployment.
- Jangan mengubah file di luar ruang lingkup; lindungi data dan pekerjaan yang sudah ada.
- Jika ada kekosongan informasi, nyatakan status dan dampaknya; jangan menyamarkan asumsi.
- Selesaikan irisan fitur yang dapat diuji. Hindari fase administratif panjang tanpa hasil produk.

## Otoritas
1. Instruksi eksplisit terbaru pemilik untuk ruang lingkup terkait.
2. Keputusan terbaru berstatus Disetujui di `KEPUTUSAN.md`.
3. Requirement/definisi produk Disetujui di `PRODUK.md` dan `REQUIREMENTS.md`.
4. Standar teknis Disetujui di `TEKNIS.md`.
5. Usulan dan referensi.

Keputusan disetujui yang mengubah requirement berlaku untuk pekerjaan terdampak; dokumen requirement wajib diselaraskan. Jangan diam-diam memilih saat ada konflik.

## Siklus kerja
Baca konteks → periksa kondisi aktual → ubah seperlunya → jalankan pemeriksaan relevan → tinjau diff → perbarui `PROGRES.md` → laporkan hasil dan bukti.

## Git
- Branch utama: `main`, kecuali repo tujuan menetapkan lain.
- Branch fitur/perbaikan: `feat/<ringkas>` atau `fix/<ringkas>` bila perlu isolasi/review.
- Commit fokus dengan prefix `docs:`, `feat:`, `fix:`, `test:`, atau `refactor:`.
- Jangan force-push, rewrite history, atau menghapus branch tanpa instruksi eksplisit.
- Periksa status dan diff sebelum commit. Klaim commit/push hanya dengan bukti SHA/hasil.

## Batas
CMS LT (LematTeles) proyek tersendiri. Jangan otomatis mewarisi stack, schema, UI, requirement, atau data CMS PPID.
