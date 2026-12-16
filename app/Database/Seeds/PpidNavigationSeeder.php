<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidNavigationSeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        $menus = [
            ['1', 'BERANDA', 1, '1'],
            ['2', 'PROFIL', 2, null],
            ['3', 'DAFTAR INFORMASI', 3, null],
            ['4', 'INFORMASI PUBLIK', 4, null],
            ['5', 'REGULASI', 5, '5'],
            ['6', 'LAYANAN INFORMASI', 6, null],
            ['7', 'STANDAR LAYANAN', 7, null],
            ['8', 'KONTAK DAN FASILITAS', 8, null],
        ];

        $menuIds = [];
        foreach ($menus as [$code, $name, $order, $directPageCode]) {
            $pageId = null;
            if ($directPageCode !== null) {
                $page = $db->table('halaman')->where('kode', $directPageCode)->get()->getRowArray();
                $pageId = $page ? (int) $page['id'] : null;
            }

            $existing = $db->table('menu')->where('kode', $code)->get()->getRowArray();
            $data = ['kode' => $code, 'nama' => $name, 'halaman_id' => $pageId, 'urutan' => $order, 'aktif' => 1, 'updated_at' => $now];
            if ($existing) {
                $menuIds[$code] = (int) $existing['id'];
            } else {
                $data['created_at'] = $now;
                $db->table('menu')->insert($data);
                $menuIds[$code] = (int) $db->insertID();
            }
        }

        $subMenus = [
            ['2', '2.A', 'Profil PPID', 'profil-ppid'],
            ['2', '2.B', 'Profil Pejabat', 'profil-pejabat'],
            ['2', '2.C', 'Visi, Misi, dan Moto', 'visi-misi-moto'],
            ['2', '2.D', 'Tugas dan Fungsi', 'tugas-fungsi'],
            ['2', '2.E', 'Struktur Organisasi', 'struktur-organisasi'],
            ['2', '2.F', 'SK Tim Pengelola PPID', 'sk-tim-pengelola-ppid'],
            ['3', '3.A', 'Daftar Informasi Publik (DIP)', 'daftar-informasi-publik'],
            ['3', '3.B', 'Daftar Informasi yang Dikecualikan (DIK)', 'daftar-informasi-dikecualikan'],
            ['4', '4.A', 'Informasi Berkala', 'informasi-berkala'],
            ['4', '4.B', 'Informasi Serta Merta', 'informasi-serta-merta'],
            ['4', '4.C', 'Informasi Tersedia Setiap Saat', 'informasi-setiap-saat'],
            ['4', '4.D', 'Rencana dan Anggaran', 'rencana-anggaran'],
            ['4', '4.E', 'Laporan', 'laporan'],
            ['4', '4.F', 'Agenda Kegiatan', 'agenda-kegiatan'],
            ['4', '4.G', 'Statistik Madrasah', 'statistik-madrasah'],
            ['4', '4.H', 'Pengadaan Barang/Jasa', 'pengadaan-barang-jasa'],
            ['6', '6.A', 'Tata Cara Permohonan Informasi', 'tata-cara-permohonan'],
            ['6', '6.B', 'Tata Cara Pengajuan Keberatan', 'tata-cara-keberatan'],
            ['6', '6.C', 'Tata Cara Sengketa Informasi', 'tata-cara-sengketa'],
            ['6', '6.D', 'SOP Layanan', 'sop-layanan'],
            ['6', '6.E', 'Tata Cara Pengaduan Masyarakat dan Whistleblowing', 'tata-cara-pengaduan'],
            ['6', '6.F', 'Layanan Ramah Disabilitas dan Kelompok Rentan', 'layanan-ramah-disabilitas'],
            ['7', '7.A', 'Maklumat Pelayanan', 'maklumat-pelayanan'],
            ['7', '7.B', 'Jadwal Pelayanan', 'jadwal-pelayanan'],
            ['7', '7.C', 'Biaya/Tarif Layanan', 'biaya-layanan'],
            ['7', '7.D', 'Standar Pelayanan', 'standar-pelayanan'],
            ['7', '7.E', 'Arah Kebijakan Layanan', 'arah-kebijakan-layanan'],
            ['7', '7.F', '(Strategi dan Metode PPEM)', 'strategi-metode'],
            ['8', '8.A', 'Kontak dan Kanal Layanan', 'kontak'],
            ['8', '8.B', 'Kotak Lapor', 'kotak-lapor'],
            ['8', '8.C', 'Ruang Layanan dan Buku Tamu', 'ruang-layanan-buku-tamu'],
            ['8', '8.D', 'Papan Informasi dan Kehadiran Pejabat', 'papan-informasi'],
            ['8', '8.E', 'Media Informasi Offline', 'media-informasi-offline'],
        ];

        $groupOrders = [];
        foreach ($subMenus as [$parentCode, $code, $name, $slug]) {
            $groupOrders[$parentCode] = ($groupOrders[$parentCode] ?? 0) + 1;
            $page = $db->table('halaman')->where('kode', $code)->get()->getRowArray();
            if (! $page) {
                throw new \RuntimeException("Halaman untuk sub-menu {$code} tidak ditemukan.");
            }

            $existing = $db->table('sub_menu')->where('kode', $code)->get()->getRowArray();
            $data = [
                'menu_id' => $menuIds[$parentCode],
                'kode' => $code,
                'nama' => $name,
                'halaman_id' => (int) $page['id'],
                'urutan' => $groupOrders[$parentCode],
                'aktif' => in_array($code, ['4.H', '7.F'], true) ? 0 : 1,
                'updated_at' => $now,
            ];

            if (! $existing) {
                $data['created_at'] = $now;
                $db->table('sub_menu')->insert($data);
            }
        }
    }
}
