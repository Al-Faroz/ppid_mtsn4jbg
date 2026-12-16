<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidTaxonomySeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');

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

        $existingYear = $db->table('tahun')->where('tahun', 2026)->get()->getRowArray();
        if (! $existingYear) {
            $db->table('tahun')->insert([
                'tahun' => 2026,
                'aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
