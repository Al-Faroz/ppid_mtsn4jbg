<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidTaxonomySeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

        // Klasifikasi informasi publik yang menjadi taxonomy PPID.
        // Tahun tidak di-seed statis; pengelola menambahkannya saat diperlukan.
        $categories = [
            ['Berkala', 'berkala', 1],
            ['Serta Merta', 'serta-merta', 2],
            ['Setiap Saat', 'setiap-saat', 3],
            ['Dikecualikan', 'dikecualikan', 4],
        ];

        foreach ($categories as [$name, $slug, $order]) {
            $existing = $db->table('kategori_data')->where('slug', $slug)->get()->getRowArray();
            $data = ['nama' => $name, 'slug' => $slug, 'urutan' => $order, 'aktif' => 1, 'updated_at' => $now];
            if (! $existing) {
                $data['created_at'] = $now;
                $db->table('kategori_data')->insert($data);
            }
        }
    }
}
