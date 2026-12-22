# 07 — Role & Permission Matrix

**Status:** Belum diputuskan; tidak ada role CMS LT yang ditetapkan di dokumen ini.

## 1. Prinsip
- Role berasal dari tanggung jawab nyata.
- Permission menjelaskan tindakan dan resource yang dapat diakses.
- Terapkan prinsip least privilege.
- Sembunyikan kontrol UI bukan pengganti pemeriksaan otorisasi server.
- Hak akses diuji pada UI, endpoint, dan operasi data.
- Perubahan role sensitif harus memiliki prosedur aman dan jejak audit sesuai kebutuhan.

## 2. Permission model
Model RBAC/ABAC atau kombinasi belum dipilih. Pemilihan harus mempertimbangkan kompleksitas organisasi, kebutuhan delegasi, dan granularitas akses.

## 3. Matriks awal

| Modul/Resource | Aksi | Role A | Role B | Catatan |
|---|---|---|---|---|
| Belum ditetapkan | View/Create/Update/Delete/Publish/Manage | TBD | TBD | Jangan isi sebelum role dan modul disepakati |

## 4. Spesifikasi permission
Untuk setiap permission catat ID, resource, aksi, kondisi, scope data, cara enforcement, dan test case.

## 5. Skenario pengujian minimum
- pengguna tanpa login;
- role tidak berhak;
- akses langsung ke URL;
- manipulasi ID/resource;
- perubahan role saat sesi aktif;
- akses lintas unit/tenant bila konsep tersebut berlaku;
- tindakan destruktif dan tindakan administratif.
