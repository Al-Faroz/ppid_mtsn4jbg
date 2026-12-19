<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidRegistrySeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        // Registry aktif CMS v3.0. Teks Kaya dan gambar inline adalah
        // kemampuan native Page Editor, bukan jenis Objek Library.
        $objects = [
            'tombol_cta' => [
                'Tombol CTA',
                false,
                ['label', 'url', 'teks_aksesibilitas'],
                ['gaya' => 'primary', 'buka_tab_baru' => false],
            ],
            'datatable' => [
                'Datatable',
                true,
                [],
                [
                    'profil_dokumen' => 'tanpa_dokumen',
                    'kolom' => [['field' => 'judul', 'label' => 'Judul']],
                    'judul_tabel' => '',
                    'pengantar' => '',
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
                ['judul', 'jenis', 'legenda', 'label', 'nilai'],
                ['jenis' => 'bar', 'warna' => 'emerald', 'tinggi' => 300],
            ],
            'statistik' => [
                'Statistik',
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

        // Registry historis tidak dihapus atau ditulis ulang. Tipe di luar
        // kontrak v3.0 dinonaktifkan; instance dan FK historis tetap aman.
        $db->table('jenis_objek')
            ->whereNotIn('kode', $activeCodes)
            ->update(['aktif' => 0, 'updated_at' => $now]);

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

        // jenis_konten sengaja tidak di-seed. Tabel/FK tetap dipertahankan
        // sebagai metadata legacy; halaman baru menggunakan NULL.

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Gagal memperbarui registry objek CMS v3.0.');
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
