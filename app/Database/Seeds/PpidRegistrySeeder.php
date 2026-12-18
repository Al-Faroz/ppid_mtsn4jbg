<?php

namespace App\\Database\\Seeds;

use CodeIgniter\\Database\\Seeder;

class PpidRegistrySeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        // Registry aktif CMS v3.0. Semua instance tetap disimpan di tabel
        // "objek"; jenis_objek hanya mendefinisikan tipe dan kontrak payload.
        // Jenis lama dipertahankan untuk kompatibilitas data, tetapi dinonaktifkan.
        $objects = [
            'tombol_cta' => [
                'Tombol CTA',
                false,
                ['label', 'url'],
                ['gaya' => 'primary', 'buka_tab_baru' => false, 'disclaimer_keluar' => true],
            ],
            'datatable' => [
                'Datatable',
                true,
                [],
                [
                    'profil_dokumen' => 'tanpa_dokumen',
                    'kolom' => [],
                    'filter_tahun' => true,
                    'filter_kategori' => true,
                    'search' => true,
                    'jumlah_baris' => 10,
                    'mode_aksi' => 'detail',
                    'kategori_id' => null,
                    'sumber' => 'sendiri',
                ],
            ],
            'grafik' => [
                'Grafik',
                false,
                ['judul', 'jenis', 'label', 'nilai'],
                ['jenis' => 'bar', 'warna' => 'emerald', 'tinggi' => 300],
            ],
            'statistik' => [
                'Number Card Content',
                false,
                ['label', 'nilai', 'satuan', 'keterangan'],
                ['warna' => 'forest'],
            ],
            'kalender' => [
                'Kalender',
                true,
                [],
                ['mode' => 'kalender', 'bulan_awal' => 'current', 'kategori_id' => null],
            ],
            'album_foto_drive' => [
                'Album Foto Google Drive',
                false,
                [],
                [],
            ],
            'embed_internal' => [
                'Embed Internal',
                false,
                [],
                [],
            ],
        ];

        $activeCodes = array_keys($objects);

        $db->transStart();

        // Jangan menghapus registry lama atau instance objek yang mungkin
        // masih mereferensikannya. Nonaktifkan tipe di luar kontrak v3.0.
        if ($activeCodes !== []) {
            $db->table('jenis_objek')
                ->whereNotIn('kode', $activeCodes)
                ->update(['aktif' => 0, 'updated_at' => $now]);
        }

        foreach ($objects as $code => [$name, $container, $fields, $config]) {
            $this->upsert($db, 'jenis_objek', 'kode', $code, [
                'kode' => $code,
                'nama' => $name,
                'template_render' => $code,
                'skema_field' => json_encode(
                    ['fields' => $fields],
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ),
                'konfigurasi_default' => json_encode(
                    $config,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                ),
                'kontainer' => $container ? 1 : 0,
                'aktif' => 1,
                'updated_at' => $now,
            ]);
        }

        // Jenis Konten adalah metadata legacy, bukan syarat runtime halaman.
        // Definisi lama dipertahankan agar FK/data historis tetap utuh.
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

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \\RuntimeException('Gagal memperbarui registry objek CMS v3.0.');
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
