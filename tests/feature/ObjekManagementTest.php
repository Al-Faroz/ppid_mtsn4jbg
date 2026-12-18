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
    private ?int $contentTypeId = null;
    private array $objectIds = [];
    private array $pageIds = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->fixtureDb = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));
        $now = date('Y-m-d H:i:s');

        $type = $this->fixtureDb->table('jenis_objek')->where('kode', 'statistik')->get()->getRowArray();
        if ($type) $this->objectTypeId = (int) $type['id'];
        else {
            $this->fixtureDb->table('jenis_objek')->insert(['kode'=>'statistik','nama'=>'Statistik/Angka','template_render'=>'statistik','skema_field'=>'{}','konfigurasi_default'=>'{}','kontainer'=>0,'aktif'=>1,'created_at'=>$now,'updated_at'=>$now]);
            $this->objectTypeId = (int) $this->fixtureDb->insertID();
            $this->createdObjectType = true;
        }
        $this->fixtureDb->table('jenis_konten')->insert([
            'kode' => 'konten_' . $this->suffix,
            'nama' => 'Jenis Konten Uji ' . $this->suffix,
            'template_render' => 'default',
            'objek_diizinkan' => json_encode(['objek_' . $this->suffix], JSON_THROW_ON_ERROR),
            'butuh_file' => 0,
            'butuh_kategori' => 0,
            'butuh_tahun' => 0,
            'sumber_data' => 'internal',
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->contentTypeId = (int) $this->fixtureDb->insertID();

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
            if ($this->pageIds !== []) {
                $this->fixtureDb->table('halaman_objek')->whereIn('halaman_id', $this->pageIds)->delete();
                $this->fixtureDb->table('halaman')->whereIn('id', $this->pageIds)->delete();
            }
            if ($this->objectIds !== []) {
                $this->fixtureDb->table('log_audit')->where('entitas', 'objek')->whereIn('entitas_id', $this->objectIds)->delete();
                $this->fixtureDb->table('objek')->whereIn('id', $this->objectIds)->delete();
            }
            if ($this->contentTypeId !== null) $this->fixtureDb->table('jenis_konten')->where('id', $this->contentTypeId)->delete();
            if ($this->createdObjectType && $this->objectTypeId !== null) $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->delete();
            if ($this->operatorId !== null) {
                foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) $this->fixtureDb->table($table)->where('user_id', $this->operatorId)->delete();
                $this->fixtureDb->table('users')->where('id', $this->operatorId)->delete();
            }
        }
        parent::tearDown();
    }

    public function testOperatorCanCreateObjectWithTypedFieldsPaletteAndAuditLog(): void
    {
        $this->postWithCsrf('/manager/objek', $this->input())->assertRedirectTo('/manager/objek');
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

    public function testCreateRejectsInvalidTypedValues(): void
    {
        $invalid = $this->input();
        $invalid['konten']['nilai'] = 'bukan angka';
        $this->postWithCsrf('/manager/objek', $invalid)->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('objek')->where('nama', 'Objek ' . $this->suffix)->countAllResults());

    }

    public function testObjectListDisplaysRegistryAndPageUsageWarningOnEdit(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_objek')->insert(['halaman_id' => $pageId, 'objek_id' => $objectId, 'urutan' => 1, 'aktif' => 1]);

        $list = $this->get('/manager/objek');
        $list->assertOK();
        $typeName = $this->fixtureDb->table('jenis_objek')->where('id', $this->objectTypeId)->get()->getRow('nama');
        $list->assertSee((string) $typeName);
        $list->assertSee('1 Halaman');
        $edit = $this->get('/manager/objek/' . $objectId . '/edit');
        $edit->assertOK();
        $edit->assertSee('Objek ini dipakai di 1 Halaman.');
    }

    public function testReferencedObjectCannotBeSoftDeleted(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_objek')->insert(['halaman_id' => $pageId, 'objek_id' => $objectId, 'urutan' => 1, 'aktif' => 1]);

        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('/manager/objek');

        $this->assertNull($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
    }

    public function testObjectCanBeReferencedInCompatiblePageWithOrderAndOverride(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $input = [
            'jenis_objek_id' => $this->objectTypeId,
            'nama' => 'Objek Uji ' . $this->suffix,
            'konten' => ['label' => 'Judul', 'nilai' => '10', 'satuan' => 'Unit', 'keterangan' => 'Isi'],
            'opsi' => ['warna' => 'teal'],
            'aktif' => '1',
            'is_mockup' => '0',
            'referencias' => [$pageId => [
                'pilih' => '1',
                'aktif' => '1',
                'urutan' => '7',
                'label' => 'Judul Bagian',
            ]],
        ];

        $this->postWithCsrf('/manager/objek/' . $objectId, $input)->assertRedirectTo('/manager/objek');
        $reference = $this->fixtureDb->table('halaman_objek')->where('halaman_id', $pageId)->where('objek_id', $objectId)->get()->getRowArray();
        $this->assertIsArray($reference);
        $this->assertSame(7, (int) $reference['urutan']);
        $this->assertSame(['label' => 'Judul Bagian'], json_decode($reference['konfigurasi_override'], true));

        $input['referencias'] = [];
        $this->postWithCsrf('/manager/objek/' . $objectId, $input)->assertRedirectTo('/manager/objek');
        $this->assertSame(0, $this->fixtureDb->table('halaman_objek')->where('objek_id', $objectId)->countAllResults());
    }

    public function testEditingObjectKeepsReferenceToDeletedPageVisibleAndSelectable(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->fixtureDb->table('halaman_objek')->insert([
            'halaman_id' => $pageId,
            'objek_id' => $objectId,
            'urutan' => 2,
            'aktif' => 1,
            'konfigurasi_override' => json_encode(['label' => 'Bagian lama', 'warna' => 'teal'], JSON_THROW_ON_ERROR),
        ]);
        $this->fixtureDb->table('halaman')->where('id', $pageId)->update(['deleted_at' => date('Y-m-d H:i:s')]);

        $edit = $this->get('/manager/objek/' . $objectId . '/edit');
        $edit->assertOK();
        $edit->assertSee('Terhapus');
        $edit->assertSee('Bagian lama');

        $this->postWithCsrf('/manager/objek/' . $objectId, $this->input() + [
            'referencias' => [$pageId => ['pilih' => '1', 'aktif' => '1', 'urutan' => '2', 'label' => 'Bagian lama']],
        ])->assertRedirectTo('/manager/objek');

        $reference = $this->fixtureDb->table('halaman_objek')->where('halaman_id', $pageId)->where('objek_id', $objectId)->get()->getRowArray();
        $this->assertIsArray($reference);
        $this->assertSame(['label' => 'Bagian lama', 'warna' => 'teal'], json_decode($reference['konfigurasi_override'], true));
    }

    public function testPageEditorAllowsObjectWithoutLegacyTypeCompatibilityAndSavesOrder(): void
    {
        $objectId = $this->createObject();
        $pageId = $this->createPage();
        $this->get('/manager/halaman/' . $pageId . '/editor')->assertOK();
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'objek' => [$objectId => ['pilih' => '1', 'aktif' => '1', 'urutan' => '3']],
        ])->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $reference = $this->fixtureDb->table('halaman_objek')->where('halaman_id', $pageId)->where('objek_id', $objectId)->get()->getRowArray();
        $this->assertIsArray($reference);
        $this->assertSame(3, (int) $reference['urutan']);
    }

    public function testCreatingObjectFromPageEditorReturnsToPageAndCreatesReference(): void
    {
        $pageId = $this->createPage();
        $response = $this->postWithCsrf('/manager/objek', $this->input() + [
            'halaman_id' => $pageId,
            'referencias' => [$pageId => ['pilih'=>'1','aktif'=>'1','urutan'=>'1']],
        ]);
        $response->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $object = $this->fixtureDb->table('objek')->where('nama', 'Objek ' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($object);
        $this->objectIds[] = (int) $object['id'];
        $this->assertSame(1, $this->fixtureDb->table('halaman_objek')->where('halaman_id',$pageId)->where('objek_id',$object['id'])->countAllResults());
    }

    public function testPageEditorRejectsNewReferenceToInactiveObject(): void
    {
        $pageId = $this->createPage();
        $objectId = $this->createObject();
        $this->fixtureDb->table('objek')->where('id',$objectId)->update(['aktif'=>0]);
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'objek' => [$objectId => ['pilih'=>'1','aktif'=>'1','urutan'=>'1']],
        ])->assertRedirect();
        $this->assertSame(0, $this->fixtureDb->table('halaman_objek')->where('halaman_id',$pageId)->where('objek_id',$objectId)->countAllResults());
    }

    public function testUnreferencedObjectCanBeSoftDeletedAndRestored(): void
    {
        $objectId = $this->createObject();
        $this->postWithCsrf('/manager/objek/' . $objectId . '/delete')->assertRedirectTo('/manager/objek');
        $this->assertNotEmpty($this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('deleted_at'));
        $this->assertSame(0, (int) $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRow('aktif'));

        $this->postWithCsrf('/manager/objek/' . $objectId . '/restore', ['aktif' => '1'])->assertRedirectTo('/manager/objek?terhapus=1');
        $row = $this->fixtureDb->table('objek')->where('id', $objectId)->get()->getRowArray();
        $this->assertNull($row['deleted_at']);
        $this->assertSame(1, (int) $row['aktif']);
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $objectId)->where('aksi', 'hapus')->countAllResults());
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $objectId)->where('aksi', 'pulihkan')->countAllResults());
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
            'jenis_konten_id' => $this->contentTypeId,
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
