# 06 — Workflow Specification

**Status:** Kerangka; workflow aktual menunggu pemetaan kebutuhan.

## 1. Tujuan
Menjelaskan bagaimana aktor menyelesaikan pekerjaan melalui CMS LT dari pemicu hingga hasil.

## 2. Format workflow
Setiap workflow wajib memuat:
- ID dan nama;
- tujuan;
- aktor dan hak akses;
- prasyarat;
- trigger;
- alur utama langkah demi langkah;
- keputusan/percabangan;
- validasi;
- alur alternatif;
- penanganan kegagalan;
- perubahan data;
- notifikasi/umpan balik;
- audit trail bila diperlukan;
- postcondition;
- acceptance criteria.

## 3. Register workflow

| ID | Nama workflow | Aktor | Modul | Status |
|---|---|---|---|---|
| WF-001 | Belum ditentukan | TBD | TBD | Belum diputuskan |

## 4. Checklist pola kerja yang perlu ditelusuri
- login/logout dan pemulihan akses;
- membuat, melihat, mengubah, mengarsipkan, atau menghapus data;
- publikasi/persetujuan bila diperlukan;
- pencarian dan pemilihan data;
- unggah dan pengelolaan file;
- pengaturan hak akses;
- integrasi dan kegagalan integrasi;
- ekspor/impor bila dibutuhkan.

## 5. Aturan
Workflow tidak boleh disimpulkan hanya dari struktur menu atau nama tombol. Alur harus divalidasi dengan pengguna dan aturan bisnis.
