<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

/**
 * Creates the approved primary navigation and child links.
 * Safe to run repeatedly; records are matched by their stable menu code.
 */
class PpidNavigationSeeder extends Seeder
{
    private array $menus = [
        '1' => ['Beranda', '1', 1, []],
        '2' => ['Tentang Kami', null, 2, ['2_A', '2_B', '2_C', '2_D', '2_E']],
        '3' => ['PPID', '3', 3, ['3_A', '3_B', '3_C', '3_D', '3_E', '3_F']],
        '4' => ['Layanan', '4', 4, ['4_A', '4_B', '4_C', '4_D']],
        '5' => ['Info Publikasi', '5', 5, ['5_A', '5_B', '5_C', '5_D', '5_E', '5_F', '5_G']],
        '6' => ['Program Madrasah', '6', 6, ['6_A', '6_B', '6_C', '6_D', '6_E']],
        '7' => ['Kontak', '7', 7, ['7_A', '7_B']],
    ];

    private array $childLabels = [
        '2_A' => 'Sambutan Kepala Madrasah',
        '2_B' => 'Sejarah Singkat',
        '2_C' => 'Visi, Misi & Moto',
        '2_D' => 'Inovasi Unggulan & Agen Perubahan ZI',
        '2_E' => 'Struktur Organisasi',
        '3_A' => 'Standar Layanan',
        '3_B' => 'Profil PPID',
        '3_C' => 'Struktur PPID',
        '3_D' => 'Visi, Misi & Moto PPID',
        '3_E' => 'Tugas & Fungsi PPID',
        '3_F' => 'SK PPID',
        '4_A' => 'PTSP',
        '4_B' => 'Pengaduan',
        '4_C' => 'Tata Cara Layanan',
        '4_D' => 'Maklumat Pelayanan',
        '5_A' => 'Informasi Berkala',
        '5_B' => 'Informasi Serta Merta',
        '5_C' => 'Kabar Madrasah',
        '5_D' => 'Galeri',
        '5_E' => 'PMB/PPDB',
        '5_F' => 'Pengadaan Barang & Jasa',
        '5_G' => 'Prestasi',
        '6_A' => 'Program Madrasah',
        '6_B' => 'Program Kelas Unggulan',
        '6_C' => 'Program SRA',
        '6_D' => 'Program Adiwiyata',
        '6_E' => 'Program OMAT',
        '7_A' => 'Kontak',
        '7_B' => 'Kanal Layanan',
    ];

    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $activeMenuCodes = array_keys($this->menus);
            $activeSubmenuCodes = array_keys($this->childLabels);
            $db->table('menu')->whereNotIn('kode', $activeMenuCodes)->update(['aktif' => 0, 'updated_at' => $now]);
            $db->table('menu')->where('kode', null)->update(['aktif' => 0, 'updated_at' => $now]);
            $db->table('sub_menu')->whereNotIn('kode', $activeSubmenuCodes)->update(['aktif' => 0, 'updated_at' => $now]);
            $db->table('sub_menu')->where('kode', null)->update(['aktif' => 0, 'updated_at' => $now]);

            foreach ($this->menus as $code => [$label, $pageCode, $order, $children]) {
                $pageId = $pageCode !== null ? $this->pageId($db, $pageCode) : null;
                // Match by stable code including soft-deleted rows. Re-seeding
                // must not create a duplicate active record that silently revives
                // a Menu intentionally removed by an administrator.
                $menu = $db->table('menu')->where('kode', $code)->orderBy('id', 'ASC')->get()->getRowArray();
                if ($menu && $menu['deleted_at'] !== null) {
                    continue;
                }

                $data = [
                    'kode' => $code,
                    'nama' => $label,
                    'halaman_id' => $pageId,
                    'urutan' => $order,
                    'aktif' => 1,
                    'updated_at' => $now,
                ];

                if ($menu) {
                    $db->table('menu')->where('id', (int) $menu['id'])->update($data);
                    $menuId = (int) $menu['id'];
                } else {
                    $data['created_at'] = $now;
                    $db->table('menu')->insert($data);
                    $menuId = (int) $db->insertID();
                }

                foreach ($children as $index => $childCode) {
                    $childPageId = $this->pageId($db, $childCode);
                    // Preserve independently deleted Sub-menus as well; a
                    // seeder run must never create a second row for the same code.
                    $child = $db->table('sub_menu')
                        ->where('kode', $childCode)
                        ->orderBy('id', 'ASC')->get()->getRowArray();
                    if ($child && $child['deleted_at'] !== null) {
                        continue;
                    }
                    $childData = [
                        'menu_id' => $menuId,
                        'kode' => $childCode,
                        'nama' => $this->childLabels[$childCode],
                        'halaman_id' => $childPageId,
                        'urutan' => $index + 1,
                        'aktif' => 1,
                        'updated_at' => $now,
                    ];

                    if ($child) {
                        $db->table('sub_menu')->where('id', (int) $child['id'])->update($childData);
                    } else {
                        $childData['created_at'] = $now;
                        $db->table('sub_menu')->insert($childData);
                    }
                }
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi seed navigasi gagal.');
            }
            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();
            throw $exception;
        }
    }

    private function pageId($db, string $code): int
    {
        $page = $db->table('halaman')
            ->select('id')->where('kode', $code)->where('deleted_at', null)
            ->get()->getRowArray();
        if (! $page) {
            throw new RuntimeException('Halaman untuk menu ' . $code . ' belum dibuat. Jalankan PpidPagesSeeder terlebih dahulu.');
        }
        return (int) $page['id'];
    }
}
