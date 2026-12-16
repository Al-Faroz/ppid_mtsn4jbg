<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidRegistrySeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        // Registry definitions follow docs/03 §3.5. These definitions are
        // developer-owned; updating this seeder updates the registry itself.
        $objects = [
            'teks_kaya' => ['Teks Kaya', false, ['judul', 'isi'], ['lebar' => 'full', 'perataan' => 'left']],
            'gambar_tunggal' => ['Gambar Tunggal', false, ['file', 'caption', 'alt'], ['ukuran' => 'medium', 'posisi' => 'center']],
            'galeri' => ['Galeri Gambar', false, ['daftar_gambar'], ['kolom' => 3, 'mode' => 'grid']],
            'file_dokumen' => ['File Dokumen', true, ['judul', 'drive_url', 'mime_type'], ['mode_tampil' => 'unduh', 'label_tombol' => 'Lihat dokumen']],
            'tabel_statis' => ['Tabel Statis', false, ['header', 'baris', 'caption'], ['striped' => true, 'bordered' => true, 'responsif' => true]],
            'callout' => ['Kutipan/Callout', false, ['teks', 'tipe', 'sumber'], ['ikon' => 'info']],
            'datatable' => ['Datatable', true, [], ['kolom' => [], 'filter_tahun' => true, 'filter_kategori' => true, 'search' => true, 'jumlah_baris' => 10, 'mode_aksi' => 'detail', 'kategori_id' => null, 'sumber' => 'sendiri']],
            'daftar_pengumuman' => ['Daftar Pengumuman', true, [], ['jumlah_item' => 5, 'tampilkan_tanggal' => true, 'urut' => 'desc', 'kategori_id' => null]],
            'kalender' => ['Kalender', true, [], ['mode' => 'kalender', 'bulan_awal' => 'current', 'kategori_id' => null]],
            'statistik' => ['Statistik/Angka', false, ['label', 'nilai', 'satuan'], ['ukuran' => 'medium', 'warna' => 'default', 'ikon' => null]],
            'grafik' => ['Grafik', false, ['sumber'], ['jenis' => 'line', 'metrik' => [], 'judul' => '', 'tinggi' => 300]],
            'tombol_cta' => ['Tombol CTA', false, ['label', 'url'], ['gaya' => 'primary', 'buka_tab_baru' => false, 'disclaimer_keluar' => true]],
            'kartu_tautan' => ['Kartu Tautan', false, ['judul', 'deskripsi', 'ikon', 'url'], ['warna' => 'default', 'buka_tab_baru' => false]],
            'daftar_tautan' => ['Daftar Tautan', false, ['label', 'url'], ['tampilan' => 'list', 'ikon' => true]],
            'tree' => ['Tree/Bagan', false, ['sumber'], ['mode' => 'hierarki', 'tampilkan_foto' => true]],
            'accordion' => ['Accordion/Tab', false, ['judul', 'isi'], ['mode' => 'accordion', 'default_buka' => false]],
            'langkah' => ['Langkah-langkah', false, ['daftar_langkah'], ['mode' => 'list', 'bernomor' => true]],
            'feed_wp' => ['Feed WordPress', false, ['sumber'], ['jumlah_item' => 3, 'tampilkan_gambar' => true, 'mode' => 'grid']],
            'embed_drive' => ['Embed Drive', false, ['drive_url'], ['mode' => 'pratinjau']],
            'profil_pejabat' => ['Profil Pejabat', false, ['sumber'], ['tampilan' => 'kartu', 'ukuran_foto' => 'medium']],
            'maklumat' => ['Maklumat Pelayanan', false, ['file', 'judul'], ['mode' => 'pratinjau']],
            'placeholder' => ['Placeholder', false, ['judul', 'pesan'], ['tampilkan_tombol_kembali' => true]],
            'breadcrumb' => ['Breadcrumb', false, [], []],
            'hasil_pencarian' => ['Halaman Hasil Pencarian', false, [], []],
        ];

        foreach ($objects as $code => [$name, $container, $fields, $config]) {
            $this->upsert($db, 'jenis_objek', 'kode', $code, [
                'kode' => $code,
                'nama' => $name,
                'template_render' => $code,
                'skema_field' => json_encode(['fields' => $fields], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'konfigurasi_default' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'kontainer' => $container ? 1 : 0,
                'aktif' => 1,
                'updated_at' => $now,
            ]);
        }

        $contentTypes = [
            'fulltext' => ['Full Text', ['teks_kaya', 'profil_pejabat'], 0, 0, 0, 'internal'],
            'fulltext_file' => ['Full Text + File', ['teks_kaya', 'file_dokumen'], 1, 0, 1, 'internal'],
            'fulltext_foto' => ['Full Text + Foto', ['teks_kaya', 'galeri'], 1, 0, 0, 'internal'],
            'fulltext_link' => ['Full Text + Link', ['teks_kaya', 'tombol_cta'], 0, 0, 0, 'internal'],
            'fulltext_foto_link' => ['Full Text + Foto + Link', ['teks_kaya', 'galeri', 'tombol_cta'], 1, 0, 0, 'internal'],
            'fulltext_tabel' => ['Full Text + Tabel', ['teks_kaya', 'tabel_statis'], 0, 0, 0, 'internal'],
            'tree' => ['Tree Diagram', ['tree'], 0, 0, 0, 'internal'],
            'datatable' => ['Datatable', ['datatable'], 1, 1, 1, 'internal'],
            'post' => ['Post / Pengumuman', ['daftar_pengumuman'], 0, 1, 1, 'internal'],
            'kalender' => ['Kalender', ['kalender'], 0, 1, 1, 'internal'],
            'file_pdf' => ['File PDF/Gambar', ['file_dokumen'], 1, 0, 0, 'drive'],
            'placeholder' => ['Placeholder', ['placeholder'], 0, 0, 0, 'internal'],
            'landing' => ['Landing Page', [], 0, 0, 0, 'internal'],
        ];

        foreach ($contentTypes as $code => [$name, $allowed, $file, $category, $year, $source]) {
            $this->upsert($db, 'jenis_konten', 'kode', $code, [
                'kode' => $code,
                'nama' => $name,
                'template_render' => $code,
                'objek_diizinkan' => json_encode($allowed, JSON_UNESCAPED_UNICODE),
                'butuh_file' => $file,
                'butuh_kategori' => $category,
                'butuh_tahun' => $year,
                'sumber_data' => $source,
                'aktif' => 1,
                'updated_at' => $now,
            ]);
        }
    }

    private function upsert($db, string $table, string $key, string $value, array $data): void
    {
        $existing = $db->table($table)->where($key, $value)->get()->getRowArray();

        if ($existing) {
            $db->table($table)->where('id', $existing['id'])->update($data);
            return;
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        $db->table($table)->insert($data);
    }
}
