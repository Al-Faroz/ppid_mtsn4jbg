<?php

use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/** @internal */
final class ObjekManagementTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use FeatureTestTrait;

    private $fixtureDb;
    private string $suffix;
    private ?int $operatorId = null;
    private ?int $objectTypeId = null;
    private bool $createdObjectType = false;
    private ?int $ctaTypeId = null;
    private bool $createdCtaType = false;
    private ?int $grafikTypeId = null;
    private ?int $datatableTypeId = null;
    private ?int $albumTypeId = null;
    private bool $createdAlbumType = false;
    private bool $createdGrafikType = false;
    private bool $createdDatatableType = false;
    private array $objectIds = [];
    private array $pageIds = [];
    private array $driveSourceKeys = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixtureDb = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));
        $now = date('Y-m-d H:i:s');

        // CTA fixture mandiri: tes tidak boleh bergantung pada DatabaseSeeder lokal/CI.
        $ctaType = $this->fixtureDb->table('jenis_objek')->where('kode', 'tombol_cta')->get()->getRowArray();
        if ($ctaType) $this->ctaTypeId = (int) $ctaType['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'tombol_cta', 'nama' => 'Tombol CTA', 'template_render' => 'tombol_cta',
                'skema_field' => json_encode(['fields' => ['label', 'url', 'teks_aksesibilitas']], JSON_THROW_ON_ERROR),
                'konfigurasi_default' => json_encode(['gaya' => 'primary', 'buka_tab_baru' => false], JSON_THROW_ON_ERROR),
                'kontainer' => 0, 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $this->ctaTypeId = (int) $this->fixtureDb->insertID();
            $this->createdCtaType = true;
        }

        $grafikType = $this->fixtureDb->table('jenis_objek')->where('kode', 'grafik')->get()->getRowArray();
        if ($grafikType) $this->grafikTypeId = (int) $grafikType['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'grafik', 'nama' => 'Grafik', 'template_render' => 'grafik',
                'skema_field' => json_encode(['fields' => ['judul', 'jenis', 'legenda', 'label', 'nilai']], JSON_THROW_ON_ERROR),
                'konfigurasi_default' => json_encode(['jenis' => 'bar', 'warna' => 'emerald', 'tinggi' => 300], JSON_THROW_ON_ERROR),
                'kontainer' => 0, 'aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $this->grafikTypeId = (int) $this->fixtureDb->insertID();
            $this->createdGrafikType = true;
        }

        $datatableType = $this->fixtureDb->table('jenis_objek')->where('kode', 'datatable')->get()->getRowArray();
        if ($datatableType) $this->datatableTypeId = (int) $datatableType['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'datatable', 'nama' => 'Datatable', 'template_render' => 'datatable',
                'skema_field' => '{}', 'konfigurasi_default' => '{}', 'kontainer' => 0,
                'aktif' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $this->datatableTypeId = (int) $this->fixtureDb->insertID();
            $this->createdDatatableType = true;
        }

        $albumType = $this->fixtureDb->table('jenis_objek')->where('kode', 'album_foto_drive')->get()->getRowArray();
        if ($albumType) $this->albumTypeId = (int) $albumType['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert(['kode'=>'album_foto_drive','nama'=>'Album Foto Google Drive','template_render'=>'album_foto_drive','skema_field'=>'{}','konfigurasi_default'=>'{}','kontainer'=>0,'aktif'=>1,'created_at'=>$now,'updated_at'=>$now]);
            $this->albumTypeId = (int) $this->fixtureDb->insertID();
            $this->createdAlbumType = true;
        }

        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'statistik')->get()->getRowArray();
        if ($type) $this->objectTypeId = (int) $type['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert(['kode'=>'statistik','nama'=>'Statistik/Angka','template_render'=>'statistik','skema_field'=>'{}','konfigurasi_default'=>'{}','kontainer'=>0,'aktif'=>1,'created_at'=>$now,'updated_at'=>$now]);
            $this->objectTypeId = (int) $this->fixtureDb->insertID();
            $this->createdObjectType = true;
        }
        $this->fixtureDb->table('users')->insert(['username' => 'objek-' . $this->suffix, 'active' => 1, 'created_at' => $now, 'updated_at' => $now]);
        $this->operatorId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert(['user_id' => $this->operatorId, 'group' => 'operator', 'created_at' => $now]);
        $user = new User(['id' => $this->operatorId, 'username' => 'objek-' . $this->suffix, 'active' => 1]);
        $user->setGroupsCache(['operator']);
        $user->setIdentities([]);
        $this->actingAs($user);
        $this->withSession($_SESSION);
    }

    protected function tearDown(): void
    {
        if (auth()->loggedIn()) auth()->logout();
        $_SESSION = [];
        $this->withSession([]);
        if ($this->fixtureDb !== null) {
            foreach ($this->driveSourceKeys as $sourceKey) {
                $this->fixtureDb->table('drive_album_file')->where('source_key', $sourceKey)->delete();
                $this->fixtureDb->table('drive_album_sync_log')->where('source_key', $sourceKey)->delete();
            }
            if ($this->pageIds !== []) {
                $blockIds = array_map('intval', array_column($this->fixtureDb->table('halaman_blok')->select('id')->whereIn('halaman_id', $this->pageIds)->get()->getResultArray(), 'id'));
                if ($blockIds !== []) {
                    $this->fixtureDb->table('halaman_blok_media')->whereIn('halaman_blok_id', $blockIds)->delete();
                    $this->fixtureDb->table('log_audit')->where('entitas', 'halaman_blok')->whereIn('entitas_id', array_merge($blockIds, $this->pageIds))->delete();
                    $this->fixtureDb->table('halaman_blok')->whereIn('id', $blockIds)->delete();
                }
                $this->fixtureDb->table('halaman')->whereIn('id', $this->pageIds)->delete();
            }
            if ($this->objectIds !== []) {
                $this->fixtureDb->table('item_konten')->whereIn('objek_id', $this->objectIds)->delete();
                $this->fixtureDb->table('log_audit')->where('entitas', 'objek')->whereIn('entitas_id', $this->objectIds)->delete();
                $this->fixtureDb->table('objek')->whereIn('id', $this->objectIds)->delete();
            }
            if ($this->createdObjectType && $this->objectTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->delete();
            if ($this->createdCtaType && $this->ctaTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->ctaTypeId)->delete();
            if ($this->createdGrafikType && $this->grafikTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->grafikTypeId)->delete();
            if ($this->createdDatatableType && $this->datatableTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->datatableTypeId)->delete();
            if ($this->createdAlbumType && $this->albumTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->albumTypeId)->delete();
            if ($this->operatorId !== null) {
                foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) $this->fixtureDb->table($table)->where('user_id', $this->operatorId)->delete();
                $this->fixtureDb->table('users')->where('id', $this->operatorId)->delete();
            }
        }
        parent::tearDown();
    }

    public function testDatatableUsesAndPersistsRegistryDefaultsWhenOptionsAreOmitted(): void
    {
        $form = $this->get('/manager/objek/new?jenis=datatable');
        $form->assertOK();
        $body = (string) $form->response()->getBody();
        $this->assertStringContainsString('value="tabel" selected', $body);
        $this->assertStringContainsString('value="tanpa_dokumen" selected', $body);
        $this->assertStringContainsString('name="opsi[jumlah_baris]" value="10"', $body);

        $name = 'Datatable default ' . $this->suffix;
        $this->postWithCsrf('/manager/objek', [
            'jenis_objek_id' => (string) $this->datatableTypeId,
            'nama' => $name,
            'konten' => [],
            'opsi' => [],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirectTo('manager/objek');

        $row = $this->fixtureDb->table('objek')->where('nama', $name)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $config = json_decode($row['konfigurasi'], true);
        $this->assertSame('tabel', $config['tampilan']);
        $this->assertSame('tanpa_dokumen', $config['profil_dokumen']);
        $this->assertSame(10, $config['jumlah_baris']);
        $this->assertTrue($config['search']);
        $this->assertSame([['field' => 'judul', 'label' => 'Judul']], $config['kolom']);
        $this->assertSame('', $config['dataset_sumber']);
        $this->assertArrayNotHasKey('mode_aksi', $config);
        $this->assertArrayNotHasKey('sumber', $config);
    }

    public function testDatatableCanSelectWordPressNewsCardPresentation(): void
    {
        $name = 'Datatable kartu berita ' . $this->suffix;
        $this->postWithCsrf('/manager/objek', [
            'jenis_objek_id' => (string) $this->datatableTypeId,
            'nama' => $name,
            'konten' => [],
            'opsi' => [
                'dataset_sumber' => 'wordpress.berita',
                'tampilan' => 'kartu',
                'kolom' => [['field' => 'judul', 'label' => 'Judul']],
            ],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirectTo('manager/objek');

        $row = $this->fixtureDb->table('objek')->where('nama', $name)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $config = json_decode($row['konfigurasi'], true);
        $this->assertSame('wordpress.berita', $config['dataset_sumber']);
        $this->assertSame('kartu', $config['tampilan']);
    }

    public function testDatatableSortConfigurationIsValidatedAndPersisted(): void
    {
        $name = 'Datatable sorting ' . $this->suffix;
        $this->postWithCsrf('/manager/objek', [
            'jenis_objek_id' => (string) $this->datatableTypeId,
            'nama' => $name,
            'konten' => [],
            'opsi' => [
                'kolom' => [['field' => 'judul', 'label' => 'Judul']],
                'urutkan_berdasarkan' => 'tanggal',
                'arah_urutan' => 'desc',
            ],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirectTo('manager/objek');

        $row = $this->fixtureDb->table('objek')->where('nama', $name)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $config = json_decode($row['konfigurasi'], true);
        $this->assertSame('tanggal', $config['urutkan_berdasarkan']);
        $this->assertSame('desc', $config['arah_urutan']);

        $invalidName = $name . ' invalid';
        $this->postWithCsrf('/manager/objek', [
            'jenis_objek_id' => (string) $this->datatableTypeId,
            'nama' => $invalidName,
            'konten' => [],
            'opsi' => [
                'urutkan_berdasarkan' => 'judul; DROP TABLE item_konten',
                'arah_urutan' => 'sideways',
            ],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirect();

        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $invalidName)->countAllResults());
    }

    public function testDatatableRejectsMoreThanEightSubmittedColumns(): void
    {
        $columns = [];
        for ($index = 0; $index < 9; $index++) {
            $columns[] = ['field' => 'judul', 'label' => 'Kolom ' . ($index + 1)];
        }

        $this->postWithCsrf('/manager/objek', [
            'jenis_objek_id' => (string) $this->datatableTypeId,
            'nama' => 'Datatable Uji ' . $this->suffix,
            'konten' => [],
            'opsi' => [
                'profil_dokumen' => 'tanpa_dokumen',
                'kolom' => $columns,
                'search' => '1',
                'jumlah_baris' => '10',
            ],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirect();

        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', 'Datatable Uji ' . $this->suffix)->countAllResults());
    }

    public function testOperatorCanCreateObjectWithTypedFieldsPaletteAndAuditLog(): void
    {
        $this->postWithCsrf('/manager/objek', $this->input())->assertRedirectTo('manager/objek');
        $row = $this->fixtureDb->table('objek')->where('nama', 'Objek ' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $savedData = json_decode($row['data'], true);
        $this->assertSame('Tentang PPID', $savedData['label']);
        $this->assertEquals(12, $savedData['nilai']);
        $this->assertSame(['warna' => 'emerald'], json_decode($row['konfigurasi'], true));
        $this->assertSame((string) $this->operatorId, (string) $row['dibuat_oleh']);
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas', 'objek')->where('entitas_id', $row['id'])->where('aksi', 'buat')->countAllResults());
    }


    public function testCtaAcceptsSafeInternalRouteAndPersistsAccessibilityText(): void
    {
        $type = ['id' => $this->ctaTypeId];
        $this->assertNotNull($this->ctaTypeId);
        $payload = [
            'jenis_objek_id' => (string) $type['id'],
            'nama' => 'CTA internal ' . $this->suffix,
            'konten' => ['label' => 'Lihat layanan', 'url' => '/layanan/permohonan', 'teks_aksesibilitas' => 'Buka halaman layanan permohonan'],
            'opsi' => ['gaya' => 'primary', 'buka_tab_baru' => '0'],
            'aktif' => '1',
            'is_mockup' => '0',
        ];

        $this->postWithCsrf('/manager/objek', $payload)->assertRedirectTo('manager/objek');
        $row = $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $data = json_decode($row['data'], true);
        $this->assertSame('/layanan/permohonan', $data['url']);
        $this->assertSame('Buka halaman layanan permohonan', $data['teks_aksesibilitas']);
    }

    public function testCtaAcceptsOnlyHttpHttpsExternalUrls(): void
    {
        $type = ['id' => $this->ctaTypeId];
        $this->assertNotNull($this->ctaTypeId);
        $payload = [
            'jenis_objek_id' => (string) $type['id'],
            'nama' => 'CTA eksternal ' . $this->suffix,
            'konten' => ['label' => 'Portal', 'url' => 'https://example.org/portal', 'teks_aksesibilitas' => 'Buka portal eksternal'],
            'opsi' => ['gaya' => 'outline', 'buka_tab_baru' => '1'],
            'aktif' => '1',
            'is_mockup' => '0',
        ];

        $this->postWithCsrf('/manager/objek', $payload)->assertRedirectTo('manager/objek');
        $row = $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $this->assertSame('https://example.org/portal', json_decode($row['data'], true)['url']);
        $this->assertTrue(json_decode($row['konfigurasi'], true)['buka_tab_baru']);
    }

    public function testCtaRejectsDangerousAndProtocolRelativeDestinations(): void
    {
        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'tombol_cta')->get()->getRowArray();
        $this->assertIsArray($type);
        foreach (['javascript:alert(1)', 'data:text/html,test', 'vbscript:msgbox(1)', '//evil.example/path', '/../admin', '/%252fevil.example/path', '/foo/%252e%252e/admin', '/foo/%255cadmin'] as $index => $destination) {
            $payload = [
                'jenis_objek_id' => (string) $type['id'],
                'nama' => 'CTA invalid ' . $index . ' ' . $this->suffix,
                'konten' => ['label' => 'Tidak aman', 'url' => $destination, 'teks_aksesibilitas' => 'Tombol tidak aman'],
                'opsi' => ['gaya' => 'primary', 'buka_tab_baru' => '0'],
                'aktif' => '1',
                'is_mockup' => '0',
            ];
            $this->postWithCsrf('/manager/objek', $payload)->assertRedirect();
            $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->countAllResults());
        }
    }

    public function testGrafikFormUsesChartSpecificLabelInsteadOfCtaLabel(): void
    {
        $response = $this->get('/manager/objek/new?jenis=grafik');
        $response->assertOK();
        $response->assertSee('Label data');
        $response->assertDontSee('Label tombol');
    }

    public function testStatistikSapaDatasetFormExplainsAuthoritativeSnapshotAndManualMode(): void
    {
        $response = $this->get('/manager/objek/new?jenis=statistik');
        $response->assertOK();
        $response->assertSee('Kosongkan untuk memakai nilai manual.');
        $response->assertSee('hanya snapshot SAPA tervalidasi yang ditampilkan');
        $response->assertDontSee('nilai manual tetap menjadi fallback');
    }

    public function testStatistikSapaOverviewCanBeSelectedAndSaved(): void
    {
        $form = $this->get('/manager/objek/new?jenis=statistik');
        $form->assertOK();
        $form->assertSee('value="sapa.overview"');
        $form->assertSee('SAPA — Panel ringkasan layanan');

        $payload = [
            'jenis_objek_id' => (string) $this->objectTypeId,
            'nama' => 'Panel SAPA ' . $this->suffix,
            'konten' => ['label' => 'Ringkasan SAPA', 'nilai' => '', 'satuan' => '', 'keterangan' => ''],
            'opsi' => ['dataset_kode' => 'sapa.overview', 'warna' => 'emerald'],
            'aktif' => '1',
            'is_mockup' => '1',
        ];

        $this->postWithCsrf('/manager/objek', $payload)->assertRedirectTo('manager/objek');
        $row = $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $config = json_decode($row['konfigurasi'], true);
        $this->assertSame('sapa.overview', $config['dataset_kode']);
    }

    public function testStatistikFormShowsOnlyMeaningfulFields(): void
    {
        $response = $this->get('/manager/objek/new?jenis=statistik');
        $response->assertOK();
        $response->assertSee('Nama Statistik');
        $response->assertSee('Nilai Statistik');
        $response->assertSee('Satuan (opsional)');
        $response->assertSee('Warna');
        $response->assertSee('emerald');
    }

    public function testGrafikPersistsLegendAndManualPairedData(): void
    {
        $payload = [
            'jenis_objek_id' => (string) $this->grafikTypeId,
            'nama' => 'Grafik uji ' . $this->suffix,
            'konten' => ['judul' => 'Komposisi data uji', 'jenis' => 'bar', 'legenda' => 'Jumlah', 'label' => ['A', 'B'], 'nilai' => ['10', '20']],
            'opsi' => ['warna' => 'emerald', 'tinggi' => '300'],
            'aktif' => '1', 'is_mockup' => '1',
        ];

        $this->postWithCsrf('/manager/objek', $payload)->assertRedirectTo('manager/objek');
        $row = $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->get()->getRowArray();
        $this->assertIsArray($row);
        $this->objectIds[] = (int) $row['id'];
        $data = json_decode($row['data'], true);
        $this->assertSame('Jumlah', $data['legenda']);
        $this->assertSame(['A', 'B'], $data['label']);
        $this->assertSame([10, 20], $data['nilai']);
    }

    public function testGrafikRejectsMismatchedPairsAndInvalidPieValues(): void
    {
        $base = [
            'jenis_objek_id' => (string) $this->grafikTypeId,
            'opsi' => ['warna' => 'emerald', 'tinggi' => '300'],
            'aktif' => '1', 'is_mockup' => '1',
        ];
        $mismatch = $base + ['nama' => 'Grafik mismatch ' . $this->suffix,
            'konten' => ['judul' => 'Uji', 'jenis' => 'bar', 'legenda' => '', 'label' => ['A', 'B'], 'nilai' => ['10']]];
        $this->postWithCsrf('/manager/objek', $mismatch)->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $mismatch['nama'])->countAllResults());

        $negativePie = $base + ['nama' => 'Grafik pie negatif ' . $this->suffix,
            'konten' => ['judul' => 'Uji pie', 'jenis' => 'pie', 'legenda' => '', 'label' => ['A', 'B'], 'nilai' => ['10', '-2']]];
        $this->postWithCsrf('/manager/objek', $negativePie)->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $negativePie['nama'])->countAllResults());
    }

    public function testGrafikRejectsNestedArrayLabelsAndValuesWithoutWarningsOrPersistence(): void
    {
        $base = [
            'jenis_objek_id' => (string) $this->grafikTypeId,
            'opsi' => ['warna' => 'emerald', 'tinggi' => '300'],
            'aktif' => '1',
            'is_mockup' => '1',
        ];

        $invalidPayloads = [
            [
                'nama' => 'Grafik nested label ' . $this->suffix,
                'konten' => ['judul' => 'Uji nested label', 'jenis' => 'bar', 'legenda' => '', 'label' => [['A'], 'B'], 'nilai' => ['10', '20']],
            ],
            [
                'nama' => 'Grafik nested value ' . $this->suffix,
                'konten' => ['judul' => 'Uji nested value', 'jenis' => 'line', 'legenda' => '', 'label' => ['A', 'B'], 'nilai' => [['10'], '20']],
            ],
        ];

        foreach ($invalidPayloads as $invalid) {
            $payload = $base + $invalid;
            $this->postWithCsrf('/manager/objek', $payload)->assertRedirect();
            $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->countAllResults());
        }
    }

    public function testGrafikPreviewRouteMatchesPublishedPageOutputForValidatedPairs(): void
    {
        $pageId = $this->createPage();
        $payload = [
            'jenis_objek_id' => (string) $this->grafikTypeId,
            'nama' => 'Grafik preview route ' . $this->suffix,
            'konten' => [
                'judul' => 'Grafik Preview Route ' . $this->suffix,
                'jenis' => 'line',
                'legenda' => 'Data terverifikasi',
                'label' => ['Valid', 'Tengah', 'Berikutnya'],
                'nilai' => ['10', '15', '20'],
            ],
            'opsi' => ['warna' => 'emerald', 'tinggi' => '300'],
            'aktif' => '1',
            'is_mockup' => '0',
        ];

        // Create through the real validation path, then simulate legacy/corrupt
        // persisted data that the public renderer must safely filter.
        $this->postWithCsrf('/manager/objek', $payload)->assertRedirectTo('manager/objek');
        $object = $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->get()->getRowArray();
        $this->assertIsArray($object);
        $this->objectIds[] = (int) $object['id'];

        $storedData = json_decode((string) $object['data'], true, 512, JSON_THROW_ON_ERROR);
        $storedData['label'] = ['Valid', '   ', str_repeat('x', 81), 'Berikutnya'];
        $storedData['nilai'] = [10, 987654, 123456, 20];
        $this->fixtureDb->table('objek')->where('id', (int) $object['id'])->update([
            'data' => json_encode($storedData, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ]);

        (new \App\Services\PageBlockService($this->fixtureDb))->attachObject($pageId, (int) $object['id']);
        $this->fixtureDb->table('halaman')->where('id', $pageId)->update(['status' => 'publish']);

        $preview = $this->get('/manager/halaman/' . $pageId . '/preview');
        $preview->assertOK();
        $public = $this->get('/objek-' . $this->suffix);
        $public->assertOK();

        foreach ([$preview->getBody(), $public->getBody()] as $html) {
            $this->assertStringContainsString('Grafik Preview Route ' . $this->suffix, $html);
            $this->assertStringContainsString('Valid', $html);
            $this->assertStringContainsString('Berikutnya', $html);
            $this->assertStringContainsString('Data terverifikasi', $html);
            $this->assertStringNotContainsString('987654', $html);
            $this->assertStringNotContainsString('123456', $html);
            $this->assertSame(1, substr_count($html, '<polyline'));
        }

        $this->assertStringContainsString('private, no-store', $preview->response()->getHeaderLine('Cache-Control'));
        $this->assertStringContainsString('noindex, nofollow', $preview->response()->getHeaderLine('X-Robots-Tag'));
    }

    public function testStatistikRejectsNonFiniteNumericValues(): void
    {
        foreach (['1e309', '-1e309'] as $index => $value) {
            $payload = $this->input();
            $payload['nama'] = 'Statistik nonfinite ' . $index . ' ' . $this->suffix;
            $payload['konten']['nilai'] = $value;
            $this->postWithCsrf('/manager/objek', $payload)->assertRedirect();
            $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', $payload['nama'])->countAllResults());
        }
    }

    public function testCreateRejectsInvalidTypedValues(): void
    {
        $invalid = $this->input();
        $invalid['konten']['nilai'] = 'bukan angka';
        $this->postWithCsrf('/manager/objek', $invalid)->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', 'Objek ' . $this->suffix)->countAllResults());

    }

    public function testObjectTypeCannotBeChangedAfterCreation(): void
    {
        $objectId = $this->createObject();
        $before = $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRowArray();

        $this->postWithCsrf('/manager/objek/' . $objectId, [
            'jenis_objek_id' => (string) $this->ctaTypeId,
            'nama' => 'Percobaan ganti tipe ' . $this->suffix,
            'konten' => [
                'label' => 'Tombol',
                'url' => '/layanan',
                'teks_aksesibilitas' => 'Buka layanan',
            ],
            'opsi' => ['gaya' => 'primary', 'buka_tab_baru' => '0'],
            'aktif' => '1',
            'is_mockup' => '0',
        ])->assertRedirect();

        $after = $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRowArray();
        $this->assertSame((string) $before['jenis_objek_id'], (string) $after['jenis_objek_id']);
        $this->assertSame($before['data'], $after['data']);
    }

    public function testObjectListDisplaysRegistryAndPageUsageWarningOnEdit(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_blok')->insert(['halaman_id' => $pageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId, 'urutan' => 1, 'aktif' => 1]);

        $list = $this->get('/manager/objek');
        $list->assertOK();
        $typeName = $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->get()->getRow('nama');
        $list->assertSee((string) $typeName);
        $list->assertSee('1 Halaman');
        $edit = $this->get('/manager/objek/' . $objectId . '/edit');
        $edit->assertOK();
        $edit->assertSee('Objek ini digunakan aktif pada 1 halaman');
        $edit->assertSee('masih memiliki referensi tersimpan pada 1 halaman');
    }

    public function testReferencedObjectCannotBeSoftDeleted(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_blok')->insert(['halaman_id' => $pageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId, 'urutan' => 1, 'aktif' => 1]);

        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('manager/objek');

        $this->assertNull($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
    }

    public function testObjectReferencedByPageBlockCannotBeSoftDeleted(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_blok')->insert([
            'halaman_id' => $pageId, 'jenis_blok' => 'objek', 'objek_id' => $objectId,
            'konten' => null, 'konfigurasi_override' => null, 'urutan' => 1, 'aktif' => 1,
            'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('manager/objek');
        $this->assertNull($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
    }

    public function testObjectCannotBeSoftDeletedWhileSoftDeletedPageBlockStillReferencesIt(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'objek',
            'objek_id' => $objectId,
            'konten' => null,
            'konfigurasi_override' => null,
            'urutan' => 1,
            'aktif' => 1,
            'deleted_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('manager/objek');

        $this->assertNull($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
        $edit = $this->get('/manager/objek/' . $objectId . '/edit');
        $edit->assertOK();
        $edit->assertSee('1 blok terhapus');
    }

    public function testObjectWithContentItemsCannotBeSoftDeleted(): void
    {
        $objectId = $this->createObject();
        $this->fixtureDb->table('item_konten')->insert([
            'objek_id' => $objectId, 'judul' => 'Item uji ' . $this->suffix,
            'slug' => 'item-uji-' . $this->suffix, 'status' => 'draft',
        ]);
        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('manager/objek');
        $this->assertNull($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
        $this->fixtureDb->table('item_konten')->where('objek_id', $objectId)->delete();
    }



    public function testPageEditorAttachesReusableObjectThroughPageBlocks(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->get('/manager/halaman/' . $pageId . '/editor')->assertOK();
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'attach_object','objek_id'=>(string)$objectId])
            ->assertRedirectTo('manager/halaman/' . $pageId . '/editor');
        $block = $this->fixtureDb->table('halaman_blok')->where('halaman_id',$pageId)->where('jenis_blok','objek')->where('objek_id',$objectId)->get()->getRowArray();
        $this->assertIsArray($block);
        $this->assertNull($block['konten']);
    }

    public function testCreatingObjectFromEditorReturnsToEditorWithoutCreatingPlacement(): void
    {
        $pageId = $this->createPage();
        $form = $this->get('/manager/objek/new?halaman_id=' . $pageId);
        $form->assertOK();
        $this->assertStringContainsString('name="halaman_id"', (string) $form->response()->getBody());
        $this->postWithCsrf('/manager/objek', $this->input() + ['halaman_id'=>$pageId])->assertRedirectTo('manager/halaman/' . $pageId . '/editor');
        $object = $this->fixtureDb->table('objek')->where('nama','Objek ' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($object);
        $this->objectIds[] = (int)$object['id'];
        $block = $this->fixtureDb->table('halaman_blok')->where('halaman_id',$pageId)->where('objek_id',$object['id'])->where('jenis_blok','objek')->where('deleted_at',null)->get()->getRowArray();
        $this->assertIsArray($block);
        $this->assertSame(1, (int) $block['aktif']);
        $this->assertSame(1, (int) $object['aktif']);
        $this->assertGreaterThan(0, $this->fixtureDb->table('log_audit')->where('entitas','objek')->where('entitas_id',$object['id'])->countAllResults());
        $this->assertGreaterThan(0, $this->fixtureDb->table('log_audit')->where('entitas','halaman_blok')->where('entitas_id',$block['id'])->countAllResults());
    }

    public function testInvalidReturnPageDoesNotRedirectToArbitraryEditor(): void
    {
        $beforeObjects = $this->fixtureDb->table('objek')->countAllResults();
        $beforePlacements = $this->fixtureDb->table('halaman_blok')->where('jenis_blok', 'objek')->countAllResults();
        $this->postWithCsrf('/manager/objek', $this->input() + ['halaman_id'=>999999])->assertRedirectTo('manager/objek');

        // A stale/forged Page Editor target must not silently become a Library-only create.
        $this->assertSame($beforeObjects, $this->fixtureDb->table('objek')->countAllResults());
        $this->assertSame($beforePlacements, $this->fixtureDb->table('halaman_blok')->where('jenis_blok', 'objek')->countAllResults());
    }

    public function testPageEditorRejectsInactiveObjectWithoutCreatingBlock(): void
    {
        $pageId = $this->createPage();
        $objectId = $this->createObject();
        $this->fixtureDb->table('objek')->where('id',$objectId)->update(['aktif'=>0]);
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'attach_object','objek_id'=>(string)$objectId])->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('halaman_blok')->where('halaman_id',$pageId)->where('objek_id',$objectId)->countAllResults());
    }

    public function testPageEditorRejectsObjectWhoseMasterTypeIsInactive(): void
    {
        $pageId = $this->createPage();
        $objectId = $this->createObject();
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 0]);

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'action' => 'attach_object',
            'objek_id' => (string) $objectId,
        ])->assertRedirect();

        $this->assertSame(0, $this->fixtureDb->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('objek_id', $objectId)->countAllResults());
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 1]);
    }

    public function testEditingObjectCannotReactivateItWhenMasterTypeIsInactive(): void
    {
        $objectId = $this->createObject();
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 0]);

        $payload = $this->input();
        $payload['aktif'] = '1';
        $payload['nama'] = 'Objek tipe nonaktif ' . $this->suffix;
        $this->postWithCsrf('/manager/objek/' . $objectId, $payload)->assertRedirectTo('manager/objek');

        $row = $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRowArray();
        $this->assertSame(0, (int) $row['aktif']);
        $this->assertSame($payload['nama'], $row['nama']);
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 1]);
    }

    public function testDeletedObjectBlockCannotBeRestoredWhenMasterTypeIsInactive(): void
    {
        $pageId = $this->createPage();
        $objectId = $this->createObject();
        $now = date('Y-m-d H:i:s');
        $this->fixtureDb->table('halaman_blok')->insert([
            'halaman_id' => $pageId,
            'jenis_blok' => 'objek',
            'objek_id' => $objectId,
            'konten' => null,
            'konfigurasi_override' => null,
            'urutan' => 2,
            'aktif' => 0,
            'deleted_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $blockId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 0]);

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'action' => 'restore',
            'block_id' => (string) $blockId,
        ])->assertRedirectTo('manager/halaman/' . $pageId . '/editor');

        $block = $this->fixtureDb->table('halaman_blok')->where('id', $blockId)->get()->getRowArray();
        $this->assertNotNull($block['deleted_at']);
        $this->assertSame(0, (int) $block['aktif']);
        $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->update(['aktif' => 1]);
    }

    public function testUnreferencedObjectCanBeSoftDeletedAndRestored(): void
    {
        $objectId = $this->createObject();
        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('manager/objek');
        $this->assertNotEmpty($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
        $this->assertSame(0, (int) $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('aktif'));

        $this->postWithCsrf('/manager/objek/' . $objectId . '/restore', ['aktif' => '1'])->assertRedirectTo('manager/objek?terhapus=1');
        $row = $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRowArray();
        $this->assertNull($row['deleted_at']);
        $this->assertSame(1, (int) $row['aktif']);
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $objectId)->where('aksi', 'hapus')->countAllResults());
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $objectId)->where('aksi', 'pulihkan')->countAllResults());
    }

    public function testOperatorSeesManualSyncPanelAndLatestAlbumStatus(): void
    {
        $this->assertNotNull($this->albumTypeId);
        $key = 'album-' . $this->suffix;
        $this->driveSourceKeys[] = $key;
        service('settings')->set('Ppid.drive_album_sources', $key . '|Album Uji|1AbCdEfGhIjKlMnOpQrStUvWx');
        $this->fixtureDb->table('objek')->insert(['jenis_objek_id'=>$this->albumTypeId,'nama'=>'Album '.$this->suffix,'data'=>json_encode(['judul'=>'Album Uji','sumber_kode'=>$key]),'konfigurasi'=>'{}','aktif'=>1,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $id = (int) $this->fixtureDb->insertID();
        $this->objectIds[] = $id;
        $this->fixtureDb->table('drive_album_file')->insert([
            'source_key'=>$key,'folder_id'=>'1AbCdEfGhIjKlMnOpQrStUvWx','drive_file_id'=>'AbCdEfGhIjKlMnOpQrStUvWx','nama_file'=>'Foto.jpg','mime_type'=>'image/jpeg','public_readable'=>1,'available'=>1,'synced_at'=>date('Y-m-d H:i:s'),
        ]);
        $this->fixtureDb->table('drive_album_file')->insert([
            'source_key'=>$key,'folder_id'=>'1ZyXwVuTsRqPoNmLkJiHgFeDcBa','drive_file_id'=>'ZyXwVuTsRqPoNmLkJiHgFeDcBa','nama_file'=>'Foto folder lama.jpg','mime_type'=>'image/jpeg','public_readable'=>1,'available'=>1,'synced_at'=>date('Y-m-d H:i:s'),
        ]);
        $this->fixtureDb->table('drive_album_sync_log')->insert(['source_key'=>$key,'folder_id'=>'1AbCdEfGhIjKlMnOpQrStUvWx','pemicu'=>'manual','status'=>'sukses','jumlah_file'=>1,'pesan'=>'OK','durasi_ms'=>5,'created_at'=>'2026-12-19 10:00:00']);
        $response = $this->get('/manager/objek/' . $id . '/edit');
        service('settings')->forget('Ppid.drive_album_sources');
        $response->assertOK();
        $response->assertSee('Sinkronkan Sekarang');
        $response->assertSee('Foto tersedia: <strong>1</strong>');
        $response->assertSee('2026-12-19 10:00:00');
        $response->assertSee('tanpa persetujuan foto satu per satu');
    }

    public function testAlbumSyncEndpointRejectsNonAlbumObjects(): void
    {
        $id = $this->createObject();
        $this->postWithCsrf('/manager/objek/' . $id . '/sync-album')->assertStatus(404);
    }

    public function testAlbumSyncRejectsSourceKeyOutsideTrustedRegistry(): void
    {
        $this->assertNotNull($this->albumTypeId);
        $this->driveSourceKeys[] = 'not-allowlisted';
        $this->fixtureDb->table('objek')->insert(['jenis_objek_id'=>$this->albumTypeId,'nama'=>'Album invalid '.$this->suffix,'data'=>json_encode(['judul'=>'Album','sumber_kode'=>'not-allowlisted']),'konfigurasi'=>'{}','aktif'=>1,'created_at'=>date('Y-m-d H:i:s'),'updated_at'=>date('Y-m-d H:i:s')]);
        $id = (int) $this->fixtureDb->insertID();
        $this->objectIds[] = $id;
        $this->postWithCsrf('/manager/objek/' . $id . '/sync-album')->assertRedirectTo('manager/objek/' . $id . '/edit');
        $this->assertSame(0, $this->fixtureDb->table('drive_album_sync_log')->where('source_key','not-allowlisted')->countAllResults());
    }

    private function createObject(): int
    {
        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => $this->objectTypeId,
            'nama' => 'Objek Uji ' . $this->suffix,
            'data' => '{}',
            'konfigurasi' => '{}',
            'aktif' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $id = (int) $this->fixtureDb->insertID();
        $this->objectIds[] = $id;
        return $id;
    }

    private function createPage(): int
    {
        $this->fixtureDb->table('halaman')->insert([
            'judul' => 'Halaman Objek ' . $this->suffix,
            'slug' => 'objek-' . $this->suffix,
            'rezim' => 'dinamis',
            'template' => 'default',
            'status' => 'draft',
        ]);
        $id = (int) $this->fixtureDb->insertID();
        $this->pageIds[] = $id;
        return $id;
    }

    private function input(): array
    {
        return [
            'jenis_objek_id' => $this->objectTypeId,
            'nama' => 'Objek ' . $this->suffix,
            'konten' => ['label' => 'Tentang PPID', 'nilai' => '12', 'satuan' => 'Orang', 'keterangan' => 'Contoh'],
            'opsi' => ['warna' => 'emerald'],
            'aktif' => '1',
            'is_mockup' => '0',
        ];
    }

    private function postWithCsrf(string $path, array $params = []): \CodeIgniter\Test\TestResponse
    {
        $params[csrf_token()] = csrf_hash();
        $response = $this->post($path, $params);
        $this->withSession($_SESSION);
        return $response;
    }
}
