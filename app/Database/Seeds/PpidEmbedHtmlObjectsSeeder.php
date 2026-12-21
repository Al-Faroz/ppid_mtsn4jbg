<?php

namespace App\\Database\\Seeds;

use CodeIgniter\\Database\\Seeder;

class PpidEmbedHtmlObjectsSeeder extends Seeder
{
    public function run()
    {
        $db = $this->db;
        $type = $db->table('jenis_objek')->where('kode', 'embed_html')->get()->getRowArray();
        if (! $type) {
            throw new \\RuntimeException('Jenis objek embed_html belum terdaftar. Jalankan PpidRegistrySeeder terlebih dahulu.');
        }

        // IDs 74-76 are the three explicitly approved legacy Embed Internal objects.
        // Update only their type in place; preserve object IDs, names, JSON data,
        // active/mockup flags, timestamps, and every halaman_blok reference.
        foreach ([74, 75, 76] as $id) {
            $row = $db->table('objek o')
                ->select('o.id, jo.kode')
                ->join('jenis_objek jo', 'jo.id = o.jenis_objek_id')
                ->where('o.id', $id)
                ->get()->getRowArray();
            if (! $row || $row['kode'] !== 'embed_internal') {
                continue;
            }
            $db->table('objek')->where('id', $id)->update([
                'jenis_objek_id' => (int) $type['id'],
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
