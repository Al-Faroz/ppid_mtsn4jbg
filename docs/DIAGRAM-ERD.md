# ERD — Database PPID

> Diagram ini diturunkan dari Bagian 71 `docs/Catatan_siANJING.md`, berdasarkan dump struktur `ppid (26).sql` tanggal 22 Desember 2026 (MariaDB 10.4.32). Hanya relasi foreign key yang benar-benar tercantum dalam dump yang digambar.

## Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o{ auth_groups_users : "user_id"
    users ||--o{ auth_identities : "user_id"
    users ||--o{ auth_permissions_users : "user_id"
    users ||--o{ auth_remember_tokens : "user_id"

    file o|--o{ halaman : "og_file_id"
    halaman ||--o{ halaman_blok : "halaman_id"
    objek o|--o{ halaman_blok : "objek_id"
    halaman_blok ||--o{ halaman_blok_media : "halaman_blok_id"
    file ||--o{ halaman_blok_media : "file_id"

    jenis_objek ||--o{ objek : "jenis_objek_id"
    objek ||--o{ item_konten : "objek_id"
    tahun o|--o{ item_konten : "tahun_id"
    file o|--o{ item_konten : "file_id"

    halaman o|--o{ menu : "halaman_id"
    menu ||--o{ sub_menu : "menu_id"
    halaman ||--o{ sub_menu : "halaman_id"

    struktur_organisasi o|--o{ struktur_organisasi : "parent_id"
    file o|--o{ struktur_organisasi : "foto_file_id"
```

## Kelompok tabel

| Kelompok | Tabel | Peran menurut catatan skema |
|---|---|---|
| Struktur halaman | `halaman`, `halaman_blok`, `halaman_blok_media` | Halaman, susunan blok, dan media blok |
| Registry objek | `jenis_objek`, `objek`, `item_konten`, `tahun` | Jenis objek, instance objek, item konten, dan tahun |
| Media | `file` | Metadata file lokal/Drive |
| Navigasi | `menu`, `sub_menu` | Menu dan submenu yang dapat mengarah ke halaman |
| Profil organisasi | `struktur_organisasi` | Struktur jabatan hierarkis dan foto |
| SEO/pencarian | `indeks_pencarian`, `redirect` | Indeks pencarian polimorfik dan redirect |
| WordPress | `wp_cache_post`, `wp_log_sinkron` | Cache berita dan log sinkronisasi |
| SAPA | `sapa_metrik`, `sapa_log_sinkron` | Snapshot metrik dan log sinkronisasi |
| Audit | `log_audit` | Log aksi; kolom `user_id` tidak memiliki FK |
| Autentikasi Shield | `users`, `auth_groups_users`, `auth_identities`, `auth_logins`, `auth_permissions_users`, `auth_remember_tokens`, `auth_token_logins` | Akun, grup, identitas, login, permission, token |
| Infrastruktur | `settings`, `migrations`, `factories` | Pengaturan, migration ledger, dan fixture |

Jumlah tabel pada dump: **27**.

## Batasan relasi

- `indeks_pencarian.entitas_id` bersifat polimorfik; `tipe` menentukan apakah targetnya halaman, item, atau data WordPress. Tidak ada FK ke tabel target.
- `halaman_blok.objek_id` nullable; blok dapat berupa Teks Kaya atau referensi objek.
- Kolom `dibuat_oleh` / `diubah_oleh` pada beberapa tabel berpotensi menunjuk `users.id`, tetapi tidak memiliki FK pada dump.
- `log_audit.user_id`, `sapa_log_sinkron.user_id`, `wp_log_sinkron.user_id`, `auth_logins.user_id`, dan `auth_token_logins.user_id` tidak memiliki FK pada dump.
- Diagram tidak memasukkan relasi yang hanya diduga dari nama kolom.

**Sumber rinci:** `docs/Catatan_siANJING.md` Bagian 71. Diagram ini dokumentasi skema aktual, bukan usulan perubahan database.
