<?php

namespace App\Controllers;

use App\Services\PageRendererService;
use App\Services\SapaStatisticsSyncService;
use App\Services\WordPressNewsSyncService;

class Home extends BaseController
{
    public function index()
    {
        $renderer = new PageRendererService();
        $landing = $renderer->findLandingPage();
        if (!$landing) {
            return $this->response->setBody(view('public/landing_empty'));
        }

        $settings = service('settings');
        $get = static fn (string $key, string $default = ''): string => (string) ($settings->get('Ppid.' . $key) ?? $default);
        $order = preg_split('/\R/u', $get('landing_slot_order', "hero\nlayanan\nberita\nstatistik\nkontak")) ?: [];
        $allowed = ['hero', 'layanan', 'berita', 'statistik', 'kontak'];
        $slots = array_values(array_filter(array_map('trim', $order), static fn ($slot) => in_array($slot, $allowed, true)));
        if (!in_array('hero', $slots, true)) {
            array_unshift($slots, 'hero');
        }

        $sapaSync = new SapaStatisticsSyncService();
        $sapaMetrics = $sapaSync->cachedMetrics();
        $wpSync = new WordPressNewsSyncService();
        $wpPosts = $wpSync->cachedPosts((int) $get('wp_jumlah_beranda', '3'));

        return $this->response->setBody(view('public/landing', [
            'page' => $landing,
            'navigation' => $renderer->navigation(),
            'blocks' => $renderer->blocksForPage((int) $landing['id']),
            'slots' => array_values(array_unique($slots)),
            'sapa_metrics' => $sapaMetrics,
            'sapa_last_synced' => $get('sapa_terakhir_sinkron'),
            'wp_posts' => $wpPosts,
            'wp_attribution' => $get('wp_atribusi_teks', 'Sumber: Portal Berita Madrasah'),
            'seo' => [
                'title' => $get('seo_judul_default', 'PPID MTsN 4 Jombang'),
                'description' => $get('seo_deskripsi_default'),
                'robots' => $get('seo_robots_default', 'index,follow'),
                'image' => $get('seo_og_default'),
            ],
            'settings' => [
                'nama_situs' => $get('nama_situs', 'PPID MTsN 4 Jombang'),
                'nama_madrasah' => $get('nama_madrasah', 'MTsN 4 Jombang'),
                'alamat' => $get('alamat'),
                'email' => $get('email'),
                'telepon' => $get('telepon'),
                'hero_judul' => $get('hero_judul', $landing['judul']),
                'hero_teks' => $get('hero_teks', $landing['ringkasan'] ?? ''),
                'hero_tombol1_label' => $get('hero_tombol1_label'),
                'hero_tombol1_url' => $get('hero_tombol1_url'),
                'hero_tombol2_label' => $get('hero_tombol2_label'),
                'hero_tombol2_url' => $get('hero_tombol2_url'),
                'link_sapa' => $get('link_sapa'),
                'link_permohonan' => $get('link_permohonan'),
                'link_keberatan' => $get('link_keberatan'),
                'link_pengaduan' => $get('link_pengaduan'),
                'instagram' => $get('instagram'),
                'youtube' => $get('youtube'),
                'facebook' => $get('facebook'),
                'whatsapp' => $get('whatsapp'),
                'x' => $get('x'),
                'footer_teks' => $get('footer_teks'),
            ],
        ]));
    }
}
