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
            'wp_jumlah_beranda' => 3,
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
            'hero_judul' => 'Selamat Datang di PPID MTsN 4 Jombang',
            'hero_teks' => 'Akses informasi publik madrasah secara mudah, terbuka, dan bertanggung jawab.',
            'hero_tombol1_label' => 'Cari Informasi',
            'hero_tombol1_url' => '/info-publikasi',
            'hero_tombol2_label' => 'Akses Layanan',
            'hero_tombol2_url' => '/layanan',
            'landing_slot_order' => "hero\nlayanan\nberita\nstatistik\nkontak",
            'cari_aktif' => true,
            'cari_per_halaman' => 10,
            'cari_cakupan_wp' => true,
            'cari_min_karakter' => 2,
            'seo_judul_default' => 'PPID MTsN 4 Jombang',
            'seo_deskripsi_default' => 'Portal Pejabat Pengelola Informasi dan Dokumentasi MTsN 4 Jombang.',
            'seo_og_default' => '',
            'seo_robots_default' => 'index,follow',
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
