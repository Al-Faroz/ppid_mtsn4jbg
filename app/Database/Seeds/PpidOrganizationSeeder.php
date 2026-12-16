<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidOrganizationSeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $rows = [
            ['Kepala Madrasah', "Dr. Aziz Ja'far, S.Th.I., M.Pd.I.", null, 1],
            ['Kepala TU', 'Abdul Ghofar, S.Pd.', 'Kepala Madrasah', 1],
            ['Wakil Kepala Bid. Kurikulum', "Anik Mu'izzah, S.E.", 'Kepala Madrasah', 0],
            ['Wakil Kepala Bid. Kesiswaan', 'H. M. Yazid, S.Ag., M.Pd.I.', 'Kepala Madrasah', 0],
            ['Wakil Kepala Bid. Sarana Prasarana', 'Zainul Mutaqin, S.S.', 'Kepala Madrasah', 0],
            ['Wakil Kepala Bid. Humas', 'M. Musonifin, S.Pd.', 'Kepala Madrasah', 0],
            ['Bendahara DIPA', 'Mei Fanti, S.Pd.', 'Kepala TU', 0],
            ['Bendahara BOSDA', 'Lilik Khoriyah, S.Pd.', 'Kepala TU', 0],
        ];

        $ids = [];
        foreach ($rows as [$position, $name, $parentPosition, $profile]) {
            $existing = $db->table('struktur_organisasi')
                ->where('jabatan', $position)
                ->get()->getRowArray();

            $parentId = $parentPosition !== null ? ($ids[$parentPosition] ?? null) : null;
            $data = [
                'parent_id' => $parentId,
                'jabatan' => $position,
                'nama' => $name,
                'urutan' => count($ids) + 1,
                'tampil_profil' => $profile,
                'ringkasan_profil' => null,
                'aktif' => 1,
                'is_mockup' => 1,
                'updated_at' => $now,
            ];

            if ($existing) {
                $ids[$position] = (int) $existing['id'];
                continue;
            } else {
                $data['created_at'] = $now;
                $db->table('struktur_organisasi')->insert($data);
                $ids[$position] = (int) $db->insertID();
            }
        }
    }
}
