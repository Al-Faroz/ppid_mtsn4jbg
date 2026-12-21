<?php
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/** @internal */
final class ItemKontenManagementTest extends CIUnitTestCase
{
    use AuthenticationTesting, FeatureTestTrait;
    private $fixtureDb; private string $suffix; private int $userId; private int $typeId; private int $objectId; private ?int $calendarObjectId=null; private array $items=[]; private array $files=[];
    protected function setUp(): void
    {
        parent::setUp(); $this->fixtureDb=Database::connect('tests'); $this->suffix=strtolower(bin2hex(random_bytes(5))); $now=date('Y-m-d H:i:s');
        $type=$this->fixtureDb->table('jenis_objek')->where('kode','datatable')->get()->getRowArray();
        if (!$type) { $this->fixtureDb->table('jenis_objek')->insert(['kode'=>'datatable','nama'=>'Datatable','template_render'=>'datatable','skema_field'=>'{}','konfigurasi_default'=>'{}','kontainer'=>1,'aktif'=>1]); $type=['id'=>$this->fixtureDb->insertID()]; }
        $this->typeId=(int)$type['id'];
        $this->fixtureDb->table('objek')->insert(['jenis_objek_id'=>$this->typeId,'nama'=>'Datatable '.$this->suffix,'data'=>'{}','konfigurasi'=>json_encode(['profil_dokumen'=>'tanpa_dokumen','jumlah_baris'=>10]),'aktif'=>1]);
        $this->objectId=(int)$this->fixtureDb->insertID();
        $this->fixtureDb->table('users')->insert(['username'=>'item-'.$this->suffix,'active'=>1,'created_at'=>$now,'updated_at'=>$now]); $this->userId=(int)$this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert(['user_id'=>$this->userId,'group'=>'operator','created_at'=>$now]);
        $user=new User(['id'=>$this->userId,'username'=>'item-'.$this->suffix,'active'=>1]); $user->setGroupsCache(['operator']); $user->setIdentities([]);
        $this->actingAs($user); $this->withSession($_SESSION);
    }
    protected function tearDown(): void
    {
        if (auth()->loggedIn()) auth()->logout(); $_SESSION=[]; $this->withSession([]);
        if ($this->items) { $this->fixtureDb->table('log_audit')->where('entitas','item_konten')->whereIn('entitas_id',$this->items)->delete(); $this->fixtureDb->table('item_konten')->whereIn('id',$this->items)->delete(); }
        if ($this->files) $this->fixtureDb->table('file')->whereIn('id',$this->files)->delete();
        if ($this->calendarObjectId !== null) $this->fixtureDb->table('objek')->where('id',$this->calendarObjectId)->delete();
        $this->fixtureDb->table('objek')->where('id',$this->objectId)->delete();
        $this->fixtureDb->table('auth_groups_users')->where('user_id',$this->userId)->delete(); $this->fixtureDb->table('users')->where('id',$this->userId)->delete();
        parent::tearDown();
    }
    public function testItemManagementRejectsInactiveMasterObjectType(): void
    {
        $this->fixtureDb->table('jenis_objek')->where('id', $this->typeId)->update(['aktif' => 0]);

        $this->get('/manager/item-konten/' . $this->objectId)->assertNotFound();
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $this->payload())->assertNotFound();

