<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

/**
 * Installs the blank starter page structure and live integration objects only.
 *
 * Idempotency rule: existing page content is never overwritten. The seeder
 * does not generate demo copy, sample records, mockup metrics, or placeholder CTAs.
 */
class PpidPagesSeeder extends Seeder
{
    private array $pages = [
        '1' => ['Beranda', '', 'landing', 'Landing Page PPID MTsN 4 Jombang.'],
        '2_A' => ['Sambutan Kepala Madrasah', 'tentang-kami/sambutan-kepala-madrasah', 'dinamis', 'Sambutan Kepala Madrasah.'],
        '2_B' => ['Sejarah Singkat', 'tentang-kami/sejarah-madrasah', 'dinamis', 'Sejarah dan perkembangan madrasah.'],
        '2_C' => ['Visi, Misi & Moto', 'tentang-kami/visi-misi-moto', 'dinamis', 'Visi, misi, dan moto madrasah.'],
        '2_D' => ['Inovasi Unggulan & Agen Perubahan ZI', 'tentang-kami/inovasi-zi', 'dinamis', 'Inovasi unggulan dan Agen Perubahan Zona Integritas.'],
        '2_E' => ['Struktur Organisasi', 'tentang-kami/struktur-organisasi', 'dinamis', 'Struktur organisasi MTsN 4 Jombang.'],
        '3' => ['PPID', 'ppid', 'dinamis', 'Informasi mengenai PPID dan layanan informasi publik.'],
        '3_A' => ['Standar Layanan', 'ppid/standar-layanan', 'dinamis', 'Standar layanan informasi publik.'],
        '3_B' => ['Profil PPID', 'ppid/profil', 'dinamis', 'Profil PPID MTsN 4 Jombang.'],
        '3_C' => ['Struktur PPID', 'ppid/struktur', 'dinamis', 'Struktur pengelola PPID.'],
        '3_D' => ['Visi, Misi & Moto PPID', 'ppid/visi-misi-moto', 'dinamis', 'Visi, misi, dan moto PPID.'],
        '3_E' => ['Tugas & Fungsi PPID', 'ppid/tugas-fungsi', 'dinamis', 'Tugas dan fungsi PPID.'],
        '3_F' => ['SK PPID', 'ppid/sk-ppid', 'dinamis', 'Dokumen keputusan penetapan PPID.'],
        '4' => ['Layanan', 'layanan', 'dinamis', 'Informasi kanal layanan madrasah.'],
        '4_A' => ['PTSP', 'layanan/ptsp', 'dinamis', 'Pelayanan Terpadu Satu Pintu.'],
        '4_B' => ['Pengaduan', 'layanan/pengaduan', 'dinamis', 'Kanal pengaduan masyarakat.'],
        '4_C' => ['Tata Cara Layanan', 'layanan/tata-cara', 'dinamis', 'Prosedur dan dokumen tata cara layanan.'],
        '4_D' => ['Maklumat Pelayanan', 'layanan/maklumat-pelayanan', 'dinamis', 'Maklumat pelayanan PPID dan PTSP.'],
        '5' => ['Info Publikasi', 'info-publikasi', 'dinamis', 'Informasi dan publikasi madrasah.'],
        '5_A' => ['Informasi Berkala', 'info-publikasi/berkala', 'dinamis', 'Dokumen informasi berkala madrasah.'],
        '5_B' => ['Informasi Serta Merta', 'info-publikasi/serta-merta', 'dinamis', 'Pengumuman dan informasi penting.'],
        '5_C' => ['Kabar Madrasah', 'info-publikasi/kabar-madrasah', 'dinamis', 'Kabar dan berita kegiatan madrasah.'],
        '5_D' => ['Galeri', 'info-publikasi/galeri', 'dinamis', 'Galeri foto kegiatan madrasah.'],
        '5_E' => ['PMB/PPDB', 'info-publikasi/pmb-ppdb', 'dinamis', 'Informasi Penerimaan Murid Baru.'],
        '5_F' => ['Pengadaan Barang & Jasa', 'info-publikasi/pengadaan', 'dinamis', 'Informasi pengadaan barang dan jasa.'],
        '5_G' => ['Prestasi', 'info-publikasi/prestasi', 'dinamis', 'Daftar prestasi madrasah.'],
        '6' => ['Program Madrasah', 'program-madrasah', 'dinamis', 'Informasi program-program madrasah.'],
        '6_A' => ['Program Madrasah', 'program-madrasah/program-madrasah', 'dinamis', 'Program dan kegiatan madrasah.'],
        '6_B' => ['Program Kelas Unggulan', 'program-madrasah/kelas-unggulan', 'dinamis', 'Program Kelas Unggulan.'],
        '6_C' => ['Program SRA', 'program-madrasah/sra', 'dinamis', 'Program Sekolah Ramah Anak.'],
        '6_D' => ['Program Adiwiyata', 'program-madrasah/adiwiyata', 'dinamis', 'Program Adiwiyata.'],
        '6_E' => ['Program OMAT', 'program-madrasah/omat', 'dinamis', 'Program OMAT.'],
        '7' => ['Kontak', 'kontak', 'dinamis', 'Alamat dan kanal komunikasi madrasah.'],
        '7_A' => ['Kontak', 'kontak/informasi', 'dinamis', 'Informasi alamat dan kontak resmi madrasah.'],
        '7_B' => ['Kanal Layanan', 'kontak/kanal-layanan', 'dinamis', 'Daftar kanal layanan publik dan internal.'],
    ];

    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $pageIds = [];
            foreach ($this->pages as $code => [$title, $slug, $regime, $summary]) {
                $slug = $slug !== '' ? $slug : 'beranda';
                $existing = $db->table('halaman')->where('slug', $slug)->where('deleted_at', null)->get()->getRowArray();

                if ($existing) {
                    $pageId = (int) $existing['id'];
                    // Reconcile only pages still owned by the mockup seeder.
                    // Once an operator converts a page to real content, later
                    // database seeding must not rewrite its regime/template/status.
                    if ((int) ($existing['is_mockup'] ?? 0) === 1) {
                        $reconcile = [
                            'kode' => $code,
                            'rezim' => $regime,
                            'template' => $regime === 'landing' ? 'landing' : 'default',
                            'status' => ENVIRONMENT === 'production' ? 'draft' : 'publish',
                            'updated_at' => $now,
                        ];
                        if (trim((string) ($existing['ringkasan'] ?? '')) === '') {
                            $reconcile['ringkasan'] = $summary;
                        }
                        $db->table('halaman')->where('id', $pageId)->update($reconcile);
                    }
                } else {
                    $db->table('halaman')->insert([
                        'kode' => $code,
                        'judul' => $title,
                        'slug' => $slug,
                        'rezim' => $regime,
                        'template' => $regime === 'landing' ? 'landing' : 'default',
                        'ringkasan' => $summary,
                        'status' => ENVIRONMENT === 'production' ? 'draft' : 'publish',
                        'is_mockup' => 1,
                        'meta_title' => $title . ' | PPID MTsN 4 Jombang',
                        'meta_description' => $summary,
                        'robots' => 'noindex,nofollow',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $pageId = (int) $db->insertID();
                }

                if ($pageId < 1) {
                    throw new RuntimeException('Gagal membuat halaman seed: ' . $code);
                }
                $pageIds[$code] = $pageId;

                // Starter pages are intentionally blank. Verified editorial content
                // is added by operators; the seeder must not invent public copy.
            }

            // No demo CTAs, sample tables, sample metrics, or placeholder copy.
            // Real integrations (WordPress/SAPA) remain available as live datasets.
            $this->seedLandingNews($db, $pageIds, $now);
            $this->seedLandingSapa($db, $pageIds, $now);

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi seed halaman gagal.');
            }
            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();
            throw $exception;
        }
    }

    private function seedLandingNews($db, array $pageIds, string $now): void
    {
        $type = $db->table('jenis_objek')->where('kode', 'datatable')->where('aktif', 1)->get()->getRowArray();
        if (! $type) throw new RuntimeException('Registry datatable belum tersedia.');

        $name = 'SEED:1:Beranda — Kabar Terbaru WordPress';
        $object = $db->table('objek')->where('nama', $name)->get()->getRowArray();
        if ($object && $object['deleted_at'] !== null) return;
        if (! $object) {
            $db->table('objek')->insert([
                'jenis_objek_id' => (int) $type['id'],
                'nama' => $name,
                'data' => json_encode([], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'konfigurasi' => json_encode([
                    'judul_tabel' => 'Kabar Terbaru',
                    'pengantar' => 'Artikel terbaru dari sumber WordPress yang telah disinkronkan.',
                    'dataset_sumber' => 'wordpress.berita',
                    'kolom' => [
                        ['field' => 'judul', 'label' => 'Judul'],
                        ['field' => 'ringkasan', 'label' => 'Ringkasan'],
                        ['field' => 'tautan', 'label' => 'Artikel'],
                    ],
                    'search' => false,
                    'jumlah_baris' => 6,
                    'tampilan' => 'kartu',
                ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'aktif' => 1,
                'is_mockup' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $objectId = (int) $db->insertID();
        } else {
            $objectId = (int) $object['id'];
            $config = json_decode((string) ($object['konfigurasi'] ?? '{}'), true) ?: [];
            $config['dataset_sumber'] = 'wordpress.berita';
            $config['jumlah_baris'] = 6;
            $config['tampilan'] = 'kartu';
            $db->table('objek')->where('id', $objectId)->update([
                'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_mockup' => 0,
                'updated_at' => $now,
            ]);
        }

        $this->attachSeedObject($db, (int) $pageIds['1'], $objectId, 40, $now);
    }

    private function seedLandingSapa($db, array $pageIds, string $now): void
    {
        $type = $db->table('jenis_objek')->where('kode', 'statistik')->where('aktif', 1)->get()->getRowArray();
        if (! $type) throw new RuntimeException('Registry statistik belum tersedia.');

        $name = 'SEED:1:Beranda — Statistik SAPA';
        $object = $db->table('objek')->where('nama', $name)->get()->getRowArray();
        if ($object && $object['deleted_at'] !== null) return;
        if (! $object) {
            $db->table('objek')->insert([
                'jenis_objek_id' => (int) $type['id'],
                'nama' => $name,
                'data' => json_encode(['label' => 'Penilaian Layanan SAPA'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'konfigurasi' => json_encode(['dataset_kode' => 'sapa.overview', 'warna' => 'forest']),
                'aktif' => 1,
                'is_mockup' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $objectId = (int) $db->insertID();
        } else {
            $objectId = (int) $object['id'];
            $config = json_decode((string) ($object['konfigurasi'] ?? '{}'), true) ?: [];
            $config['dataset_kode'] = 'sapa.overview';
            $db->table('objek')->where('id', $objectId)->update([
                'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                'is_mockup' => 0,
                'updated_at' => $now,
            ]);
        }

        $this->attachSeedObject($db, (int) $pageIds['1'], $objectId, 2, $now);
    }


    private function attachSeedObject($db, int $pageId, int $objectId, int $order, string $now): void
    {
        $existing = $db->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('jenis_blok', 'objek')
            ->where('objek_id', $objectId)->get()->getRowArray();
        // Existing placements, including soft-deleted ones, are operator-owned:
        // preserve order, active/hidden state, overrides, and deletion decisions.
        if ($existing) return;

        $db->table('halaman_blok')->insert([
            'halaman_id' => $pageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId,
            'konfigurasi_override' => null, 'urutan' => $order, 'aktif' => 1,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }}
