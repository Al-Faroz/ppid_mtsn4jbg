> **ARSIP SPESIFIKASI v2.4:** Dokumen ini dipertahankan untuk riwayat dan bahan audit. Jika berbeda dengan [MASTER-CMS-v3.0.md](MASTER-CMS-v3.0.md), Master v3.0 yang berlaku. Jangan implementasikan ketentuan di sini tanpa rekonsiliasi terhadap v3.0.

# 13 — Kontrak Integrasi (Drive, WordPress, SAPA)

> Versi 2.4 · **Drive = final.** **WP dan SAPA = ASUMSI** (bertanda ⚠) sampai pemilik proyek memberi contoh respons asli (OQ-22). Selama itu, bangun adapter sesuai antarmuka di bawah dan uji dengan data dummy; mengganti asumsi tidak boleh mengubah antarmuka.

## 13.1 Google Drive (final)

Tidak ada API/OAuth. CMS hanya mengurai URL yang ditempel admin.

**Domain yang diterima:** `drive.google.com`, `docs.google.com`. Skema harus `https`.

**Pola URL → ID** (ID = `[A-Za-z0-9_-]{20,}`):

| Pola | Contoh |
|---|---|
| `/file/d/{ID}/…` | `https://drive.google.com/file/d/ABC…/view?usp=sharing` |
| `/open?id={ID}` | `https://drive.google.com/open?id=ABC…` |
| `/uc?id={ID}` atau `?export=download&id={ID}` | `https://drive.google.com/uc?export=download&id=ABC…` |
| `docs.google.com/(document\|spreadsheets\|presentation)/d/{ID}/…` | dokumen asli Google (hanya lihat, tanpa unduh langsung) |

Tautan folder (`/drive/folders/…`), domain lain, dan URL tanpa ID → **ditolak** dengan pesan jelas.

**URL turunan yang disimpan di tabel `file`:**

| Kolom | Nilai |
|---|---|
| `drive_file_id` | `{ID}` |
| `drive_url` | URL asli dari admin |
| `view_url` | `https://drive.google.com/file/d/{ID}/view` |
| (embed) | `https://drive.google.com/file/d/{ID}/preview` (iframe pratinjau; dibentuk saat render) |
| `download_url` | `https://drive.google.com/uc?export=download&id={ID}` |
| `mime_type` | **Dipilih admin** dari daftar (pdf, docx, xlsx, gambar, lainnya), karena tanpa API metadata tidak bisa dibaca |

**Cek Link:** request HEAD (fallback GET) ke `view_url`, timeout 10 detik, ikuti maksimal 3 redirect. HTTP 200 → `ok`. 404/403/halaman login/timeout → `mati`. Hasil + waktu disimpan; tidak ada pengecekan terjadwal.

**Frontend:** iframe preview hanya dari `drive.google.com`/`docs.google.com`; tombol unduh memakai `download_url`; `rel="noopener noreferrer"`.

## 13.2 WordPress (RKX API Studio) ⚠

**Endpoint** ⚠: `{wp_base_url}/wp-json/rkx-api-studio/v1/{wp_endpoint}` (kedua nilai dari Setting).

**Parameter** ⚠: `per_page`, `tag`/`category` (opsional). Tanpa paginasi (hanya grid Beranda).

**Respons yang diharapkan** ⚠ (array JSON):

```json
[
  {
    "id": 123,
    "title": "Judul artikel",
    "excerpt": "Ringkasan tanpa/dengan HTML",
    "link": "https://portal-berita.example/judul-artikel/",
    "date": "2026-12-01T08:00:00+07:00",
    "featured_image": "https://portal-berita.example/wp-content/uploads/2026/12/a.jpg"
  }
]
```

**Validasi per item:** wajib `id` (int), `title` (string tidak kosong), `link` (`http`/`https`), `date` (bisa di-parse). Item gagal validasi dilewati dan dicatat di log. `title` dan `excerpt`: buang tag HTML, decode entity, lalu simpan teks polos.

