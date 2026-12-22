# 10 — Data & Content Rules

**Status:** Kerangka; model data dan kebijakan konten belum ditetapkan.

## 1. Tujuan
Mendefinisikan bagaimana data dibuat, divalidasi, disimpan, diubah, ditampilkan, diarsipkan, dan dihapus.

## 2. Inventaris entitas
Entitas bisnis belum ditentukan. Jangan membuat ERD final sebelum requirement dan workflow selesai dipetakan.

## 3. Aturan per entitas
Untuk setiap entitas catat:
- nama dan tujuan;
- atribut, tipe, panjang, nullable, default;
- primary/foreign key dan constraint;
- aturan validasi;
- relasi dan cardinality;
- status/lifecycle;
- pemilik data dan scope akses;
- audit fields;
- retensi dan penghapusan;
- sensitivitas dan klasifikasi;
- kebutuhan indeks dan volume.

## 4. Aturan konten
Tentukan format konten, sanitasi, media, metadata, slug/identifier, versi, status, jadwal, publikasi, dan hak penggunaan berdasarkan kebutuhan produk.

## 5. Data contoh dan fixture
- Data fixture hanya untuk pengujian dan harus terisolasi.
- Data contoh tidak boleh terlihat seperti data resmi/produksi.
- Empty state harus digunakan bila data belum tersedia.
- Dilarang mengarang data nyata, statistik, identitas, atau dokumen resmi.

## 6. Integritas dan operasi
Definisikan transaksi, concurrency, uniqueness, referential integrity, import/export, backup/restore, dan prosedur koreksi data.

## 7. Privasi
Identifikasi data pribadi/sensitif, dasar pengumpulan, minimisasi, akses, retensi, penghapusan, dan logging yang aman.
