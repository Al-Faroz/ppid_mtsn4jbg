<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

/**
 * Installs the approved starter pages and clearly marked sample content.
 *
 * Idempotency rule: existing page content is never overwritten. The seeder
 * creates missing pages, initial Rich Text blocks, reusable objects, and
 * sample table rows only. This lets operators safely edit seeded pages later.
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

    private array $copy = [
        '1' => '<h2>Selamat Datang</h2><p>Website PPID MTsN 4 Jombang menjadi pintu masuk untuk menemukan informasi publik, dokumentasi, layanan, program, dan kanal komunikasi madrasah. Naskah ini merupakan konten simulasi yang dapat diperbarui melalui Page Editor.</p>',
        '2_A' => '<p>Assalamu’alaikum warahmatullahi wabarakatuh.</p><p>Selamat datang di website MTsN 4 Jombang. Kami berharap website ini menjadi sarana informasi dan komunikasi yang bermanfaat bagi masyarakat. Kami berkomitmen meningkatkan mutu pendidikan, tata kelola, dan pelayanan madrasah.</p><p>Terima kasih atas dukungan seluruh pihak. Wassalamu’alaikum warahmatullahi wabarakatuh.</p><p><em>[CONTOH—GANTI: nama dan foto Kepala Madrasah setelah diverifikasi]</em></p>',
        '2_B' => '<p>MTsN 4 Jombang menyelenggarakan pendidikan pada jenjang Madrasah Tsanawiyah. Perjalanan madrasah dibangun melalui kontribusi para pendiri, pimpinan, pendidik, tenaga kependidikan, peserta didik, alumni, dan masyarakat.</p><p>Bagian ini memuat tonggak sejarah, perubahan status, dan perkembangan madrasah berdasarkan dokumen resmi. [CONTOH—GANTI: tahun dan peristiwa sejarah terverifikasi].</p>',
        '2_C' => '<p>Visi, misi, dan moto menjadi arah bersama dalam penyelenggaraan pendidikan dan pengembangan budaya madrasah. Seluruh program diarahkan untuk membentuk peserta didik yang berkarakter, berpengetahuan, berprestasi, dan peduli.</p><p><strong>Visi:</strong> [CONTOH—GANTI: rumusan visi resmi].</p><p><strong>Misi:</strong> [CONTOH—GANTI: daftar misi resmi].</p><p><strong>Moto:</strong> [CONTOH—GANTI: moto resmi].</p>',
        '2_D' => '<p>Madrasah mengembangkan inovasi untuk meningkatkan kualitas pembelajaran, tata kelola, dan pelayanan. Agen Perubahan Zona Integritas mendorong budaya kerja yang berintegritas, profesional, transparan, dan berorientasi pada pelayanan.</p><p>[CONTOH—GANTI: nama inovasi, tahun, agen perubahan, dan dokumentasi yang telah diverifikasi].</p>',
        '2_E' => '<p>Struktur organisasi menggambarkan pembagian tugas, koordinasi, dan tanggung jawab dalam penyelenggaraan MTsN 4 Jombang. Informasi diperbarui mengikuti keputusan dan penugasan resmi.</p>',
        '3' => '<p>PPID MTsN 4 Jombang menyediakan layanan informasi publik dan mendukung keterbukaan informasi di lingkungan madrasah. Melalui halaman ini, masyarakat dapat mengenal profil, standar layanan, tugas dan fungsi, serta dokumen PPID.</p>',
        '3_A' => '<p>Standar layanan menjadi pedoman dalam menerima, memproses, dan memenuhi permohonan informasi publik dengan memperhatikan prosedur, jangka waktu, biaya, dan mekanisme keberatan. [CONTOH—GANTI: tautan standar layanan resmi].</p>',
        '3_B' => '<p>PPID merupakan unsur pengelola layanan informasi publik di lingkungan MTsN 4 Jombang. Halaman ini menjelaskan kedudukan, ruang lingkup layanan, dan kanal komunikasi PPID. [CONTOH—GANTI: nama pejabat dan kontak PPID terverifikasi].</p>',
        '3_C' => '<p>Struktur PPID menunjukkan unsur yang terlibat dalam pengelolaan informasi dan dokumentasi, pelayanan permohonan, serta penanganan keberatan. [CONTOH—GANTI: bagan dan nama pengelola resmi].</p>',
        '3_D' => '<p>Visi, misi, dan moto PPID menjadi pedoman dalam memberikan layanan informasi yang terbuka, akurat, mudah diakses, dan bertanggung jawab.</p><p><strong>Visi, Misi, Moto:</strong> [CONTOH—GANTI: rumusan resmi PPID].</p>',
        '3_E' => '<p>PPID mengoordinasikan pengumpulan, pengelolaan, penyimpanan, pendokumentasian, penyediaan, dan pelayanan informasi publik sesuai kewenangan serta ketentuan yang berlaku. PPID juga mendukung proses penanganan permohonan dan keberatan.</p>',
        '3_F' => '<p>Halaman ini menyediakan dokumen keputusan tentang penetapan PPID dan/atau struktur pengelola layanan informasi publik MTsN 4 Jombang. Nomor, tanggal, dan dokumen keputusan diisi berdasarkan arsip resmi.</p>',
        '4' => '<p>MTsN 4 Jombang menyediakan kanal layanan untuk membantu masyarakat memperoleh informasi, menyampaikan permohonan, dan menyampaikan pengaduan. Pilih jenis layanan yang sesuai.</p>',
        '4_A' => '<p>Pelayanan Terpadu Satu Pintu menjadi kanal pelayanan administrasi bagi masyarakat dan pemangku kepentingan. Sampaikan kebutuhan layanan melalui formulir yang disediakan dan pastikan data yang dikirim benar.</p>',
        '4_B' => '<p>Saluran pengaduan menerima masukan, keluhan, dan laporan terkait pelayanan maupun kegiatan madrasah. Sampaikan informasi secara jelas dan sertakan bukti pendukung bila tersedia. Hindari mencantumkan data pribadi yang tidak diperlukan.</p>',
        '4_C' => '<p>Halaman ini menjelaskan prosedur agar masyarakat memahami tahapan, persyaratan, waktu, dan kanal layanan. Informasi diperbarui apabila terdapat perubahan kebijakan.</p><p>Topik meliputi permohonan informasi, pengajuan keberatan, sengketa informasi, SOP layanan, pengaduan masyarakat dan whistleblowing, layanan ramah disabilitas dan kelompok rentan, maklumat, jadwal, biaya/tarif, serta strategi dan metode PPEM.</p>',
        '4_D' => '<p>Maklumat pelayanan merupakan pernyataan kesanggupan penyelenggara untuk memberikan pelayanan sesuai standar yang ditetapkan serta kesiapan menerima konsekuensi apabila pelayanan tidak sesuai ketentuan. [CONTOH—GANTI: scan maklumat dan tanggal penetapan resmi].</p>',
        '5' => '<p>Bagian ini memuat informasi dan dokumentasi yang dapat diakses masyarakat, termasuk informasi berkala, informasi serta-merta, kabar madrasah, galeri, PMB/PPDB, pengadaan barang dan jasa, serta prestasi.</p>',
        '5_A' => '<p>Informasi berkala menyajikan dokumen dan informasi yang diperbarui secara rutin sesuai ketentuan dan siklus pelaporan madrasah. Data di bawah adalah simulasi struktur daftar dokumen, bukan dokumen resmi.</p>',
        '5_B' => '<p>Informasi serta-merta menyampaikan informasi penting yang perlu diketahui masyarakat dengan segera. Setiap informasi mencantumkan tanggal publikasi, masa berlaku bila ada, dan sumber penerbit. Data uji diberi label simulasi.</p>',
        '5_C' => '<p>Halaman Kabar Madrasah menampilkan artikel dan berita kegiatan MTsN 4 Jombang. Konten direncanakan terhubung atau ditampilkan sebagai mirror dari situs Matsafour setelah metode integrasi, keamanan, dan fallback diverifikasi.</p>',
        '5_D' => '<p>Galeri mendokumentasikan kegiatan dan suasana MTsN 4 Jombang melalui koleksi foto yang dikelompokkan berdasarkan kegiatan atau periode. Sumber Google Drive akan dihubungkan setelah folder dan izin akses ditetapkan.</p>',
        '5_E' => '<p>Halaman Penerimaan Murid Baru menyajikan jadwal, persyaratan, tahapan pendaftaran, jalur penerimaan, dan kanal bantuan. Informasi tahun berjalan diperbarui oleh panitia sesuai pengumuman resmi. [CONTOH—GANTI: informasi PMB/PPDB tahun berjalan].</p>',
        '5_F' => '<p>Halaman ini menyajikan informasi publik terkait pengadaan barang dan jasa sesuai kewajiban publikasi dan dokumen yang dapat diumumkan. Integrasi sumber eksternal menunggu pemeriksaan metode dan izin.</p>',
        '5_G' => '<p>Halaman Prestasi memuat capaian peserta didik, pendidik, tenaga kependidikan, dan madrasah dalam bidang akademik maupun nonakademik. Baris yang tersedia saat ini hanya data simulasi untuk pengujian tabel.</p>',
        '6' => '<p>Program madrasah mendukung pembelajaran, pengembangan karakter, bakat, kepedulian lingkungan, dan budaya positif. Pilih program untuk melihat tujuan, kegiatan, dan dokumentasinya.</p>',
        '6_A' => '<p>Program madrasah merupakan rangkaian kegiatan terencana untuk mendukung tujuan pendidikan dan peningkatan mutu layanan. Rincian program, sasaran, jadwal, dan evaluasi dikelola penanggung jawab masing-masing.</p>',
        '6_B' => '<p>Program Kelas Unggulan memberikan penguatan pembelajaran dan pengembangan potensi peserta didik melalui kegiatan sesuai kebutuhan dan karakteristik program. [CONTOH—GANTI: fokus program dan data resmi].</p>',
        '6_C' => '<p>Program Sekolah Ramah Anak mendorong lingkungan pendidikan yang aman, nyaman, inklusif, sehat, dan menghargai hak anak melalui keterlibatan warga madrasah.</p>',
        '6_D' => '<p>Program Adiwiyata menumbuhkan kepedulian dan perilaku ramah lingkungan melalui pembiasaan, pembelajaran, pengelolaan lingkungan, dan partisipasi warga madrasah.</p>',
        '6_E' => '<p>Halaman ini menyajikan tujuan, sasaran, kegiatan, dan dokumentasi Program OMAT berdasarkan informasi resmi pengelola. Kepanjangan OMAT tidak diasumsikan dan harus mengikuti istilah resmi madrasah.</p>',
        '7' => '<p>Hubungi MTsN 4 Jombang melalui alamat dan kanal komunikasi resmi yang tercantum. Untuk kebutuhan layanan, pilih kanal layanan publik atau internal sesuai keperluan.</p>',
        '7_A' => '<p>Untuk informasi umum, silakan menghubungi kanal komunikasi resmi madrasah. Pastikan menggunakan nomor dan akun yang tercantum pada halaman ini. [CONTOH—GANTI: alamat lengkap, WhatsApp publik, dan akun media sosial resmi].</p>',
        '7_B' => '<p>Halaman ini merangkum kanal layanan agar masyarakat dan warga madrasah dapat memilih jalur komunikasi yang tepat. Kanal layanan internal hanya ditampilkan kepada pengguna yang berwenang.</p>',
    ];

    private array $indexChildren = [
        '3' => ['3_A', '3_B', '3_C', '3_D', '3_E', '3_F'],
        '4' => ['4_A', '4_B', '4_C', '4_D'],
        '5' => ['5_A', '5_B', '5_C', '5_D', '5_E', '5_F', '5_G'],
        '6' => ['6_A', '6_B', '6_C', '6_D', '6_E'],
        '7' => ['7_A', '7_B'],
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
                    $reconcile = [
                        'kode' => $code,
                        'rezim' => $regime,
                        'template' => $regime === 'landing' ? 'landing' : 'default',
                        'updated_at' => $now,
                    ];
                    if ((int) ($existing['is_mockup'] ?? 0) === 1) {
                        $reconcile['status'] = ENVIRONMENT === 'production' ? 'draft' : 'publish';
                        if (trim((string) ($existing['ringkasan'] ?? '')) === '') {
                            $reconcile['ringkasan'] = $summary;
                        }
                    }
                    $db->table('halaman')->where('id', $pageId)->update($reconcile);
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

                $this->ensureLandingTextBlock(
                    $db,
                    $pageId,
                    1,
                    'page.' . $code . '.intro',
                    $this->copy[$code] ?? '',
                    $now
                );
            }

            $this->seedIndexButtons($db, $pageIds, $now);
            $this->seedSpecialObjects($db, $pageIds, $now);
            $this->seedLandingCtas($db, $pageIds, $now);
            $this->seedLandingNews($db, $pageIds, $now);
            $this->seedLandingSapa($db, $pageIds, $now);
            $this->seedLandingSupplementary($db, $pageIds, $now);
            $this->seedLandingSettings($db, $now);

            if ($db->transStatus() === false) {
                throw new RuntimeException('Transaksi seed halaman gagal.');
            }
            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();
            throw $exception;
        }
    }

    private function seedIndexButtons($db, array $pageIds, string $now): void
    {
        $type = $db->table('jenis_objek')->where('kode', 'tombol_cta')->where('aktif', 1)->get()->getRowArray();
        if (! $type) throw new RuntimeException('Registry tombol_cta belum tersedia. Jalankan PpidRegistrySeeder terlebih dahulu.');

        foreach ($this->indexChildren as $parentCode => $children) {
            foreach ($children as $index => $childCode) {
                $page = $this->pages[$childCode];
                $name = 'SEED:' . $parentCode . ':' . $childCode . ':CTA';
                $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
                if (! $object) {
                    $db->table('objek')->insert([
                        'jenis_objek_id' => (int) $type['id'],
                        'nama' => $name,
                        'data' => json_encode(['label' => $page[0], 'url' => '/' . $page[1], 'teks_aksesibilitas' => 'Buka halaman ' . $page[0]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                        'konfigurasi' => json_encode(['gaya' => 'primary', 'buka_tab_baru' => false]),
                        'aktif' => 1,
                        'is_mockup' => 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $objectId = (int) $db->insertID();
                } else {
                    $objectId = (int) $object['id'];
                }
                $this->attachSeedObject($db, (int) $pageIds[$parentCode], $objectId, 2 + $index, $now);
            }
        }
    }

    private function seedSpecialObjects($db, array $pageIds, string $now): void
    {
        $specs = [
            // Beranda uses the same halaman_blok + Library renderer as every page.
            // This local Datatable is explicitly simulated, never presented as official data.
            '1' => ['datatable', 'Beranda — Pengumuman Simulasi', [], [
                'judul_tabel' => 'Pengumuman Terbaru',
                'pengantar' => 'Konten simulasi untuk pengujian; bukan pengumuman resmi.',
                'kolom' => [['field' => 'judul', 'label' => 'Pengumuman'], ['field' => 'ringkasan', 'label' => 'Keterangan']],
                'search' => false,
                'jumlah_baris' => 3,
            ], [
                ['[SIMULASI] Informasi Layanan Publik', 'SIMULASI — Contoh pengumuman untuk menguji tampilan Beranda.'],
                ['[SIMULASI] Agenda Kegiatan Madrasah', 'SIMULASI — Jadwal kegiatan belum berasal dari sumber resmi.'],
                ['[SIMULASI] Pembaruan Informasi PPID', 'SIMULASI — Contoh informasi; bukan pemberitahuan resmi.'],
            ]],
            '2_E' => ['embed_internal', 'Struktur Organisasi — Embed', ['judul' => 'Bagan Struktur Organisasi', 'sumber_kode' => '', 'path' => ''], [], null],
            '4_A' => ['embed_internal', 'PTSP — Formulir', ['judul' => 'Formulir Layanan PTSP', 'sumber_kode' => '', 'path' => ''], [], null],
            '4_B' => ['embed_internal', 'Pengaduan — Formulir', ['judul' => 'Formulir Pengaduan', 'sumber_kode' => '', 'path' => ''], [], null],
            '5_C' => ['embed_internal', 'Kabar Madrasah — Sumber Eksternal', ['judul' => 'Kabar Madrasah', 'sumber_kode' => '', 'path' => ''], [], null],
            '5_F' => ['embed_internal', 'Pengadaan — Sumber Eksternal', ['judul' => 'Informasi Pengadaan Barang dan Jasa', 'sumber_kode' => '', 'path' => ''], [], null],
            '5_D' => ['album_foto_drive', 'Galeri — Google Drive', ['judul' => 'Galeri Kegiatan Madrasah', 'deskripsi' => 'Sumber folder Drive menunggu konfigurasi resmi.', 'sumber_kode' => ''], ['kolom' => 3, 'tampilkan_caption' => true, 'cache_menit' => 30], null],
            '4_C' => ['datatable', 'Tata Cara Layanan — Tabel Prosedur', [], ['judul_tabel' => 'Daftar Prosedur dan Dokumen Layanan', 'pengantar' => 'Data simulasi untuk pengujian; rincian resmi menunggu verifikasi.', 'kolom' => [['field' => 'judul', 'label' => 'Prosedur'], ['field' => 'ringkasan', 'label' => 'Keterangan'], ['field' => 'status', 'label' => 'Status data']], 'search' => true, 'jumlah_baris' => 10], [
                ['Tata Cara Permohonan Informasi', 'SIMULASI — Tahapan dan persyaratan permohonan informasi.'],
                ['Tata Cara Pengajuan Keberatan', 'SIMULASI — Tahapan pengajuan keberatan informasi.'],
                ['Tata Cara Sengketa Informasi', 'SIMULASI — Informasi tahapan sengketa informasi.'],
                ['SOP Layanan', 'SIMULASI — Dokumen SOP layanan menunggu berkas resmi.'],
                ['Pengaduan dan Whistleblowing', 'SIMULASI — Prosedur pengaduan masyarakat.'],
                ['Layanan Ramah Disabilitas dan Kelompok Rentan', 'SIMULASI — Informasi layanan kelompok rentan.'],
                ['Maklumat Pelayanan', 'SIMULASI — Contoh dokumen maklumat pelayanan; naskah resmi menunggu verifikasi.'],
                ['Jadwal Pelayanan', 'SIMULASI — Jadwal resmi menunggu konfirmasi pengelola.'],
                ['Biaya dan Tarif Layanan', 'SIMULASI — Rincian biaya/tarif resmi menunggu verifikasi.'],
                ['Strategi dan Metode PPEM', 'SIMULASI — Penjelasan strategi dan metode PPEM menunggu materi resmi.'],
            ]],
            '5_A' => ['datatable', 'Informasi Berkala — Tabel Dokumen', [], ['judul_tabel' => 'Daftar Informasi Berkala', 'pengantar' => 'Seluruh baris bertanda SIMULASI dan bukan dokumen resmi.', 'kolom' => [['field' => 'judul', 'label' => 'Nama Dokumen'], ['field' => 'ringkasan', 'label' => 'Kategori / Keterangan'], ['field' => 'tanggal', 'label' => 'Tanggal']], 'search' => true, 'jumlah_baris' => 10], [
                ['Program dan Kegiatan Madrasah', 'SIMULASI — Dokumen program dan kegiatan.'],
                ['Program Kerja Waka', 'SIMULASI — Dokumen program kerja Wakil Kepala Madrasah.'],
                ['Program Kerja Kelas Unggulan', 'SIMULASI — Dokumen program kelas unggulan.'],
                ['Program Kerja SRA', 'SIMULASI — Dokumen program Sekolah Ramah Anak.'],
                ['Program Kerja Adiwiyata', 'SIMULASI — Dokumen program Adiwiyata.'],
                ['Program Kerja OMAT', 'SIMULASI — Dokumen program OMAT.'],
                ['Laporan Tahunan', 'SIMULASI — Dokumen laporan tahunan.'],
            ]],
            '5_B' => ['datatable', 'Informasi Serta Merta — Tabel Pengumuman', [], ['judul_tabel' => 'Pengumuman dan Informasi Penting', 'pengantar' => 'Data simulasi untuk pengujian tampilan dan pencarian.', 'kolom' => [['field' => 'judul', 'label' => 'Pengumuman'], ['field' => 'ringkasan', 'label' => 'Keterangan'], ['field' => 'tanggal', 'label' => 'Tanggal']], 'search' => true, 'jumlah_baris' => 10], [
                ['Pengumuman Kegiatan — Simulasi', 'SIMULASI — Contoh pengumuman kegiatan madrasah.'],
                ['Informasi Penting — Simulasi', 'SIMULASI — Contoh informasi penting/mendesak.'],
            ]],
            '5_G' => ['datatable', 'Prestasi — Tabel Capaian', [], ['judul_tabel' => 'Daftar Prestasi (Data Simulasi)', 'pengantar' => 'Nama dan capaian berikut fiktif untuk pengujian; bukan prestasi nyata.', 'kolom' => [['field' => 'judul', 'label' => 'Prestasi'], ['field' => 'ringkasan', 'label' => 'Bidang / Peraih'], ['field' => 'tanggal', 'label' => 'Tahun']], 'search' => true, 'jumlah_baris' => 10], [
                ['[DUMMY] Juara Lomba Sains', 'SIMULASI — Akademik / Tim Peserta Didik Fiktif.'],
                ['[DUMMY] Juara Festival Seni', 'SIMULASI — Nonakademik / Tim Peserta Didik Fiktif.'],
            ]],
        ];

        foreach ($specs as $pageCode => [$typeCode, $label, $data, $config, $items]) {
            $type = $db->table('jenis_objek')->where('kode', $typeCode)->where('aktif', 1)->get()->getRowArray();
            if (! $type) throw new RuntimeException('Jenis objek belum tersedia: ' . $typeCode);
            $name = 'SEED:' . $pageCode . ':' . $label;
            $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
            if (! $object) {
                $db->table('objek')->insert([
                    'jenis_objek_id' => (int) $type['id'],
                    'nama' => $name,
                    'data' => json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode($config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'aktif' => 1,
                    'is_mockup' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $objectId = (int) $db->insertID();
            } else {
                $objectId = (int) $object['id'];
            }
            $this->attachSeedObject($db, (int) $pageIds[$pageCode], $objectId, $pageCode === '1' ? 4 : 2, $now);

            if (is_array($items)) {
                foreach ($items as $index => [$title, $summary]) {
                    $slug = 'seed-' . strtolower(str_replace('_', '-', $pageCode)) . '-' . ($index + 1);
                    $exists = $db->table('item_konten')->where('slug', $slug)->get()->getRowArray();
                    if (! $exists) {
                        $db->table('item_konten')->insert([
                            'objek_id' => $objectId,
                            'judul' => '[SIMULASI] ' . $title,
                            'slug' => $slug,
                            'ringkasan' => $summary,
                            'isi' => $summary,
                            'urutan' => $index + 1,
                            'status' => ENVIRONMENT === 'production' ? 'draft' : 'publish',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    } elseif (ENVIRONMENT === 'production' && $exists['status'] === 'publish') {
                        $db->table('item_konten')->where('id', (int) $exists['id'])->update(['status' => 'draft', 'updated_at' => $now]);
                    }
                }
            }
        }
    }

    /**
     * Provide functional hero defaults only when no operator value exists.
     */
    private function seedLandingSettings($db, string $now): void
    {
        $defaults = [
            'landing_hero_slides' => json_encode([[
                'judul' => 'Informasi Publik MTsN 4 Jombang',
                'deskripsi' => 'Akses informasi, dokumentasi, program, dan layanan madrasah secara terbuka dalam satu portal.',
                'portal_label' => 'Jelajahi Informasi', 'portal_url' => '/info-publikasi',
                'manajemen_label' => 'Layanan PPID', 'manajemen_url' => '/ppid',
            ]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'landing_hero_autoplay' => '7',
        ];

        foreach ($defaults as $key => $value) {
            $row = $db->table('settings')->where('class', 'Ppid')->where('key', $key)->get()->getRowArray();
            if ($row) {
                if (trim((string) ($row['value'] ?? '')) === '') {
                    $db->table('settings')->where('id', (int) $row['id'])->update([
                        'value' => $value, 'type' => 'string',
                        'updated_at' => $now,
                    ]);
                }
                continue;
            }
            $db->table('settings')->insert([
                'class' => 'Ppid', 'key' => $key, 'value' => $value,
                'type' => 'string',
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    private function seedLandingCtas($db, array $pageIds, string $now): void
    {
        $type = $db->table('jenis_objek')->where('kode', 'tombol_cta')->where('aktif', 1)->get()->getRowArray();
        if (! $type) throw new RuntimeException('Registry tombol_cta belum tersedia.');

        $links = [
            ['PORTAL_MATSAFOUR', 'MATSAFOUR', 'https://matsafour.mtsn4jombang.sch.id/'],
            ['PORTAL_SLA_SKS', 'SLA-SKS', 'https://sla-sks.mtsn4jombang.sch.id/'],
            ['PORTAL_SAPA', 'SAPA', 'https://sapa.mtsn4jombang.sch.id/'],
            ['PORTAL_PENGUMUMAN', 'PENGUMUMAN', 'https://pengumuman.mtsn4jombang.sch.id/'],
            ['PORTAL_CBT', 'CBT', 'https://cbt.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_SISFOUR', 'SISFOUR', 'https://sisfour.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_PROGURU', 'PROGURU', 'https://proguru.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_SARPRAS', 'SARPRAS', 'https://sarpras.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_KANTIN', 'KANTIN', 'https://kantin.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_RDM', 'RDM', 'https://rdm.mtsn4jombang.sch.id/'],
            ['MANAJEMEN_KMP_RDM', 'KMP-RDM', 'https://kmp-rdm.mtsn4jombang.sch.id/'],
        ];

        // Retire only the five known legacy seed CTA placements; keep reusable instances intact.
        $legacyNames = ['SEED:1:Beranda:CTA:3','SEED:1:Beranda:CTA:4','SEED:1:Beranda:CTA:5','SEED:1:Beranda:CTA:6','SEED:1:Beranda:CTA:7'];
        $legacyIds = array_map('intval', array_column(
            $db->table('objek')->select('id')->whereIn('nama', $legacyNames)->get()->getResultArray(),
            'id'
        ));
        if ($legacyIds !== []) {
            $db->table('halaman_blok')->where('halaman_id', (int) $pageIds['1'])
                ->whereIn('objek_id', $legacyIds)->where('deleted_at', null)
                ->update(['deleted_at' => $now, 'updated_at' => $now]);
        }

        $this->ensureLandingTextBlock($db, (int) $pageIds['1'], 9, 'landing.portal_heading', '<h2>Portal Layanan Digital Madrasah</h2><p>Seluruh portal layanan dan sistem manajemen madrasah dalam satu tempat. Tautan awal ini perlu diverifikasi sebelum publikasi.</p>', $now);

        foreach ($links as $index => [$code, $label, $url]) {
            $name = 'SEED:1:Beranda:CTA:' . $code;
            $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
            if (! $object) {
                $db->table('objek')->insert([
                    'jenis_objek_id' => (int) $type['id'],
                    'nama' => $name,
                    'data' => json_encode([
                        'label' => $label,
                        'url' => $url,
                        'teks_aksesibilitas' => 'Buka ' . $label,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode(['gaya' => $index === 0 ? 'primary' : 'outline', 'buka_tab_baru' => false]),
                    'aktif' => 1,
                    'is_mockup' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $objectId = (int) $db->insertID();
            } else {
                $objectId = (int) $object['id'];
                // Reconcile only this seeder-owned instance; never overwrite operator-created objects.
                $db->table('objek')->where('id', $objectId)->update([
                    'jenis_objek_id' => (int) $type['id'],
                    'data' => json_encode([
                        'label' => $label,
                        'url' => $url,
                        'teks_aksesibilitas' => 'Buka ' . $label,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode(['gaya' => $index === 0 ? 'primary' : 'outline', 'buka_tab_baru' => false]),
                    'aktif' => 1,
                    'is_mockup' => 1,
                    'updated_at' => $now,
                ]);
            }

            $this->attachSeedObject($db, (int) $pageIds['1'], $objectId, 10 + $index, $now);
        }

        $this->ensureLandingTextBlock($db, (int) $pageIds['1'], 29, 'landing.program_heading', '<h2>Program Madrasah</h2><p>Berikut beberapa program madrasah. Seluruh keterangan awal merupakan konten simulasi dan dapat diperbarui melalui CMS.</p>', $now);
        $programs = [
            ['6_A', 'Program Madrasah', '/program-madrasah/program-madrasah'],
            ['6_B', 'Kelas Unggulan', '/program-madrasah/kelas-unggulan'],
            ['6_C', 'Sekolah Ramah Anak', '/program-madrasah/sra'],
        ];
        foreach ($programs as $index => [$code, $label, $url]) {
            $name = 'SEED:1:Beranda:Program:' . $code;
            $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
            if (! $object) {
                $db->table('objek')->insert([
                    'jenis_objek_id' => (int) $type['id'],
                    'nama' => $name,
                    'data' => json_encode(['label' => $label, 'url' => $url, 'teks_aksesibilitas' => 'Buka ' . $label], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode(['gaya' => 'outline', 'buka_tab_baru' => false]),
                    'aktif' => 1,
                    'is_mockup' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $objectId = (int) $db->insertID();
            } else {
                $objectId = (int) $object['id'];
                // Keep the starter program links aligned with the canonical seed definitions.
                $db->table('objek')->where('id', $objectId)->update([
                    'jenis_objek_id' => (int) $type['id'],
                    'data' => json_encode([
                        'label' => $label,
                        'url' => $url,
                        'teks_aksesibilitas' => 'Buka ' . $label,
                    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode(['gaya' => 'outline', 'buka_tab_baru' => false]),
                    'aktif' => 1,
                    'is_mockup' => 1,
                    'updated_at' => $now,
                ]);
            }
            $this->attachSeedObject($db, (int) $pageIds['1'], $objectId, 30 + $index, $now);
        }
    }


    private function ensureLandingTextBlock($db, int $pageId, int $order, string $seedKey, string $content, string $now): void
    {
        $marker = json_encode(['_seed_key' => $seedKey], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $existing = $db->table('halaman_blok')
            ->where('halaman_id', $pageId)
            ->where('jenis_blok', 'teks_kaya')
            ->where('konfigurasi_override', $marker)
            ->where('deleted_at', null)
            ->get()->getRowArray();

        if ($existing) return;

        // Adopt an untouched legacy seed block without changing operator edits.
        $legacy = $db->table('halaman_blok')
            ->where('halaman_id', $pageId)
            ->where('jenis_blok', 'teks_kaya')
            ->where('konten', $content)
            ->where('deleted_at', null)
            ->get()->getRowArray();
        if ($legacy) {
            $db->table('halaman_blok')->where('id', (int) $legacy['id'])->update([
                'konfigurasi_override' => $marker,
                'updated_at' => $now,
            ]);
            return;
        }

        // Never claim an operator block merely because it occupies the seed's old order.
        $occupied = $db->table('halaman_blok')
            ->where('halaman_id', $pageId)
            ->where('urutan', $order)
            ->where('deleted_at', null)
            ->countAllResults();
        if ($occupied > 0) {
            $maxOrder = (int) ($db->table('halaman_blok')
                ->selectMax('urutan')->where('halaman_id', $pageId)
                ->where('deleted_at', null)->get()->getRow('urutan') ?? 0);
            $order = $maxOrder + 1;
        }

        $db->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'teks_kaya',
            'konten' => $content,
            'konfigurasi_override' => $marker,
            'urutan' => $order,
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function seedLandingNews($db, array $pageIds, string $now): void
    {
        $type = $db->table('jenis_objek')->where('kode', 'datatable')->where('aktif', 1)->get()->getRowArray();
        if (! $type) throw new RuntimeException('Registry datatable belum tersedia.');

        $name = 'SEED:1:Beranda — Kabar Terbaru WordPress';
        $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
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
        $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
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


    private function seedLandingSupplementary($db, array $pageIds, string $now): void
    {
        $this->ensureLandingTextBlock(
            $db, (int) $pageIds['1'], 45, 'landing.statistics_heading',
            '<h2>Statistik Madrasah</h2><p>Ringkasan profil kelembagaan. Seluruh angka di bawah adalah data simulasi untuk pengembangan, bukan data resmi.</p>',
            $now
        );

        $type = $db->table('jenis_objek')->where('kode', 'statistik')->where('aktif', 1)->get()->getRowArray();
        if (!$type) throw new RuntimeException('Registry statistik belum tersedia.');
        $metrics = [
            ['Peserta Didik', '1.234', 'orang', 'SIMULASI — ganti dengan rekap peserta didik terverifikasi.'],
            ['Pendidik dan Tenaga Kependidikan', '85', 'orang', 'SIMULASI — ganti dengan data GTK terverifikasi.'],
            ['Rombongan Belajar', '36', 'rombel', 'SIMULASI — ganti dengan data rombel terverifikasi.'],
            ['Ruang dan Fasilitas', '42', 'unit', 'SIMULASI — ganti dengan inventaris sarana prasarana.'],
        ];
        foreach ($metrics as $index => [$label, $value, $unit, $note]) {
            $name = 'SEED:1:Statistik Madrasah:' . ($index + 1);
            $object = $db->table('objek')->where('nama', $name)->where('deleted_at', null)->get()->getRowArray();
            if (!$object) {
                $db->table('objek')->insert([
                    'jenis_objek_id' => (int) $type['id'],
                    'nama' => $name,
                    'data' => json_encode(['label' => $label, 'nilai' => $value, 'satuan' => $unit, 'keterangan' => $note], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'konfigurasi' => json_encode(['warna' => 'forest']),
                    'aktif' => 1, 'is_mockup' => 1,
                    'created_at' => $now, 'updated_at' => $now,
                ]);
                $objectId = (int) $db->insertID();
            } else {
                $objectId = (int) $object['id'];
            }
            $this->attachSeedObject($db, (int) $pageIds['1'], $objectId, 46 + $index, $now);
        }

        $this->ensureLandingTextBlock(
            $db, (int) $pageIds['1'], 55, 'landing.gallery_heading',
            '<h2>Galeri dan Dokumentasi</h2><p>Dokumentasi kegiatan madrasah dari album foto yang dikelola melalui Library Objek. Sumber album akan tampil setelah folder Drive tepercaya dikonfigurasi.</p>',
            $now
        );
        $gallery = $db->table('objek')->where('nama', 'SEED:5_D:Galeri — Google Drive')->where('deleted_at', null)->get()->getRowArray();
        if ($gallery) $this->attachSeedObject($db, (int) $pageIds['1'], (int) $gallery['id'], 56, $now);
        $this->ensureLandingTextBlock(
            $db, (int) $pageIds['1'], 60, 'landing.contact_heading',
            '<h2>Kontak dan Kanal Resmi</h2><p>Alamat: [SIMULASI—GANTI dengan alamat resmi]. Email: [SIMULASI—GANTI]. Telepon: [SIMULASI—GANTI]. Perbarui informasi kontak dan tautan media sosial melalui Pengaturan Umum dan Sosial Media sebelum publikasi.</p>',
            $now
        );
    }

    private function attachSeedObject($db, int $pageId, int $objectId, int $order, string $now): void
    {
        $existing = $db->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('jenis_blok', 'objek')
            ->where('objek_id', $objectId)->where('deleted_at', null)->get()->getRowArray();
        // Existing placements are operator-owned once created: preserve order,
        // active/hidden state and per-placement overrides on every seed rerun.
        if ($existing) return;

        $db->table('halaman_blok')->insert([
            'halaman_id' => $pageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId,
            'konfigurasi_override' => null, 'urutan' => $order, 'aktif' => 1,
            'created_at' => $now, 'updated_at' => $now,
        ]);
    }}
