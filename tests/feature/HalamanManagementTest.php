<?php

use App\Libraries\TrustedSourceRegistry;
use CodeIgniter\Shield\Entities\User;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Database;

/**
 * @internal
 */
final class HalamanManagementTest extends CIUnitTestCase
{
    use AuthenticationTesting;
    use FeatureTestTrait;

    private $fixtureDb;
    private string $suffix;
    private ?int $operatorId = null;
    private ?int $superAdminId = null;
    private array $objectTypeIds = [];
    private array $ownedObjectTypeIds = [];
    private array $objectIds = [];
    private array $pageIds = [];
    private array $ownedFileIds = [];
    private array $ownedWpCacheIds = [];
    private array $ownedOrganizationIds = [];
    private array $ownedMediaPaths = [];
    private array $menuIds = [];
    private array $subMenuIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->fixtureDb = Database::connect('tests');
        $this->suffix = strtolower(bin2hex(random_bytes(5)));

        $this->fixtureDb->table('users')->insert([
            'username' => 'page-' . $this->suffix,
            'active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->operatorId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert([
            'user_id' => $this->operatorId,
            'group' => 'operator',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $user = new User(['id' => $this->operatorId, 'username' => 'page-' . $this->suffix, 'active' => 1]);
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
            if ($this->subMenuIds !== []) $this->fixtureDb->table('sub_menu')->whereIn('id', $this->subMenuIds)->delete();
            if ($this->menuIds !== []) $this->fixtureDb->table('menu')->whereIn('id', $this->menuIds)->delete();
            $matchedRows = $this->fixtureDb->table('halaman')->select('id')
                ->like('slug', '-' . $this->suffix, 'before')->get()->getResultArray();
            $allPageIds = array_values(array_unique(array_merge(
                $this->pageIds,
                array_map('intval', array_column($matchedRows, 'id'))
            )));

            if ($allPageIds !== []) {
                $blockIds = array_column($this->fixtureDb->table('halaman_blok')->select('id')
                    ->whereIn('halaman_id', $allPageIds)->get()->getResultArray(), 'id');
                if ($blockIds !== []) {
                    $this->fixtureDb->table('halaman_blok_media')->whereIn('halaman_blok_id', $blockIds)->delete();
                    $this->fixtureDb->table('log_audit')->where('entitas', 'halaman_blok')->whereIn('entitas_id', $blockIds)->delete();
                }
                $this->fixtureDb->table('halaman_blok')->whereIn('halaman_id', $allPageIds)->delete();
                $this->fixtureDb->table('redirect')->like('dari_path', $this->suffix, 'before')->delete();
                $this->fixtureDb->table('redirect')->like('ke_path', $this->suffix, 'before')->delete();
                $this->fixtureDb->table('log_audit')->where('entitas', 'halaman')->whereIn('entitas_id', $allPageIds)->delete();
                $this->fixtureDb->table('halaman')->whereIn('id', $allPageIds)->delete();
            }

            foreach ($this->ownedMediaPaths as $mediaPath) {
                if (is_file($mediaPath)) @unlink($mediaPath);
            }
            if ($this->ownedOrganizationIds !== []) $this->fixtureDb->table('struktur_organisasi')->whereIn('id', $this->ownedOrganizationIds)->delete();
            if ($this->ownedWpCacheIds !== []) {
                $this->fixtureDb->table('log_audit')->where('entitas', 'wp_cache_post')->whereIn('entitas_id', $this->ownedWpCacheIds)->delete();
                $this->fixtureDb->table('wp_cache_post')->whereIn('id', $this->ownedWpCacheIds)->delete();
            }
            if ($this->ownedFileIds !== []) {
                $this->fixtureDb->table('log_audit')->where('entitas', 'file')->whereIn('entitas_id', $this->ownedFileIds)->delete();
                $this->fixtureDb->table('file')->whereIn('id', $this->ownedFileIds)->delete();
            }
            if ($this->objectIds !== []) $this->fixtureDb->table('objek')->whereIn('id', $this->objectIds)->delete();
            if ($this->ownedObjectTypeIds !== []) $this->fixtureDb->table('jenis_objek')->whereIn('id', $this->ownedObjectTypeIds)->delete();
            if ($this->operatorId !== null) {
                foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) {
                    $this->fixtureDb->table($table)->where('user_id', $this->operatorId)->delete();
                }
                $this->fixtureDb->table('users')->where('id', $this->operatorId)->delete();
            }
            if ($this->superAdminId !== null) {
                foreach (['auth_groups_users', 'auth_identities', 'auth_logins', 'auth_remember_tokens', 'auth_token_logins'] as $table) {
                    $this->fixtureDb->table($table)->where('user_id', $this->superAdminId)->delete();
                }
                $this->fixtureDb->table('users')->where('id', $this->superAdminId)->delete();
            }
        }
        parent::tearDown();
    }

    public function testOperatorCanPublishAndUnpublishPageFromEditor(): void
    {
        $pageId = $this->createPage('publication');

        $published = $this->postWithCsrf('/manager/halaman/' . $pageId . '/publish');
        $published->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $this->assertSame('publish', $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRow('status'));
        $this->get('/publication-' . $this->suffix)->assertOK();

        $unpublished = $this->postWithCsrf('/manager/halaman/' . $pageId . '/unpublish');
        $unpublished->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $this->assertSame('draft', $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRow('status'));
        $this->get('/publication-' . $this->suffix)->assertNotFound();
    }

    public function testAllPageTemplatesAreSavedAndAppliedToPublicLayout(): void
    {
        foreach (['default', 'article', 'wide'] as $template) {
            $input = $this->pageInput($template . '-template');
            $input['template'] = $template;
            $response = $this->postWithCsrf('/manager/halaman', $input);
            $response->assertRedirect();

            $slug = $template . '-template-' . $this->suffix;
            $page = $this->fixtureDb->table('halaman')->where('slug', $slug)->get()->getRowArray();
            $this->assertIsArray($page);
            $this->pageIds[] = (int) $page['id'];
            $this->assertSame($template, $page['template']);

            $this->fixtureDb->table('halaman')->where('id', (int) $page['id'])->update(['status' => 'publish']);
            $public = $this->get('/' . $slug);
            $public->assertOK();
            $this->assertStringContainsString('body class="layout-' . $template . '"', (string) $public->response()->getBody());
        }
    }

    public function testPublicNavigationUsesActualSubmenuNamesAndKeepsGroups(): void
    {
        $pageId = $this->createPage('navigation-child');
        $this->fixtureDb->table('halaman')->where('id', $pageId)->update(['status' => 'publish']);

        $now = date('Y-m-d H:i:s');
        $this->fixtureDb->table('menu')->insert([
            'nama' => 'Menu Pengelompokan ' . $this->suffix,
            'halaman_id' => null,
            'urutan' => 900,
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $menuId = (int) $this->fixtureDb->insertID();
        $this->menuIds[] = $menuId;

        $this->fixtureDb->table('sub_menu')->insert([
            'menu_id' => $menuId,
            'nama' => 'Nama Submenu Aktual ' . $this->suffix,
            'halaman_id' => $pageId,
            'urutan' => 1,
            'aktif' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->subMenuIds[] = (int) $this->fixtureDb->insertID();

        $response = $this->get('/navigation-child-' . $this->suffix);
        $response->assertOK();
        $response->assertSee('Menu Pengelompokan ' . $this->suffix);
        $response->assertSee('Nama Submenu Aktual ' . $this->suffix);
        $this->assertStringNotContainsString('<summary>Submenu</summary>', (string) $response->response()->getBody());
    }

    public function testOperatorCanPreviewDraftWithoutPublishingOrCachingIt(): void
    {
        $pageId = $this->createPage('preview-draft');
        (new \App\Services\PageBlockService($this->fixtureDb))->createRichText($pageId);

        $preview = $this->get('/manager/halaman/' . $pageId . '/preview');
        $preview->assertOK();
        $preview->assertSee('Mode pratinjau');
        $preview->assertSee('Halaman Uji ' . $this->suffix);
        $cacheControl = $preview->response()->getHeaderLine('Cache-Control');
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $preview->assertHeader('Pragma', 'no-cache');
        $preview->assertHeader('Expires', '0');
        $preview->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $stored = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $this->assertSame('draft', $stored['status']);
        $this->get('/preview-draft-' . $this->suffix)->assertNotFound();
    }

    public function testIndexShowsTheFixturePage(): void
    {
        $pageId = $this->createPage('daftar');

        $response = $this->get('/manager/halaman');
        $response->assertOK();
        $response->assertSee('Halaman Uji ' . $this->suffix);
    }

    public function testCreateFormDoesNotExposePlanningContentType(): void
    {
        $response = $this->get('/manager/halaman/new');

        $response->assertOK();
        $response->assertDontSee('Jenis Konten');
    }

    public function testRichTextInlineImagesAreRestrictedToMediaLibraryAndRelationsStayInSync(): void
    {
        $pageId = $this->createPage('inline-media');
        $blockId = (new \App\Services\PageBlockService($this->fixtureDb))->createRichText($pageId);
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Gambar uji ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/test-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
            'teks_alt' => 'Gambar uji',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Dokumen bukan gambar ' . $this->suffix,
            'mime_type' => 'application/pdf',
            'path_lokal' => 'uploads/media/not-image-' . $this->suffix . '.pdf',
            'lebar' => 0,
            'tinggi' => 0,
            'ukuran_byte' => 68,
        ]);
        $nonImageFileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $nonImageFileId;

        $html = '<p align="center">Dokumentasi</p><hr>'
            . '<figure class="align-right shape-left"><img data-media-id="' . $fileId . '" width="320" alt="Foto kegiatan"><figcaption>Caption uji</figcaption></figure>'
            . '<img data-media-id="' . $fileId . '" alt="Foto kegiatan kedua">'
            . '<img src="https://outside.example/unsafe.jpg" alt="Remote">'
            . '<img src="data:image/png;base64,AAAA" alt="Data URL">'
            . '<img data-media-id="999999999" alt="ID tidak ada">'
            . '<img data-media-id="' . $nonImageFileId . '" alt="File bukan gambar">'
            . '<a href="//outside.example/path">Protocol-relative</a><a href="/safe/path">Internal</a>';
        (new \App\Services\PageBlockService($this->fixtureDb))->updateRichText($pageId, $blockId, $html);

        $saved = (string) $this->fixtureDb->table('halaman_blok')->where('id', $blockId)->get()->getRow('konten');
        $this->assertStringContainsString('Dokumentasi', $saved);
        $this->assertStringContainsString('align="center"', $saved);
        $this->assertStringContainsString('<hr', $saved);
        $this->assertStringContainsString(site_url('media/' . $fileId), $saved);
        $this->assertStringContainsString('Caption uji', $saved);
        $this->assertStringContainsString('align-right', $saved);
        $this->assertStringContainsString('shape-left', $saved);
        $this->assertStringContainsString('width="320"', $saved);
        $this->assertStringNotContainsString('outside.example', $saved);
        $this->assertStringNotContainsString('data:image/png', $saved);
        $this->assertStringNotContainsString('999999999', $saved);
        $this->assertStringNotContainsString('not-image-', $saved);
        $this->assertStringNotContainsString('href="//outside.example/path"', $saved);
        $this->assertStringContainsString('href="/safe/path"', $saved);
        $this->assertSame(2, $this->fixtureDb->table('halaman_blok_media')->where('halaman_blok_id', $blockId)->where('file_id', $fileId)->countAllResults());
        $this->assertSame(2, $this->fixtureDb->table('halaman_blok_media')->where('halaman_blok_id', $blockId)->countAllResults(), 'Hanya dua kemunculan gambar Media Library yang sah boleh membentuk junction.');

        (new \App\Services\PageBlockService($this->fixtureDb))->updateRichText($pageId, $blockId, '<p>Tanpa gambar</p>');
        $this->assertSame(0, $this->fixtureDb->table('halaman_blok_media')->where('halaman_blok_id', $blockId)->countAllResults());
    }

    public function testRichTextOutputSanitizerPreservesLegacyMarkupAndRemovesActiveContent(): void
    {
        $service = new \App\Services\PageBlockService($this->fixtureDb);
        $legacyHtml = '<h2 align="center">Judul lama</h2><h6>Subjudul lama</h6>'
            . '<p>Paragraf <strong>tebal</strong>, <em>miring</em>, dan <u>garis bawah</u>.</p>'
            . '<blockquote>Kutipan lama</blockquote><ul><li>Butir satu</li><li>Butir dua</li></ul><ol><li>Nomor satu</li></ol>'
            . '<table summary="Data lama"><caption>Ringkasan tabel</caption><thead><tr><th scope="col" colspan="2">Kolom</th></tr></thead>'
            . '<tbody><tr><td rowspan="2">Isi</td><td>Nilai satu</td></tr><tr><td>Nilai dua</td></tr></tbody></table>'
            . '<a href="/halaman-lama" title="Tautan internal">Buka</a><a href="#bagian-lama">Fragment</a>'
            . '<a href="https://example.org/info">HTTPS</a><a href="mailto:ppid@example.org">Email</a>'
            . '<a href="data:text/html,alert(1)">Data berbahaya</a><a href="vbscript:msgbox(1)">VBScript berbahaya</a>'
            . '<a href="//attacker.example/path">Protocol relative</a>'
            . '<script>alert(document.cookie)</script>'
            . '<img src="x" onerror="alert(1)" style="position:fixed" alt="Gambar asing">'
            . '<a href="javascript:alert(1)">Tautan berbahaya</a>'
            . '<iframe src="https://attacker.example"></iframe>';

        $safeHtml = $service->sanitizeRichTextForOutput($legacyHtml);
        $this->assertSame($safeHtml, $service->sanitizeRichTextForOutput($safeHtml), 'Sanitasi harus idempoten agar preview dan render berulang tidak mengubah markup.');

        $this->assertStringContainsString('<h2 align="center">Judul lama</h2>', $safeHtml);
        $this->assertStringContainsString('<h6>Subjudul lama</h6>', $safeHtml);
        $this->assertStringContainsString('<strong>tebal</strong>', $safeHtml);
        $this->assertStringContainsString('<blockquote>Kutipan lama</blockquote>', $safeHtml);
        $this->assertStringContainsString('<ul>', $safeHtml);
        $this->assertStringContainsString('<ol>', $safeHtml);
        $this->assertStringContainsString('<caption>Ringkasan tabel</caption>', $safeHtml);
        $this->assertStringContainsString('colspan="2"', $safeHtml);
        $this->assertStringContainsString('rowspan="2"', $safeHtml);
        $this->assertStringContainsString('scope="col"', $safeHtml);
        $this->assertStringContainsString('href="/halaman-lama"', $safeHtml);
        $this->assertStringContainsString('href="#bagian-lama"', $safeHtml);
        $this->assertStringContainsString('href="https://example.org/info"', $safeHtml);
        $this->assertStringContainsString('href="mailto:ppid@example.org"', $safeHtml);
        $this->assertStringNotContainsString('<script', strtolower($safeHtml));
        $this->assertStringNotContainsString('document.cookie', $safeHtml);
        $this->assertStringNotContainsString('onerror', strtolower($safeHtml));
        $this->assertStringNotContainsString('position:fixed', strtolower($safeHtml));
        $this->assertStringNotContainsString('javascript:', strtolower($safeHtml));
        $this->assertStringNotContainsString('data:text/html', strtolower($safeHtml));
        $this->assertStringNotContainsString('vbscript:', strtolower($safeHtml));
        $this->assertStringNotContainsString('href="//attacker.example', strtolower($safeHtml));
        $this->assertStringNotContainsString('<iframe', strtolower($safeHtml));
        $this->assertStringNotContainsString('attacker.example', strtolower($safeHtml));
    }

    public function testMediaCannotBeDeletedWhileAnInlineBlockReferencesIt(): void
    {
        $pageId = $this->createPage('media-in-use');
        $blockId = (new \App\Services\PageBlockService($this->fixtureDb))->createRichText($pageId);
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Media terpakai ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/used-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;
        (new \App\Services\PageBlockService($this->fixtureDb))->updateRichText(
            $pageId,
            $blockId,
            '<figure><img data-media-id="' . $fileId . '" alt="Masih dipakai"></figure>'
        );

        $this->postWithCsrf('/manager/media/' . $fileId . '/delete')->assertRedirectTo('/manager/media');

        $this->assertNull($this->fixtureDb->table('file')->where('id', $fileId)->get()->getRow('deleted_at'));
        $this->assertSame(1, $this->fixtureDb->table('halaman_blok_media')->where('file_id', $fileId)->countAllResults());
    }

    public function testOperatorCanSetAndClearWordPressImageOverrideAndReferencedMediaCannotBeDeleted(): void
    {
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Gambar berita ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/wp-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $wpId = random_int(100000000, 1900000000);
        $this->fixtureDb->table('wp_cache_post')->insert([
            'wp_id' => $wpId,
            'judul' => 'Berita uji ' . $this->suffix,
            'ringkasan' => 'Ringkasan uji',
            'tautan' => 'https://matsafour.mtsn4jombang.sch.id/berita-uji/',
            'tanggal_terbit' => date('Y-m-d H:i:s'),
            'gambar_url_asli' => 'https://matsafour.mtsn4jombang.sch.id/wp-content/uploads/foto-asli.jpg',
            'gambar_path_lokal' => null,
            'diambil_pada' => date('Y-m-d H:i:s'),
        ]);
        $cacheId = (int) $this->fixtureDb->insertID();
        $this->ownedWpCacheIds[] = $cacheId;

        $this->postWithCsrf('/manager/master/wp-image/' . $wpId, [
            'gambar_path_lokal' => '/media/' . $fileId,
        ])->assertRedirectTo('/manager/master/setting/wp');

        $this->assertSame('/media/' . $fileId, $this->fixtureDb->table('wp_cache_post')
            ->where('id', $cacheId)->get()->getRow('gambar_path_lokal'));

        $this->postWithCsrf('/manager/media/' . $fileId . '/delete')->assertRedirectTo('/manager/media');
        $this->assertNull($this->fixtureDb->table('file')->where('id', $fileId)->get()->getRow('deleted_at'));

        $this->postWithCsrf('/manager/master/wp-image/' . $wpId, [
            'gambar_path_lokal' => '',
        ])->assertRedirectTo('/manager/master/setting/wp');

        $this->assertNull($this->fixtureDb->table('wp_cache_post')
            ->where('id', $cacheId)->get()->getRow('gambar_path_lokal'));

        $this->postWithCsrf('/manager/media/' . $fileId . '/delete')->assertRedirectTo('/manager/media');
        $this->assertNotNull($this->fixtureDb->table('file')->where('id', $fileId)->get()->getRow('deleted_at'));
    }

    public function testMediaCannotBeDeletedWhileUsedAsOrganizationPhoto(): void
    {
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Foto struktur ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/organization-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->fixtureDb->table('struktur_organisasi')->insert([
            'jabatan' => 'Jabatan uji',
            'nama' => 'Pejabat uji ' . $this->suffix,
            'foto_file_id' => $fileId,
            'aktif' => 1,
            'is_mockup' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->ownedOrganizationIds[] = (int) $this->fixtureDb->insertID();

        $this->postWithCsrf('/manager/media/' . $fileId . '/delete')->assertRedirectTo('/manager/media');

        $this->assertNull($this->fixtureDb->table('file')->where('id', $fileId)->get()->getRow('deleted_at'));
        $this->assertSame($fileId, (int) $this->fixtureDb->table('struktur_organisasi')
            ->where('id', $this->ownedOrganizationIds[0])->get()->getRow('foto_file_id'));
    }

    public function testPublicMediaEndpointServesVerifiedLocalImageBytes(): void
    {
        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory)) mkdir($directory, 0750, true);
        $path = $directory . '/ci-' . $this->suffix . '.png';
        $image = imagecreatetruecolor(1, 1);
        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        file_put_contents($path, $bytes);
        $this->ownedMediaPaths[] = $path;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Gambar publik ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/ci-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => strlen($bytes),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $response = $this->get('/media/' . $fileId);
        $response->assertOK();
        $response->assertHeader('Content-Type', 'image/png');
        $this->assertSame($bytes, $response->response()->getBody());
    }

    public function testMediaMetadataCanBeUpdatedAndUnusedMediaSoftDeleted(): void
    {
        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory)) mkdir($directory, 0750, true);
        $filename = 'unused-' . $this->suffix . '.png';
        $path = $directory . '/' . $filename;
        $image = imagecreatetruecolor(1, 1);
        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        file_put_contents($path, $bytes);
        $this->ownedMediaPaths[] = $path;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Media awal ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/' . $filename,
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => strlen($bytes),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->postWithCsrf('/manager/media/' . $fileId, [
            'judul' => 'Metadata diperbarui',
            'teks_alt' => 'Teks alternatif baru',
        ])->assertRedirectTo('/manager/media');

        $updated = $this->fixtureDb->table('file')->where('id', $fileId)->get()->getRowArray();
        $this->assertSame('Metadata diperbarui', $updated['judul']);
        $this->assertSame('Teks alternatif baru', $updated['teks_alt']);

        $this->postWithCsrf('/manager/media/' . $fileId . '/delete')->assertRedirectTo('/manager/media');
        $deleted = $this->fixtureDb->table('file')->where('id', $fileId)->get()->getRowArray();
        $this->assertNotNull($deleted['deleted_at']);
        $this->get('/media/' . $fileId)->assertStatus(404);

        $this->postWithCsrf('/manager/media/' . $fileId . '/restore')->assertRedirectTo('/manager/media');
        $restored = $this->fixtureDb->table('file')->where('id', $fileId)->get()->getRowArray();
        $this->assertNull($restored['deleted_at']);
        $this->get('/manager/media')->assertSee('Metadata diperbarui');
    }

    public function testMediaArchiveCannotBeRestoredWhenPhysicalImageIsMissing(): void
    {
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Arsip tanpa berkas ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/missing-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->postWithCsrf('/manager/media/' . $fileId . '/restore')->assertRedirectTo('/manager/media');

        $archived = $this->fixtureDb->table('file')->where('id', $fileId)->get()->getRowArray();
        $this->assertNotNull($archived['deleted_at']);
        $this->assertSame(0, $this->fixtureDb->table('log_audit')
            ->where('entitas', 'file')->where('entitas_id', $fileId)->where('aksi', 'pulihkan')->countAllResults());
    }

    public function testMediaArchiveCannotBeRestoredWhenPhysicalImageExceedsUploadDimensionLimit(): void
    {
        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory)) mkdir($directory, 0750, true);
        $filename = 'oversized-' . $this->suffix . '.png';
        $path = $directory . '/' . $filename;
        $image = imagecreatetruecolor(6001, 1);
        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        file_put_contents($path, $bytes);
        $this->ownedMediaPaths[] = $path;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Arsip dimensi berlebih ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/' . $filename,
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => strlen($bytes),
            'deleted_at' => date('Y-m-d H:i:s'),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->postWithCsrf('/manager/media/' . $fileId . '/restore')->assertRedirectTo('/manager/media');

        $archived = $this->fixtureDb->table('file')->where('id', $fileId)->get()->getRowArray();
        $this->assertNotNull($archived['deleted_at']);
        $this->assertSame(0, $this->fixtureDb->table('log_audit')
            ->where('entitas', 'file')->where('entitas_id', $fileId)->where('aksi', 'pulihkan')->countAllResults());
    }

    public function testPublicMediaEndpointRejectsPhysicalMimeMismatch(): void
    {
        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory)) mkdir($directory, 0750, true);
        $filename = 'mime-mismatch-' . $this->suffix . '.gif';
        $path = $directory . '/' . $filename;
        $image = imagecreatetruecolor(1, 1);
        ob_start();
        imagegif($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        file_put_contents($path, $bytes);
        $this->ownedMediaPaths[] = $path;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'MIME tidak cocok ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/' . $filename,
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => strlen($bytes),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->get('/media/' . $fileId)->assertStatus(404);
    }

    public function testPublicMediaEndpointRejectsPhysicalFileLargerThanUploadLimit(): void
    {
        $directory = WRITEPATH . 'uploads/media';
        if (! is_dir($directory)) mkdir($directory, 0750, true);
        $filename = 'oversized-delivery-' . $this->suffix . '.png';
        $path = $directory . '/' . $filename;
        $image = imagecreatetruecolor(1, 1);
        ob_start();
        imagepng($image);
        $bytes = (string) ob_get_clean();
        imagedestroy($image);
        $bytes .= str_repeat('x', 5242880);
        file_put_contents($path, $bytes);
        $this->ownedMediaPaths[] = $path;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Berkas fisik terlalu besar ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/' . $filename,
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => strlen($bytes),
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->get('/media/' . $fileId)->assertStatus(404);
    }

    public function testPublicMediaEndpointRejectsPathTraversalMetadata(): void
    {
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Path traversal uji ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/../../.env',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 1,
        ]);
        $fileId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $fileId;

        $this->get('/media/' . $fileId)->assertStatus(404);
    }

    public function testMediaLibraryIndexSearchesByTitleOrAltAndShowsMatchingCount(): void
    {
        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Media Index ' . $this->suffix,
            'teks_alt' => 'Foto kegiatan',
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/index-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
        ]);
        $firstId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $firstId;

        $this->fixtureDb->table('file')->insert([
            'jenis' => 'lokal',
            'judul' => 'Media lain ' . $this->suffix,
            'teks_alt' => 'KataCariAlt ' . $this->suffix,
            'mime_type' => 'image/png',
            'path_lokal' => 'uploads/media/index-alt-' . $this->suffix . '.png',
            'lebar' => 1,
            'tinggi' => 1,
            'ukuran_byte' => 68,
        ]);
        $secondId = (int) $this->fixtureDb->insertID();
        $this->ownedFileIds[] = $secondId;

        $response = $this->get('/manager/media?q=KataCariAlt+' . $this->suffix);
        $response->assertOK();
        $response->assertSee('Media lain ' . $this->suffix);
        $response->assertDontSee('Media Index ' . $this->suffix);
        $response->assertSee('1 file');
    }

    public function testMediaSearchEndpointFindsImagesByTitleOrAltAndPaginates(): void
    {
        for ($index = 1; $index <= 25; $index++) {
            $this->fixtureDb->table('file')->insert([
                'jenis' => 'lokal',
                'judul' => 'Picker Media ' . $this->suffix . ' ' . $index,
                'teks_alt' => $index === 25 ? 'KataKunciAlternatif ' . $this->suffix : 'Foto uji',
                'mime_type' => 'image/png',
                'path_lokal' => 'uploads/media/picker-' . $this->suffix . '-' . $index . '.png',
                'lebar' => 1,
                'tinggi' => 1,
                'ukuran_byte' => 68,
            ]);
            $this->ownedFileIds[] = (int) $this->fixtureDb->insertID();
        }

        $first = $this->get('/manager/media/search?q=Picker+Media+' . $this->suffix . '&page=1');
        $first->assertOK();
        $firstPayload = json_decode($first->response()->getBody(), true);
        $this->assertIsArray($firstPayload);
        $this->assertCount(24, $firstPayload['items']);
        $this->assertTrue($firstPayload['has_more']);

        $second = $this->get('/manager/media/search?q=Picker+Media+' . $this->suffix . '&page=2');
        $second->assertOK();
        $secondPayload = json_decode($second->response()->getBody(), true);
        $this->assertCount(1, $secondPayload['items']);
        $this->assertFalse($secondPayload['has_more']);

        $byAlt = $this->get('/manager/media/search?q=KataKunciAlternatif+' . $this->suffix);
        $byAlt->assertOK();
        $altPayload = json_decode($byAlt->response()->getBody(), true);
        $this->assertCount(1, $altPayload['items']);
    }

    public function testOperatorIsForbiddenFromSuperAdminOnlyManagerRoutes(): void
    {
        $this->get('/manager/system')->assertStatus(403);
        $this->get('/manager/master/setting/integrasi')->assertOK();
        $this->get('/manager/master/users')->assertStatus(403);
        $this->get('/manager/master/menu/new')->assertStatus(403);
    }

    public function testOperatorCanSaveTrustedDriveFolderSources(): void
    {
        $settings = service('settings');
        $previous = $settings->get('Ppid.drive_album_sources');
        $key = 'operator_' . $this->suffix;
        try {
            $response = $this->postWithCsrf('/manager/master/setting/integrasi', [
                'drive_album_sources' => $key . '|Folder Operator|AbCdEfGhIjKlMnOpQrStUv',
            ]);
            $response->assertRedirect();
            $this->assertSame($key . '|Folder Operator|AbCdEfGhIjKlMnOpQrStUv', $settings->get('Ppid.drive_album_sources'));
            $this->assertArrayHasKey($key, TrustedSourceRegistry::driveSources());
        } finally {
            $settings->set('Ppid.drive_album_sources', $previous ?? '');
        }
    }

    public function testSuperAdminCanAccessSuperAdminOnlyManagerRoutes(): void
    {
        // The test starts authenticated as Operator. Shield deliberately rejects
        // a second login while the previous user is still present in the session.
        // Log out first and use a distinct persisted Super Admin fixture.
        auth()->logout();
        $_SESSION = [];
        $this->withSession([]);

        $now = date('Y-m-d H:i:s');
        $username = 'page-superadmin-' . $this->suffix;
        $this->fixtureDb->table('users')->insert([
            'username' => $username,
            'active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->superAdminId = (int) $this->fixtureDb->insertID();
        $this->fixtureDb->table('auth_groups_users')->insert([
            'user_id' => $this->superAdminId,
            'group' => 'superadmin',
            'created_at' => $now,
        ]);

        $user = new User([
            'id' => $this->superAdminId,
            'username' => $username,
            'active' => 1,
        ]);
        $user->setGroupsCache(['superadmin']);
        $user->setIdentities([]);
        $this->actingAs($user);
        $this->withSession($_SESSION);

        $this->get('/manager/system')->assertOK();
        $this->get('/manager/master/setting/integrasi')->assertOK();
        $this->get('/manager/master/users')->assertOK();
        $this->get('/manager/master/menu/new')->assertOK();
    }

    public function testOperatorCanOpenTheMediaLibrary(): void
    {
        $response = $this->get('/manager/media');

        $response->assertOK();
        $response->assertSee('Media Library');
        $response->assertSee('Unggah gambar');
    }

    public function testPageEditorOffersInlineMediaUploadAndLibrarySearch(): void
    {
        $pageId = $this->createPage('editor-media-tools');
        $response = $this->get('/manager/halaman/' . $pageId . '/editor');

        $response->assertOK();
        $response->assertSee('inline-media-upload');
        $response->assertSee('Unggah dan sisipkan');
        $response->assertSee('Cari gambar tersimpan');
        $this->assertStringContainsString('accept="image/jpeg,image/png,image/gif,image/webp"', $response->response()->getBody());
    }

    public function testPageEditorCanSaveSanitizedRichTextAndWriteBlockAudit(): void
    {
        $pageId = $this->createPage('editor-rich');
        $blockId = (new \App\Services\PageBlockService($this->fixtureDb))->createRichText($pageId);
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'save_text','block_id'=>$blockId,'konten'=>'<p>Konten aman</p><script>alert(1)</script>'])
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $saved = $this->fixtureDb->table('halaman_blok')->where('id',$blockId)->get()->getRow('konten');
        $this->assertStringContainsString('Konten aman',$saved);
        $this->assertStringNotContainsString('<script',$saved);
        $this->assertSame(1,$this->fixtureDb->table('log_audit')->where('entitas','halaman_blok')->where('entitas_id',$blockId)->where('aksi','ubah')->countAllResults());
    }

    public function testRichTextSurvivesSaveReopenPreviewAndPublicRendering(): void
    {
        $pageId = $this->createPage('rich-text-lifecycle');
        $service = new \App\Services\PageBlockService($this->fixtureDb);
        $blockId = $service->createRichText($pageId);
        $legacyHtml = '<h2 align="center">Konten lintas alur</h2>'
            . '<p class="ppid-indent-2 injected-class" style="position:fixed"><strong>Teks tebal</strong>, <code>kode-contoh</code>, dan <a href="/layanan">tautan internal</a>.</p>'
            . '<ul><li>Induk<ul><li>Anak bertingkat</li></ul></li></ul>'
            . '<table><tbody><tr><th scope="col">Jenis</th><td>Informasi</td></tr></tbody></table>'
            . '<script>alert(document.cookie)</script><a href="javascript:alert(1)">Jangan jalankan</a>';

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'action' => 'save_text',
            'block_id' => (string) $blockId,
            'konten' => $legacyHtml,
        ])->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');

        $stored = (string) $this->fixtureDb->table('halaman_blok')
            ->where('id', $blockId)->get()->getRow('konten');
        $this->assertStringContainsString('Konten lintas alur', $stored);
        $this->assertStringContainsString('<code>kode-contoh</code>', $stored);
        $this->assertStringContainsString('<ul><li>Induk<ul><li>Anak bertingkat</li></ul></li></ul>', $stored);
        $this->assertStringContainsString('class="ppid-indent-2"', $stored);
        $this->assertStringNotContainsString('injected-class', $stored);
        $this->assertStringNotContainsString('position:fixed', $stored);
        $this->assertStringNotContainsString('<script', strtolower($stored));
        $this->assertStringNotContainsString('javascript:', strtolower($stored));

        $reopened = $this->get('/manager/halaman/' . $pageId . '/editor');
        $reopened->assertOK();
        $reopened->assertSee('Konten lintas alur');

        $preview = $this->get('/manager/halaman/' . $pageId . '/preview');
        $preview->assertOK();
        $preview->assertSee('Konten lintas alur');
        $this->assertStringContainsString('<strong>Teks tebal</strong>', (string) $preview->response()->getBody());
        $this->assertStringContainsString('<code>kode-contoh</code>', (string) $preview->response()->getBody());
        $this->assertStringContainsString('<ul><li>Induk<ul><li>Anak bertingkat</li></ul></li></ul>', (string) $preview->response()->getBody());
        $this->assertStringContainsString('class="ppid-indent-2"', (string) $preview->response()->getBody());

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/publish')
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $public = $this->get('/rich-text-lifecycle-' . $this->suffix);
        $public->assertOK();
        $public->assertSee('Konten lintas alur');
        $this->assertStringContainsString('<strong>Teks tebal</strong>', (string) $public->response()->getBody());
        $this->assertStringContainsString('<code>kode-contoh</code>', (string) $public->response()->getBody());
        $this->assertStringContainsString('<ul><li>Induk<ul><li>Anak bertingkat</li></ul></li></ul>', (string) $public->response()->getBody());
        $this->assertStringContainsString('class="ppid-indent-2"', (string) $public->response()->getBody());
        $publicHtml = strtolower((string) $public->response()->getBody());
        $this->assertStringNotContainsString('alert(document.cookie)', $publicHtml);
        $this->assertStringNotContainsString('javascript:alert(1)', $publicHtml);
    }

    public function testPageEditorCanRestoreADeletedBlockFromItsDeletedBlocksPanel(): void
    {
        $pageId = $this->createPage('editor-restore');
        $service = new \App\Services\PageBlockService($this->fixtureDb);
        $blockId = $service->createRichText($pageId);
        $service->softDelete($pageId, $blockId);

        $editor = $this->get('/manager/halaman/' . $pageId . '/editor');
        $editor->assertOK();
        $editor->assertSee('Blok terhapus');

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'action' => 'restore',
            'block_id' => (string) $blockId,
        ])->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');

        $restored = $this->fixtureDb->table('halaman_blok')->where('id', $blockId)->get()->getRowArray();
        $this->assertNull($restored['deleted_at']);
        $this->assertSame(1, (int) $restored['aktif']);
        $this->assertSame(1, $this->fixtureDb->table('log_audit')
            ->where('entitas', 'halaman_blok')->where('entitas_id', $blockId)->where('aksi', 'pulihkan')->countAllResults());
    }

    public function testPageEditorCanReorderToggleAndDetachWithoutDeletingReusableObject(): void
    {
        $pageId = $this->createPage('editor-actions');
        $service = new \App\Services\PageBlockService($this->fixtureDb);
        $service->createRichText($pageId);
        $service->createRichText($pageId);
        $this->createObjectType('tombol_cta');
        $objectId = $this->createObject('tombol_cta');
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'attach_object','objek_id'=>$objectId])
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $attached = $this->fixtureDb->table('halaman_blok')->where('halaman_id',$pageId)->where('objek_id',$objectId)->get()->getRowArray();
        $this->assertIsArray($attached);
        $blockId = (int)$attached['id'];
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'move','block_id'=>$blockId,'direction'=>'up'])
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $ordered = $this->fixtureDb->table('halaman_blok')->where('halaman_id',$pageId)->where('deleted_at',null)->orderBy('urutan')->get()->getResultArray();
        $this->assertSame($blockId,(int)$ordered[1]['id']);
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'toggle','block_id'=>$blockId,'aktif'=>'0'])
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $this->assertSame(0,(int)$this->fixtureDb->table('halaman_blok')->where('id',$blockId)->get()->getRow('aktif'));
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'delete','block_id'=>$blockId])
            ->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $this->assertNotNull($this->fixtureDb->table('halaman_blok')->where('id',$blockId)->get()->getRow('deleted_at'));
        $this->assertNull($this->fixtureDb->table('objek')->where('id',$objectId)->get()->getRow('deleted_at'));
    }

    public function testInvalidPageEditorActionDoesNotMutateExistingBlocks(): void
    {
        $pageId = $this->createPage('editor-invalid');
        $blockId = (new \App\Services\PageBlockService($this->fixtureDb))->createRichText($pageId);
        $before = $this->fixtureDb->table('halaman_blok')->where('id',$blockId)->get()->getRowArray();
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', ['action'=>'unknown'])->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');
        $after = $this->fixtureDb->table('halaman_blok')->where('id',$blockId)->get()->getRowArray();
        $this->assertSame($before['konten'],$after['konten']);
        $this->assertSame((string)$before['urutan'],(string)$after['urutan']);
        $this->assertSame((string)$before['aktif'],(string)$after['aktif']);
    }

    public function testStoreCreatesPageWithNativeRichTextBlock(): void
    {
        $response = $this->postWithCsrf('/manager/halaman', $this->pageInput('baru'));

        $row = $this->fixtureDb->table('halaman')->where('slug', 'baru-' . $this->suffix)->get()->getRowArray();
        $this->assertIsArray($row);
        $response->assertRedirectTo('/manager/halaman/' . $row['id'] . '/editor');
        $this->assertIsArray($row);
        $this->pageIds[] = (int) $row['id'];
        $this->assertSame('dinamis', $row['rezim']);
        $this->assertSame('draft', $row['status']);
        $this->assertSame((string) $this->operatorId, (string) $row['dibuat_oleh']);
        $this->assertSame(1, $this->fixtureDb->table('halaman_blok')->where('halaman_id', $row['id'])->where('jenis_blok', 'teks_kaya')->where('objek_id', null)->where('konten', '')->countAllResults());
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $row['id'])->where('aksi', 'buat')->countAllResults());
    }

    public function testPageBlockServiceCreatesNativeRichTextBlockForLandingPage(): void
    {
        $now = date('Y-m-d H:i:s');
        $pageId = (new \App\Services\PageBlockService())->createPage([
            'judul' => 'Landing Uji ' . $this->suffix,
            'slug' => 'landing-service-' . $this->suffix,
            'rezim' => 'landing',
            'template' => 'default',
            'status' => 'draft',
            'is_mockup' => 0,
            'dibuat_oleh' => $this->operatorId,
            'diubah_oleh' => $this->operatorId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->pageIds[] = $pageId;

        $this->assertSame(1, $this->fixtureDb->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('jenis_blok', 'teks_kaya')->countAllResults());
    }


    public function testStoreRejectsSlugDeeperThanFourSegmentsSupportedByPublicRoutes(): void
    {
        $input = $this->pageInput('nested-limit');
        $input['slug'] = 'one/two/three/four/five-' . $this->suffix;

        $this->postWithCsrf('/manager/halaman', $input)->assertRedirect();

        $this->assertSame(0, $this->fixtureDb->table('halaman')->where('slug', $input['slug'])->countAllResults());
    }

    public function testStoreRejectsAReservedSlugFromASoftDeletedPage(): void
    {
        $pageId = $this->createPage('reserved');
        $this->fixtureDb->table('halaman')->where('id', $pageId)->update(['deleted_at' => date('Y-m-d H:i:s')]);
        $input = $this->pageInput('reserved');

        $this->postWithCsrf('/manager/halaman', $input)->assertRedirect();

        $this->assertSame(1, $this->fixtureDb->table('halaman')->where('slug', $input['slug'])->countAllResults());
    }

    public function testStoreRejectsCanonicalUrlsOutsideHttpAndHttps(): void
    {
        $input = $this->pageInput('invalid-canonical');
        $input['canonical_url'] = 'javascript:alert(1)';

        $this->postWithCsrf('/manager/halaman', $input)->assertRedirect();

        $this->assertSame(0, $this->fixtureDb->table('halaman')->where('slug', $input['slug'])->countAllResults());
    }



    public function testEditFormDoesNotExposeLegacyContentType(): void
    {
        $pageId = $this->createPage('edit-inactive');

        $response = $this->get('/manager/halaman/' . $pageId . '/edit');

        $response->assertOK();
        $response->assertDontSee('Jenis Konten');
    }

    public function testUpdateRejectsSlugUsedByAnotherPage(): void
    {
        $pageId = $this->createPage('original');
        $otherPageId = $this->createPage('already-used');
        $otherSlug = 'already-used-' . $this->suffix;
        $input = $this->pageInput('replacement');
        $input['slug'] = $otherSlug;

        $this->postWithCsrf('/manager/halaman/' . $pageId, $input)->assertRedirect();

        $this->assertSame('original-' . $this->suffix, $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRow('slug'));
        $this->assertSame($otherSlug, $this->fixtureDb->table('halaman')->where('id', $otherPageId)->get()->getRow('slug'));
    }


    public function testChangingSlugCreatesDirectPermanentRedirectAndUpdatesOldSources(): void
    {
        $pageId = $this->createPage('redirect-old');
        $this->fixtureDb->table('redirect')->insert([
            'dari_path' => '/historic-' . $this->suffix,
            'ke_path' => '/redirect-old-' . $this->suffix,
            'kode_http' => 301,
        ]);
        $input = $this->pageInput('redirect-new');

        $this->postWithCsrf('/manager/halaman/' . $pageId, $input)->assertRedirectTo('/manager/halaman');

        $redirects = $this->fixtureDb->table('redirect')->where('ke_path', '/redirect-new-' . $this->suffix)->get()->getResultArray();
        $this->assertCount(2, $redirects);
        foreach ($redirects as $redirect) $this->assertSame(301, (int) $redirect['kode_http']);
        $this->assertSame(0, $this->fixtureDb->table('redirect')->where('ke_path', '/redirect-old-' . $this->suffix)->countAllResults());
    }

    public function testChangingSlugRemovesRedirectSourceThatWouldShadowTheNewPage(): void
    {
        $pageId = $this->createPage('collision-old');
        $newPath = '/collision-new-' . $this->suffix;
        $this->fixtureDb->table('redirect')->insert(['dari_path' => $newPath, 'ke_path' => '/other-' . $this->suffix, 'kode_http' => 301]);

        $this->postWithCsrf('/manager/halaman/' . $pageId, $this->pageInput('collision-new'))->assertRedirectTo('/manager/halaman');

        $this->assertSame(0, $this->fixtureDb->table('redirect')->where('dari_path', $newPath)->countAllResults());
        $this->assertSame(1, $this->fixtureDb->table('redirect')->where('dari_path', '/collision-old-' . $this->suffix)->where('ke_path', $newPath)->countAllResults());
    }

    public function testDeletedPageAppearsInDeletedListOnly(): void
    {
        $pageId = $this->createPage('deleted-list');
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/delete')->assertRedirectTo('/manager/halaman');

        $activeList = $this->get('/manager/halaman');
        $activeList->assertDontSee('Halaman Uji ' . $this->suffix);
        $deletedList = $this->get('/manager/halaman?terhapus=1');
        $deletedList->assertSee('Halaman Uji ' . $this->suffix);
        $deletedList->assertSee('Pulihkan sebagai Draft');
    }

    public function testLandingPageCanUseSharedEditorAndMetadataFormButCannotBeDeleted(): void
    {
        $pageId = $this->createPage('landing', 'landing');

        $this->get('/manager/halaman/' . $pageId . '/edit')->assertOK();
        $this->get('/manager/halaman/' . $pageId . '/editor')->assertOK();

        $this->postWithCsrf('/manager/halaman/' . $pageId, $this->pageInput('landing-renamed'))
            ->assertRedirectTo('/manager/halaman');
        $this->assertSame(
            'landing-' . $this->suffix,
            $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRow('slug')
        );

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/editor', [
            'action' => 'add_text',
        ])->assertRedirectTo('/manager/halaman/' . $pageId . '/editor');

        $this->assertSame(1, $this->fixtureDb->table('halaman_blok')
            ->where('halaman_id', $pageId)->where('jenis_blok', 'teks_kaya')->countAllResults());

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/delete')->assertStatus(403);
        $this->assertNull($this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRow('deleted_at'));
    }

    public function testPageUpdateRollsBackWhenAuditInsertFails(): void
    {
        $pageId = $this->createPage('atomic-before');
        $trigger = 'fail_page_audit_' . $this->suffix;
        $this->fixtureDb->query(
            "CREATE TRIGGER `{$trigger}` BEFORE INSERT ON `log_audit` FOR EACH ROW "
            . "SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'forced audit failure'"
        );

        try {
            $this->postWithCsrf('/manager/halaman/' . $pageId, $this->pageInput('atomic-after'))
                ->assertRedirect();

            $page = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
            $this->assertSame('atomic-before-' . $this->suffix, $page['slug']);
            $this->assertSame(0, $this->fixtureDb->table('redirect')
                ->where('dari_path', '/atomic-before-' . $this->suffix)->countAllResults());
        } finally {
            $this->fixtureDb->query("DROP TRIGGER IF EXISTS `{$trigger}`");
            // A failed statement marks CI4's strict transaction status as failed.
            // Reset it after the fault-injection case so later feature tests can
            // start independent transactions on the shared test connection.
            $this->fixtureDb->resetTransStatus();
        }
    }

    public function testYearMasterCreateRollsBackWhenAuditInsertFails(): void
    {
        $trigger = 'fail_master_audit_' . $this->suffix;
        $this->fixtureDb->query(
            "CREATE TRIGGER `{$trigger}` BEFORE INSERT ON `log_audit` FOR EACH ROW "
            . "SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'forced audit failure'"
        );

        try {
            $this->postWithCsrf('/manager/master/tahun', [
                'tahun' => 2199,
                'aktif' => 1,
            ])->assertRedirect();

            $this->assertSame(0, $this->fixtureDb->table('tahun')->where('tahun', 2199)->countAllResults());
        } finally {
            $this->fixtureDb->query("DROP TRIGGER IF EXISTS `{$trigger}`");
            $this->fixtureDb->resetTransStatus();
        }
    }

    public function testSoftDeleteAndRestoreKeepThePageAndWriteAuditEvents(): void
    {
        $pageId = $this->createPage('soft-delete');

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/delete')->assertRedirectTo('/manager/halaman');
        $deleted = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $this->assertNotEmpty($deleted['deleted_at']);
        $this->assertSame('draft', $deleted['status']);
        $publicPath = '/soft-delete-' . $this->suffix;
        $this->get($publicPath)->assertNotFound();

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/restore')->assertRedirectTo('/manager/halaman?terhapus=1');
        $restored = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $this->assertNull($restored['deleted_at']);
        $this->assertSame('draft', $restored['status']);
        $this->get($publicPath)->assertNotFound();

        // Publishing is a separate action after the page has been restored.
        $this->postWithCsrf('/manager/halaman/' . $pageId, $this->pageInput('soft-delete', 'publish'))
            ->assertRedirectTo('/manager/halaman');
        $published = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $this->assertSame('publish', $published['status']);
        $publicPage = $this->get($publicPath);
        $publicPage->assertOK();
        $publicPage->assertSee('Halaman Uji ' . $this->suffix);
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $pageId)->where('aksi', 'hapus')->countAllResults());
        $this->assertSame(1, $this->fixtureDb->table('log_audit')->where('entitas_id', $pageId)->where('aksi', 'pulihkan')->countAllResults());
    }

    public function testRestoreAlwaysReturnsPageAsDraftRegardlessOfSubmittedStatus(): void
    {
        $pageId = $this->createPage('restore-status');
        $this->postWithCsrf('/manager/halaman/' . $pageId . '/delete')->assertRedirectTo('/manager/halaman');

        $this->postWithCsrf('/manager/halaman/' . $pageId . '/restore', ['status' => 'publish'])
            ->assertRedirectTo('/manager/halaman?terhapus=1');

        $row = $this->fixtureDb->table('halaman')->where('id', $pageId)->get()->getRowArray();
        $this->assertNull($row['deleted_at']);
        $this->assertSame('draft', $row['status']);
    }

    private function createObjectType(string $code): int
    {
        $existing = $this->fixtureDb->table('jenis_objek')->where('kode', $code)->get()->getRowArray();
        if ($existing !== null) {
            $id = (int) $existing['id'];
        } else {
            $this->fixtureDb->table('jenis_objek')->insert([
                'kode' => $code,
                'nama' => 'Objek Uji ' . $code,
                'template_render' => 'default',
                'skema_field' => '{}',
                'konfigurasi_default' => '{}',
                'kontainer' => 0,
                'aktif' => 1,
            ]);
            $id = (int) $this->fixtureDb->insertID();
            $this->ownedObjectTypeIds[] = $id;
        }
        $this->objectTypeIds[$code] = $id;
        return $id;
    }

    private function createObject(string $code): int
    {
        $this->fixtureDb->table('objek')->insert([
            'jenis_objek_id' => $this->objectTypeIds[$code],
            'nama' => 'Objek Uji ' . $this->suffix,
            'data' => '{}',
            'aktif' => 1,
        ]);
        $id = (int) $this->fixtureDb->insertID();
        $this->objectIds[] = $id;
        return $id;
    }

    private function createPage(string $slugSuffix, string $regime = 'dinamis'): int
    {
        $this->fixtureDb->table('halaman')->insert([
            'judul' => 'Halaman Uji ' . $this->suffix,
            'slug' => $slugSuffix . '-' . $this->suffix,
            'rezim' => $regime,
            'template' => 'default',
            'status' => 'draft',
        ]);
        $id = (int) $this->fixtureDb->insertID();
        $this->pageIds[] = $id;
        return $id;
    }

    private function pageInput(string $slugSuffix, string $status = 'draft'): array
    {
        return [
            'judul' => 'Halaman Uji ' . $this->suffix,
            'slug' => $slugSuffix . '-' . $this->suffix,
            'status' => $status,
            'ringkasan' => 'Ringkasan pengujian',
            'meta_title' => '',
            'meta_description' => '',
            'meta_keywords' => '',
            'canonical_url' => '',
            'robots' => '',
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
