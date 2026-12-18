<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidPagesSeeder extends Seeder
{
    public function run()
    {
        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $contentTypes = [];
        foreach ($db->table('jenis_konten')->get()->getResultArray() as $row) {
            $contentTypes[$row['kode']] = (int) $row['id'];
        }

        $definitions = [
            ['1', 'Beranda', 'beranda', 'landing', 'Portal informasi publik MTsN 4 Jombang. Statistik SAPA dan berita WordPress akan tampil setelah integrasi tersedia.', null, false, []],
            ['2.A', 'Profil PPID', 'profil-ppid', 'fulltext', 'Pengantar PPID, sejarah singkat madrasah, serta peran Pejabat Pengelola Informasi dan Dokumentasi.', null, false, ['teks_kaya']],
            ['2.B', 'Profil Pejabat', 'profil-pejabat', 'fulltext', 'Profil pejabat pengelola informasi dan dokumentasi madrasah.', null, false, ['teks_kaya', 'profil_pejabat']],
            ['2.C', 'Visi, Misi, dan Moto', 'visi-misi-moto', 'fulltext', 'Visi, misi, dan moto MTsN 4 Jombang.', null, false, ['teks_kaya']],
            ['2.D', 'Tugas dan Fungsi', 'tugas-fungsi', 'fulltext', 'Uraian umum tugas dan fungsi pengelolaan informasi dan dokumentasi.', null, false, ['teks_kaya']],
            ['2.E', 'Struktur Organisasi', 'struktur-organisasi', 'tree', 'Bagan struktur organisasi pengelola informasi dan dokumentasi.', null, false, ['tree']],
            ['2.F', 'SK Tim Pengelola PPID', 'sk-tim-pengelola-ppid', 'fulltext_file', 'Informasi mengenai keputusan pembentukan tim pengelola PPID. Dokumen resmi ditautkan oleh pengelola.', null, true, ['teks_kaya', 'file_dokumen']],
            ['3.A', 'Daftar Informasi Publik (DIP)', 'daftar-informasi-publik', 'datatable', 'Daftar informasi publik berdasarkan klasifikasi keterbukaan informasi.', null, true, ['datatable']],
            ['3.B', 'Daftar Informasi yang Dikecualikan (DIK)', 'daftar-informasi-dikecualikan', 'datatable', 'Daftar informasi yang dikecualikan beserta dasar pengecualian jika telah diisi dan diverifikasi.', 'dikecualikan', true, ['datatable']],
            ['4.A', 'Informasi Berkala', 'informasi-berkala', 'datatable', 'Informasi berkala meliputi profil madrasah, program dan kegiatan, program strategis, ringkasan kegiatan, serta ringkasan laporan keuangan yang telah dipublikasikan.', 'berkala', true, ['datatable']],
            ['4.B', 'Informasi Serta Merta', 'informasi-serta-merta', 'post', 'Pengumuman yang perlu disampaikan segera, misalnya keadaan bencana, wabah, atau gangguan layanan; bukan berita kegiatan rutin.', 'serta-merta', true, ['daftar_pengumuman']],
            ['4.C', 'Informasi Tersedia Setiap Saat', 'informasi-setiap-saat', 'datatable', 'Informasi publik yang tersedia setiap saat sesuai ketentuan pengelolaan informasi.', 'setiap-saat', true, ['datatable']],
            ['4.D', 'Rencana dan Anggaran', 'rencana-anggaran', 'datatable', 'Informasi Renstra, DIPA, Rencana Kerja tahunan, dan anggaran pengelolaan informasi publik berdasarkan dokumen resmi.', 'berkala', true, ['datatable']],
            ['4.E', 'Laporan', 'laporan', 'datatable', 'Daftar laporan kinerja, keuangan, LHKPN, BMN, laporan tahunan PPID, laporan layanan per semester, Monev, LPJ kegiatan, dan rekap pelanggaran disiplin sesuai ketersediaan dokumen resmi.', 'berkala', true, ['datatable']],
            ['4.F', 'Agenda Kegiatan', 'agenda-kegiatan', 'kalender', 'Kalender agenda dan kegiatan madrasah.', 'berkala', true, ['kalender']],
            ['4.G', 'Statistik Madrasah', 'statistik-madrasah', 'fulltext_file', 'Informasi statistik madrasah. Nilai dan dokumen diisi berdasarkan data resmi.', null, true, ['teks_kaya', 'file_dokumen']],
            ['4.H', 'Pengadaan Barang/Jasa', 'pengadaan-barang-jasa', 'datatable', 'Informasi pengadaan barang dan jasa. Halaman belum diaktifkan sampai pengelola mengonfirmasi.', 'berkala', true, ['datatable']],
            ['5', 'Regulasi', 'regulasi', 'datatable', 'Daftar produk hukum dan dokumen kerja sama seperti UU, PMA, KMA, surat edaran, keputusan, dan juknis yang relevan.', 'setiap-saat', true, ['datatable']],
            ['6.A', 'Tata Cara Permohonan Informasi', 'tata-cara-permohonan', 'fulltext_link', 'Langkah umum mengajukan permohonan informasi publik melalui kanal layanan resmi.', null, false, ['teks_kaya', 'tombol_cta']],
            ['6.B', 'Tata Cara Pengajuan Keberatan', 'tata-cara-keberatan', 'fulltext_link', 'Langkah umum pengajuan keberatan atas layanan informasi publik.', null, false, ['teks_kaya', 'tombol_cta']],
            ['6.C', 'Tata Cara Sengketa Informasi', 'tata-cara-sengketa', 'fulltext', 'Informasi langkah permohonan penyelesaian sengketa informasi publik melalui lembaga yang berwenang.', null, false, ['teks_kaya']],
            ['6.D', 'SOP Layanan', 'sop-layanan', 'datatable', 'Daftar standar operasional prosedur layanan informasi publik dan unit lain.', 'setiap-saat', true, ['datatable', 'datatable']],
            ['6.E', 'Tata Cara Pengaduan Masyarakat dan Whistleblowing', 'tata-cara-pengaduan', 'fulltext_link', 'Informasi umum mengenai kanal dan tata cara penyampaian pengaduan masyarakat.', null, false, ['teks_kaya', 'tombol_cta']],
            ['6.F', 'Layanan Ramah Disabilitas dan Kelompok Rentan', 'layanan-ramah-disabilitas', 'fulltext_foto', 'Informasi akses layanan bagi penyandang disabilitas dan kelompok rentan, baik secara langsung maupun daring.', null, false, ['teks_kaya', 'galeri']],
            ['7.A', 'Maklumat Pelayanan', 'maklumat-pelayanan', 'file_pdf', 'Maklumat pelayanan. Dokumen resmi ditautkan oleh pengelola.', null, false, ['file_dokumen']],
            ['7.B', 'Jadwal Pelayanan', 'jadwal-pelayanan', 'fulltext_tabel', 'Informasi hari dan jam pelayanan. Rincian jadwal wajib diverifikasi sebelum dipublikasikan.', null, false, ['teks_kaya', 'tabel_statis']],
            ['7.C', 'Biaya/Tarif Layanan', 'biaya-layanan', 'fulltext', 'Informasi biaya atau tarif layanan. Keterangan gratis hanya ditampilkan setelah diverifikasi.', null, false, ['teks_kaya']],
            ['7.D', 'Standar Pelayanan', 'standar-pelayanan', 'file_pdf', 'Dokumen standar pelayanan. File resmi ditautkan oleh pengelola.', null, false, ['file_dokumen']],
            ['7.E', 'Arah Kebijakan Layanan', 'arah-kebijakan-layanan', 'fulltext', 'Uraian arah kebijakan layanan informasi publik.', null, false, ['teks_kaya']],
            ['7.F', '(Strategi dan Metode PPEM)', 'strategi-metode', 'placeholder', 'Halaman ini belum diaktifkan dan menunggu keputusan pengelola.', null, false, ['placeholder']],
            ['8.A', 'Kontak dan Kanal Layanan', 'kontak', 'fulltext', 'Informasi alamat, telepon, email, dan kanal media sosial madrasah.', null, false, ['teks_kaya']],
            ['8.B', 'Kotak Lapor', 'kotak-lapor', 'fulltext_link', 'Informasi kanal penyampaian saran dan pengaduan.', null, false, ['teks_kaya', 'tombol_cta']],
            ['8.C', 'Ruang Layanan dan Buku Tamu', 'ruang-layanan-buku-tamu', 'fulltext_foto_link', 'Informasi ruang layanan, SK pengelola layanan, serta buku tamu elektronik melalui kanal eksternal.', null, false, ['teks_kaya', 'galeri', 'tombol_cta']],
            ['8.D', 'Papan Informasi dan Kehadiran Pejabat', 'papan-informasi', 'fulltext_foto', 'Informasi papan informasi dan papan kehadiran pejabat.', null, false, ['teks_kaya', 'galeri']],
            ['8.E', 'Media Informasi Offline', 'media-informasi-offline', 'fulltext_foto', 'Informasi media offline seperti buku pedoman, panduan, banner, pamflet, dan layar TV dinding.', null, false, ['teks_kaya', 'galeri']],
        ];

        foreach ($definitions as [$code, $title, $slug, $type, $summary]) {
            if (! isset($contentTypes[$type])) {
                throw new \\RuntimeException("Registry jenis konten '{$type}' belum tersedia.");
            }

            $status = in_array($code, ['4.H', '7.F'], true) ? 'draft' : 'publish';
            $pageData = [
                'kode' => $code,
                'judul' => $title,
                'slug' => $slug,
                'jenis_konten_id' => $contentTypes[$type],
                'rezim' => $code === '1' ? 'landing' : 'dinamis',
                'template' => 'default',
                'ringkasan' => $summary,
                'status' => $status,
                'is_mockup' => 1,
                'meta_title' => $title,
                'meta_description' => mb_substr($summary, 0, 300),
                'meta_keywords' => null,
                'og_file_id' => null,
                'canonical_url' => null,
                'robots' => 'index,follow',
                'updated_at' => $now,
            ];

            $db->transBegin();
            try {
                $page = $db->table('halaman')->where('kode', $code)->get()->getRowArray();
                if ($page) {
                    $pageId = (int) $page['id'];
                    $effectiveStatus = ($page['deleted_at'] ?? null) === null ? $page['status'] : 'deleted';
                    $effectiveTitle = $page['judul'];
                    $effectiveSummary = $page['ringkasan'] ?? '';
                    $effectiveSlug = $page['slug'];
                } else {
                    $pageData['created_at'] = $now;
                    $db->table('halaman')->insert($pageData);
                    $pageId = (int) $db->insertID();
                    $effectiveStatus = $status;
                    $effectiveTitle = $title;
                    $effectiveSummary = $summary;
                    $effectiveSlug = $slug;
                }

                if ($effectiveStatus === 'publish') {
                    $this->upsertSearchIndex($db, $pageId, $effectiveTitle, $effectiveSummary, $effectiveSlug, $now);
                } else {
                    $db->table('indeks_pencarian')->where(['tipe' => 'halaman', 'entitas_id' => $pageId])->update(['aktif' => 0, 'updated_at' => $now]);
                }

                // Teks Kaya adalah blok native halaman, bukan instance Library.
                // Seed satu blok kosong untuk setiap halaman dinamis yang belum memilikinya.
                if (($page['rezim'] ?? $pageData['rezim']) === 'dinamis') {
                    $hasBlock = $db->table('halaman_blok')
                        ->where('halaman_id', $pageId)
                        ->where('deleted_at', null)
                        ->countAllResults() > 0;

                    if (! $hasBlock) {
                        $db->table('halaman_blok')->insert([
                            'halaman_id' => $pageId,
                            'jenis_blok' => 'teks_kaya',
                            'objek_id' => null,
                            'konten' => '',
                            'konfigurasi_override' => null,
                            'urutan' => 1,
                            'aktif' => 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }

                if ($db->transStatus() === false) {
                    throw new \\RuntimeException("Gagal menyiapkan halaman '{$code}'.");
                }
                $db->transCommit();
            } catch (\\Throwable $e) {
                $db->transRollback();
                throw $e;
            }
        }
    }

    private function upsertSearchIndex($db, int $id, string $title, string $summary, string $slug, string $now): void
    {
        $data = [
            'judul' => $title,
            'ringkasan' => $summary,
            'isi' => null,
            'url_path' => $slug === 'beranda' ? '/' : '/' . $slug,
            'tanggal' => null,
            'aktif' => 1,
            'updated_at' => $now,
        ];

        $existing = $db->table('indeks_pencarian')->where(['tipe' => 'halaman', 'entitas_id' => $id])->get()->getRowArray();
        if ($existing) {
            $db->table('indeks_pencarian')->where('id', $existing['id'])->update($data);
        } else {
            $data['tipe'] = 'halaman';
            $data['entitas_id'] = $id;
            $db->table('indeks_pencarian')->insert($data);
        }
    }

}