        $this->assertSame(0, $this->fixtureDb->table('item_konten')
            ->where('objek_id', $this->objectId)->countAllResults());
        $this->fixtureDb->table('jenis_objek')->where('id', $this->typeId)->update(['aktif' => 1]);
    }

    public function testObjectLibraryProvidesScopedManagementLinkForActiveDatatable(): void
    {
        $response = $this->get('/manager/objek');
        $response->assertOK();
        $body = (string) $response->response()->getBody();

        $this->assertStringContainsString('href="' . site_url('manager/item-konten/' . $this->objectId) . '"', $body);
        $this->assertStringContainsString('Kelola Data', $body);
        $this->assertStringContainsString('Sumber: Data lokal', $body);
        $this->assertStringContainsString('Tampilan tabel', $body);
    }

    public function testWordPressDatatableIsReadOnlyInManagerAndRejectsMutations(): void
    {
        $this->fixtureDb->table('objek')->where('id', $this->objectId)->update([
            'konfigurasi' => json_encode([
                'dataset_sumber' => 'wordpress.berita',
                'tampilan' => 'kartu',
                'kolom' => [['field' => 'judul', 'label' => 'Judul']],
            ]),
        ]);

        $index = $this->get('/manager/item-konten/' . $this->objectId);
        $index->assertOK();
        $body = (string) $index->response()->getBody();
        $this->assertStringContainsString('Dataset baca-saja.', $body);
        $this->assertStringContainsString('snapshot WordPress Matsafour', $body);
        $this->assertStringNotContainsString('/manager/item-konten/' . $this->objectId . '/new', $body);

        $this->get('/manager/item-konten/' . $this->objectId . '/new')
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $this->payload())
            ->assertNotFound();
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId . '/999999', $this->payload())
            ->assertNotFound();
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId . '/999999/delete')
            ->assertNotFound();
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId . '/999999/restore')
            ->assertNotFound();

        $this->assertSame(0, $this->fixtureDb->table('item_konten')
            ->where('objek_id', $this->objectId)->countAllResults());
    }

    public function testDatatableItemFormAndPersistenceFollowConfiguredColumns(): void
    {
        $columns = [
            ['field' => 'judul', 'label' => 'Nama Dokumen'],
            ['field' => 'tautan', 'label' => 'Tautan Dokumen'],
        ];
        $this->fixtureDb->table('objek')->where('id', $this->objectId)->update([
            'konfigurasi' => json_encode(['kolom' => $columns, 'profil_dokumen' => 'tanpa_dokumen', 'jumlah_baris' => 10]),
        ]);

        $form = $this->get('/manager/item-konten/' . $this->objectId . '/new');
        $form->assertOK();
        $body = (string) $form->response()->getBody();
        $this->assertStringContainsString('Nama Dokumen', $body);
        $this->assertStringContainsString('Tautan Dokumen', $body);
        $this->assertStringNotContainsString('name="ringkasan"', $body);
        $this->assertStringNotContainsString('name="isi"', $body);
        $this->assertStringNotContainsString('name="tanggal"', $body);

        $url = 'https://drive.google.com/file/d/document-' . $this->suffix . '/view';
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, [
            'judul' => 'SK ' . $this->suffix,
            'tautan' => $url,
            'status' => 'draft',
            'urutan' => '1',
        ])->assertRedirectTo('manager/item-konten/' . $this->objectId);

        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)->where('tautan', $url)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];
        $this->assertSame('SK ' . $this->suffix, $row['judul']);
        $this->assertSame($url, $row['tautan']);
        $this->assertNull($row['ringkasan']);
        $this->assertNull($row['isi']);
        $this->assertNull($row['tanggal']);
    }

    public function testDatatableManagerListUsesConfiguredColumnLabelsAndValues(): void
    {
        $this->fixtureDb->table('objek')->where('id', $this->objectId)->update([
            'konfigurasi' => json_encode([
                'kolom' => [
                    ['field' => 'judul', 'label' => 'Nama Dokumen'],
                    ['field' => 'ringkasan', 'label' => 'Keterangan Dokumen'],
                    ['field' => 'tautan', 'label' => 'Link Dokumen'],
                ],
                'profil_dokumen' => 'dengan_dokumen',
            ]),
        ]);

        $url = 'https://drive.google.com/file/d/list-' . $this->suffix . '/view';
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, array_merge($this->payload(), [
            'judul' => 'SK Daftar ' . $this->suffix,
            'ringkasan' => 'Keterangan baris ' . $this->suffix,
            'tautan' => $url,
        ]))->assertRedirectTo('manager/item-konten/' . $this->objectId);

        $response = $this->get('/manager/item-konten/' . $this->objectId);
        $response->assertOK();
        $body = (string) $response->response()->getBody();
        $this->assertStringContainsString('Nama Dokumen', $body);
        $this->assertStringContainsString('Keterangan Dokumen', $body);
        $this->assertStringContainsString('Link Dokumen', $body);
        $this->assertStringContainsString('SK Daftar ' . $this->suffix, $body);
        $this->assertStringContainsString('Keterangan baris ' . $this->suffix, $body);
        $this->assertStringContainsString('Buka dokumen Drive', $body);
        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)->where('tautan', $url)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];
    }

    public function testOperatorCanCreateUpdateAndScopeItemsToOneObject(): void
    {
        $input=$this->payload(); $this->postWithCsrf('/manager/item-konten/'.$this->objectId,$input)->assertRedirectTo('manager/item-konten/'.$this->objectId);
        $row=$this->fixtureDb->table('item_konten')->where('objek_id',$this->objectId)->where('slug','baris-'.$this->suffix)->get()->getRowArray();
        $this->assertIsArray($row); $this->items[]=(int)$row['id']; $this->assertSame('draft',$row['status']);
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId.'/'.$row['id'],array_merge($input,['judul'=>'Judul Baru','slug'=>'judul-baru-'.$this->suffix]))->assertRedirectTo('manager/item-konten/'.$this->objectId);
        $this->assertSame('Judul Baru',$this->fixtureDb->table('item_konten')->where('id',$row['id'])->get()->getRow('judul'));
        $this->get('/manager/item-konten/999999/'.$row['id'].'/edit')->assertNotFound();
    }
    public function testDatatableNormalizesHumanReadableSlug(): void
    {
        $payload = array_merge($this->payload(), ['slug' => 'Susunan Personil Madrasah']);
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $payload)
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);

        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];
        $this->assertSame('susunan-personil-madrasah', $row['slug']);
    }

    public function testNewItemsReceiveNextOrderAndOrderCanBeEdited(): void
    {
        $first = $this->payload();
        $first['urutan'] = '88';
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $first)
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);
        $row1 = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)->get()->getRowArray();
        $this->assertIsArray($row1);
        $this->items[] = (int) $row1['id'];
        $this->assertSame(1, (int) $row1['urutan']);

        $second = array_merge($this->payload(), ['judul' => 'Baris kedua ' . $this->suffix, 'slug' => 'baris-kedua-' . $this->suffix]);
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $second)
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);
        $row2 = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)
            ->where('slug', 'baris-kedua-' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($row2);
        $this->items[] = (int) $row2['id'];
        $this->assertSame(2, (int) $row2['urutan']);

        $this->postWithCsrf('/manager/item-konten/' . $this->objectId . '/' . $row2['id'],
            array_merge($second, ['urutan' => '7']))
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);
        $this->assertSame(7, (int) $this->fixtureDb->table('item_konten')->where('id', $row2['id'])->get()->getRow('urutan'));
    }

    public function testObjectLibraryProvidesAgendaManagementLinkForActiveCalendar(): void
    {
        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'kalender')->get()->getRowArray();
        if (! $type) {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'kalender', 'nama' => 'Kalender', 'template_render' => 'kalender',
                'skema_field' => '{}', 'konfigurasi_default' => '{}', 'kontainer' => 1, 'aktif' => 1,
            ]);
            $type = ['id' => $this->fixtureDb->insertID()];
        }

        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => (int) $type['id'],
            'nama' => 'Kalender ' . $this->suffix,
            'data' => '{}',
            'konfigurasi' => '{}',
            'aktif' => 1,
        ]);
        $this->calendarObjectId = (int) $this->fixtureDb->insertID();

        $response = $this->get('/manager/objek');
        $response->assertOK();
        $body = (string) $response->response()->getBody();

        $this->assertStringContainsString(
            'href="' . site_url('manager/item-konten/' . $this->calendarObjectId) . '"',
            $body
        );
        $this->assertStringContainsString('Kelola Agenda', $body);
    }

    public function testCalendarEditorExposesAgendaInformationLinkField(): void
    {
        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'kalender')->get()->getRowArray();
        if (! $type) {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'kalender', 'nama' => 'Kalender', 'template_render' => 'kalender',
                'skema_field' => '{}', 'konfigurasi_default' => '{}', 'kontainer' => 1, 'aktif' => 1,
            ]);
            $type = ['id' => $this->fixtureDb->insertID()];
        }
        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => (int) $type['id'], 'nama' => 'Kalender ' . $this->suffix,
            'data' => '{}', 'konfigurasi' => '{}', 'aktif' => 1,
        ]);
        $this->calendarObjectId = (int) $this->fixtureDb->insertID();

        $response = $this->get('/manager/item-konten/' . $this->calendarObjectId . '/new');
        $response->assertOK();
        $body = (string) $response->response()->getBody();
        $this->assertStringContainsString('name="tautan"', $body);
        $this->assertStringContainsString('Tautan Informasi Kegiatan', $body);
        $this->assertStringContainsString('lolos validasi keamanan', $body);
    }

    public function testCalendarRequiresStartDateAndAcceptsValidAgenda(): void
    {
        $type=$this->fixtureDb->table('jenis_objek')->where('kode','kalender')->get()->getRowArray();
        if (!$type) {
            $this->fixtureDb->table('jenis_objek')->insert(['kode'=>'kalender','nama'=>'Kalender','template_render'=>'kalender','skema_field'=>'{}','konfigurasi_default'=>'{}','kontainer'=>1,'aktif'=>1]);
            $type=['id'=>$this->fixtureDb->insertID()];
        }
        $this->fixtureDb->table('objek')->insert(['jenis_objek_id'=>(int)$type['id'],'nama'=>'Kalender '.$this->suffix,'data'=>'{}','konfigurasi'=>'{}','aktif'=>1]);
        $this->calendarObjectId=(int)$this->fixtureDb->insertID();
        $base=['judul'=>'Agenda '.$this->suffix,'slug'=>'agenda-'.$this->suffix,'ringkasan'=>'','isi'=>'','tanggal'=>'','waktu_mulai'=>'','tanggal_selesai'=>'','waktu_selesai'=>'','lokasi'=>'','urutan'=>'1','status'=>'draft'];
        $this->postWithCsrf('/manager/item-konten/'.$this->calendarObjectId,$base)->assertRedirect();
        $this->assertSame(0,$this->fixtureDb->table('item_konten')->where('objek_id',$this->calendarObjectId)->countAllResults());
        $this->postWithCsrf('/manager/item-konten/'.$this->calendarObjectId,array_merge($base,['tanggal'=>'2026-12-20','waktu_mulai'=>'16:00','waktu_selesai'=>'15:00']))->assertRedirect();
        $this->assertSame(0,$this->fixtureDb->table('item_konten')->where('objek_id',$this->calendarObjectId)->countAllResults());
        $this->postWithCsrf('/manager/item-konten/'.$this->calendarObjectId,array_merge($base,['tanggal'=>'2026-12-20','waktu_mulai'=>'15:00','waktu_selesai'=>'16:00']))->assertRedirectTo('manager/item-konten/'.$this->calendarObjectId);
        $row=$this->fixtureDb->table('item_konten')->where('objek_id',$this->calendarObjectId)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[]=(int)$row['id'];
        $this->assertSame('2026-12-20',$row['tanggal']);
        $this->assertSame('15:00:00',$row['waktu_mulai']);
        $this->assertSame('16:00:00',$row['waktu_selesai']);
    }
    public function testCalendarAgendaCanBeEditedSoftDeletedAndRestoredWithinItsObject(): void
    {
        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'kalender')->get()->getRowArray();
        if (! $type) {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'kalender', 'nama' => 'Kalender', 'template_render' => 'kalender',
                'skema_field' => '{}', 'konfigurasi_default' => '{}', 'kontainer' => 1, 'aktif' => 1,
            ]);
            $type = ['id' => $this->fixtureDb->insertID()];
        }
        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => (int) $type['id'], 'nama' => 'Kalender CRUD ' . $this->suffix,
            'data' => '{}', 'konfigurasi' => '{}', 'aktif' => 1,
        ]);
        $calendarId = (int) $this->fixtureDb->insertID();
        $payload = [
            'judul' => 'Agenda CRUD ' . $this->suffix,
            'slug' => 'agenda-crud-' . $this->suffix,
            'ringkasan' => 'Ringkasan awal',
            'isi' => 'Deskripsi awal',
            'tautan' => 'https://example.com/agenda',
            'tanggal' => '2026-12-21',
            'tanggal_selesai' => '2026-12-22',
            'waktu_mulai' => '09:00',
            'waktu_selesai' => '08:00',
            'lokasi' => 'Aula Madrasah',
            'urutan' => '1',
            'status' => 'draft',
        ];

        $this->postWithCsrf('/manager/item-konten/' . $calendarId, $payload)
            ->assertRedirectTo('manager/item-konten/' . $calendarId);
        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $calendarId)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];

        $updated = array_merge($payload, [
            'judul' => 'Agenda CRUD Diubah ' . $this->suffix,
            'slug' => 'agenda-crud-diubah-' . $this->suffix,
            'ringkasan' => 'Ringkasan diubah',
            'status' => 'publish',
        ]);
        $this->postWithCsrf('/manager/item-konten/' . $calendarId . '/' . $row['id'], $updated)
            ->assertRedirectTo('manager/item-konten/' . $calendarId);
        $saved = $this->fixtureDb->table('item_konten')->where('id', $row['id'])->get()->getRowArray();
        $this->assertSame($updated['judul'], $saved['judul']);
        $this->assertSame('Ringkasan diubah', $saved['ringkasan']);
        $this->assertSame('publish', $saved['status']);

        $this->postWithCsrf('/manager/item-konten/' . $calendarId . '/' . $row['id'] . '/delete')
            ->assertRedirectTo('manager/item-konten/' . $calendarId);
        $this->assertNotEmpty($this->fixtureDb->table('item_konten')->where('id', $row['id'])->get()->getRow('deleted_at'));

        $this->postWithCsrf('/manager/item-konten/' . $calendarId . '/' . $row['id'] . '/restore')
            ->assertRedirectTo('manager/item-konten/' . $calendarId . '?terhapus=1');
        $restored = $this->fixtureDb->table('item_konten')->where('id', $row['id'])->get()->getRowArray();
        $this->assertNull($restored['deleted_at']);
        $this->assertSame($updated['judul'], $restored['judul']);
    }

    public function testCalendarAgendaCannotBeMutatedThroughAnotherObjectId(): void
    {
        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'kalender')->get()->getRowArray();
        if (! $type) {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => 'kalender', 'nama' => 'Kalender', 'template_render' => 'kalender',
                'skema_field' => '{}', 'konfigurasi_default' => '{}', 'kontainer' => 1, 'aktif' => 1,
            ]);
            $type = ['id' => $this->fixtureDb->insertID()];
        }

        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => (int) $type['id'], 'nama' => 'Kalender Isolasi A ' . $this->suffix,
            'data' => '{}', 'konfigurasi' => '{}', 'aktif' => 1,
        ]);
        $calendarA = (int) $this->fixtureDb->insertID();
        $this->calendarObjectId = $calendarA;
        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => (int) $type['id'], 'nama' => 'Kalender Isolasi B ' . $this->suffix,
            'data' => '{}', 'konfigurasi' => '{}', 'aktif' => 1,
        ]);
        $calendarB = (int) $this->fixtureDb->insertID();

        $this->postWithCsrf('/manager/item-konten/' . $calendarA, [
            'judul' => 'Agenda privat ' . $this->suffix,
            'slug' => 'agenda-privat-' . $this->suffix,
            'tanggal' => '2026-12-21',
            'status' => 'draft',
        ])->assertRedirectTo('manager/item-konten/' . $calendarA);

        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $calendarA)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];
        $originalTitle = $row['judul'];

        $this->postWithCsrf('/manager/item-konten/' . $calendarB . '/' . $row['id'], [
            'judul' => 'Tidak boleh berubah',
            'slug' => 'tidak-boleh-berubah-' . $this->suffix,
            'tanggal' => '2026-12-21',
            'status' => 'publish',
        ])->assertNotFound();

        $this->postWithCsrf('/manager/item-konten/' . $calendarB . '/' . $row['id'] . '/delete')
            ->assertNotFound();
        $this->postWithCsrf('/manager/item-konten/' . $calendarB . '/' . $row['id'] . '/restore')
            ->assertNotFound();

        $unchanged = $this->fixtureDb->table('item_konten')->where('id', $row['id'])->get()->getRowArray();
        $this->assertSame($originalTitle, $unchanged['judul']);
        $this->assertNull($unchanged['deleted_at']);
        $this->assertSame($calendarA, (int) $unchanged['objek_id']);
    }

    public function testDocumentProfileRequiresGoogleDriveLinkOnlyForPublishedRows(): void
    {
        $this->fixtureDb->table('objek')->where('id',$this->objectId)->update(['konfigurasi'=>json_encode(['kolom'=>[['field'=>'judul','label'=>'Nama Dokumen'],['field'=>'tautan','label'=>'Link Google Drive']],'profil_dokumen'=>'dengan_dokumen'])]);
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId,$this->payload())->assertRedirectTo('manager/item-konten/'.$this->objectId);
        $row=$this->fixtureDb->table('item_konten')->where('objek_id',$this->objectId)->get()->getRowArray(); $this->items[]=(int)$row['id'];
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId,array_merge($this->payload(),['status'=>'publish','slug'=>'publish-'.$this->suffix]))->assertRedirect();
        $this->assertSame(1,$this->fixtureDb->table('item_konten')->where('objek_id',$this->objectId)->countAllResults());
    }
    public function testDocumentProfileUsesGoogleDriveLinkWithoutMediaLibraryAttachment(): void
    {
        $this->fixtureDb->table('objek')->where('id', $this->objectId)->update([
            'konfigurasi' => json_encode([
                'kolom' => [
                    ['field' => 'judul', 'label' => 'Nama Dokumen'],
                    ['field' => 'tautan', 'label' => 'Link Google Drive'],
                ],
                'profil_dokumen' => 'dengan_dokumen',
            ]),
        ]);

        $form = $this->get('/manager/item-konten/' . $this->objectId . '/new');
        $form->assertOK();
        $body = (string) $form->response()->getBody();
        $this->assertStringContainsString('Link Google Drive', $body);
        $this->assertStringContainsString('Dokumen tetap berada di Google Drive', $body);
        $this->assertStringNotContainsString('name="file_id"', $body);

        $url = 'https://drive.google.com/file/d/document-' . $this->suffix . '/view';
        $payload = array_merge($this->payload(), [
            'judul' => 'Dokumen Drive ' . $this->suffix,
            'slug' => 'dokumen-drive-' . $this->suffix,
            'tautan' => $url,
            'status' => 'publish',
        ]);
        $this->postWithCsrf('/manager/item-konten/' . $this->objectId, $payload)
            ->assertRedirectTo('manager/item-konten/' . $this->objectId);

        $row = $this->fixtureDb->table('item_konten')->where('objek_id', $this->objectId)
            ->where('slug', 'dokumen-drive-' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($row);
        $this->items[] = (int) $row['id'];
        $this->assertSame($url, $row['tautan']);
        $this->assertNull($row['file_id']);
    }

    public function testNonDocumentProfileRejectsInvalidDateRanges(): void
    {
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId,array_merge($this->payload(),['tanggal'=>'2026-12-20','tanggal_selesai'=>'2026-12-19']))->assertRedirect();
        $this->assertSame(0,$this->fixtureDb->table('item_konten')->where('objek_id',$this->objectId)->countAllResults());
    }
    public function testSoftDeleteAndRestoreAreScoped(): void
    {
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId,$this->payload())->assertRedirectTo('manager/item-konten/'.$this->objectId);
        $row=$this->fixtureDb->table('item_konten')->where('objek_id',$this->objectId)->get()->getRowArray(); $this->items[]=(int)$row['id'];
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId.'/'.$row['id'].'/delete')->assertRedirectTo('manager/item-konten/'.$this->objectId);
        $this->assertNotEmpty($this->fixtureDb->table('item_konten')->where('id',$row['id'])->get()->getRow('deleted_at'));
        $this->postWithCsrf('/manager/item-konten/'.$this->objectId.'/'.$row['id'].'/restore')->assertRedirectTo('manager/item-konten/'.$this->objectId.'?terhapus=1');
        $this->assertNull($this->fixtureDb->table('item_konten')->where('id',$row['id'])->get()->getRow('deleted_at'));
    }
    private function payload(): array
    {
        return ['judul'=>'Baris '.$this->suffix,'slug'=>'baris-'.$this->suffix,'ringkasan'=>'Ringkasan','isi'=>'Deskripsi','tanggal'=>'','tanggal_selesai'=>'','lokasi'=>'','urutan'=>'1','status'=>'draft'];
    }
    private function postWithCsrf(string $path,array $params=[]): \CodeIgniter\Test\TestResponse
    {
        $params[csrf_token()]=csrf_hash(); $response=$this->post($path,$params); $this->withSession($_SESSION); return $response;
    }
}
