<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidSettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = service('settings');
        $defaults = [
            'nama_situs' => 'PPID MTsN 4 Jombang',
            'nama_madrasah' => 'MTsN 4 Jombang (MTsN Denanyar)',
            'alamat' => 'Jl. KH. Bisri Syansuri No. 77, Denanyar, Jombang, Jawa Timur',
            'email' => 'mtsnegeri4jombang@gmail.com',
            'telepon' => '(0321) 862263',
            'logo_path' => '',
            'favicon_path' => '',
            'footer_teks' => '',
            'footer_kredit' => 'By : LemahTeles @2026',
            'instagram' => '@mtsn4jombang',
            'youtube' => '',
            'x' => '',
            'facebook' => '',
            'whatsapp' => '',
            'link_sapa' => '',
            'link_permohonan' => '',
            'link_keberatan' => '',
            'link_pengaduan' => '',
            'link_kotak_lapor' => '',
            'link_buku_tamu' => '',
            'tampil_disclaimer_keluar' => true,
            'wp_base_url' => '',
            'wp_endpoint' => '',
            'wp_ttl' => 900,
            'wp_timeout' => 10,
            'wp_jumlah_beranda' => 6,
            'wp_atribusi_teks' => 'Sumber: Portal Berita Madrasah',
            'wp_atribusi_url' => '',
            'sapa_url_sumber' => '',
            'sapa_timeout' => 10,
            'sapa_ttl' => 1800,
            'sapa_jadwal_aktif' => false,
            'sapa_token_cron' => '',
            'sapa_terakhir_sinkron' => '',
            'drive_album_sources' => '',
            'embed_internal_sources' => '',
            'cari_aktif' => true,
            'cari_per_halaman' => 10,
            'cari_cakupan_wp' => true,
            'cari_min_karakter' => 2,
            'seo_judul_default' => 'PPID MTsN 4 Jombang',
            'seo_deskripsi_default' => 'Portal Pejabat Pengelola Informasi dan Dokumentasi MTsN 4 Jombang.',
            'seo_og_default' => '',
            'seo_robots_default' => 'index,follow',
            'landing_hero_background' => '',
            'landing_hero_slides' => json_encode([
                ['judul' => 'Selamat Datang di PPID MTsN 4 Jombang', 'deskripsi' => 'Pusat informasi publik, dokumentasi, dan layanan MTsN 4 Jombang. Konten ini merupakan simulasi dan dapat diubah melalui Dashboard.', 'portal_label' => 'Portal Utama', 'portal_url' => '/', 'manajemen_label' => 'Manajemen', 'manajemen_url' => '/manager'],
                ['judul' => 'Informasi Publik Lebih Mudah Diakses', 'deskripsi' => 'Temukan informasi, publikasi, dan kanal layanan madrasah dalam satu portal. Konten simulasi untuk pengembangan.', 'portal_label' => 'Jelajahi Portal', 'portal_url' => '/', 'manajemen_label' => 'Manajemen', 'manajemen_url' => '/manager'],
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'landing_hero_autoplay' => '7',
            'audit_retensi_hari' => 365,
            'sitemap_ttl' => 3600,
        ];

        foreach ($defaults as $key => $value) {
            $settingKey = 'Ppid.' . $key;
            if ($settings->get($settingKey) === null) {
                $settings->set($settingKey, $value);
            }
        }
    }
}