**Pemetaan ke `wp_cache_post`:** `id→wp_id`, `title→judul`, `excerpt→ringkasan`, `link→tautan`, `date→tanggal_terbit`, `featured_image→gambar_url_asli`.

**Cache gambar:** hanya `http/https`; maks 5 MB; validasi MIME dengan `getimagesize`; resize sisi terpanjang 800 px; re-encode webp/jpg; simpan `uploads/wp-cache/{wp_id}.{ext}` → `gambar_path_lokal`. Gagal/tidak ada → placeholder.

**Alur sinkron:** (1) ambil dari API (timeout 10 detik) → (2) validasi → (3) perbarui `wp_cache_post` + file cache CI4 + `indeks_pencarian` (tipe `wp`) → (4) catat `wp_log_sinkron`. Gagal → cache lama dipakai; tanpa cache → empty state.

**Antarmuka kode (tetap):**

```php
interface WpClientInterface {
    /** @return array<int, array{id:int,title:string,excerpt:string,link:string,date:string,image:?string}> */
    public function ambilPost(int $jumlah, array $filter = []): array;
}
```

Setting terkait: `wp_base_url`, `wp_endpoint`, `wp_ttl`, `wp_timeout`, `wp_jumlah_beranda`, `wp_atribusi_teks`, `wp_atribusi_url`.

## 13.3 SAPA ⚠

**Antarmuka kode (tetap):**

```php
interface SapaAdapterInterface {
    /** @return array<int, array{kunci:string,label:?string,nilai:int|float|null,satuan:?string}> */
    public function ambilMetrik(): array;
}
```

**Implementasi:**

| Kelas | Kapan dipakai |
|---|---|
| `SapaDummyAdapter` | **Default sampai OQ-22 dijawab** (data contoh tetap) |
| `SapaApiAdapter` | Jika SAPA punya API JSON |
| `SapaScrapeAdapter` | Jika tidak ada API (butuh `symfony/dom-crawler`) |

**Alur sinkron** (manual lewat tombol admin, dan terjadwal lewat `/cron/sapa/{token}`):

1. Panggil `ambilMetrik()` (timeout 10 detik).
2. Dalam satu transaksi: untuk tiap hasil, cocokkan `sapa_metrik.kunci_sumber`; perbarui `nilai`, `satuan`, `disinkron_pada`. Kunci yang tidak dikenal **diabaikan** (admin yang menambah metrik).
3. Metrik yang tidak ada di respons **mempertahankan nilai lama**.
4. Catat `sapa_log_sinkron` (sukses/gagal, jumlah, pesan, durasi).
5. Gagal total → data lama tetap; tanggal sinkron terakhir tidak berubah.

**Beranda saja:** metrik `tampil_beranda = 1` dan `aktif = 1`, urut `urutan`: angka besar + grafik bar; keterangan "Data per {tanggal sinkron terakhir}". Grafik dan Number Card Content pada Halaman tidak memakai adapter/SAPA; kontennya diisi manual melalui editor CMS.

### Data yang saya butuhkan dari pemilik proyek (OQ-22)

- [ ] Apakah SAPA punya API? URL, metode, autentikasi, contoh respons.
- [ ] Jika tanpa API: URL halaman dan bagian HTML yang berisi angka.
- [ ] Daftar metrik awal (kunci di SAPA, label, satuan).
- [ ] Contoh respons asli endpoint RKX API Studio (satu item cukup).
- [ ] Nama endpoint WP, dan apakah tersedia filter tag/kategori.

## 13.4 Link Eksternal & Web-cron

- **Validasi URL link eksternal:** hanya `http`/`https`; host tidak kosong; tolak `javascript:`, `data:`, `vbscript:`, dan skema lain; panjang maks 500.
- **Render:** `rel="noopener noreferrer"`; `target="_blank"` jika opsi tab baru; disclaimer "Anda akan keluar dari situs PPID" bila diaktifkan.
- **Web-cron:** `GET /cron/sapa/{token}`; token dari Setting `sapa_token_cron` (minimal 32 karakter acak); bandingkan dengan `hash_equals`; salah token → 404 tanpa pesan; jawaban sukses hanya `OK`.
