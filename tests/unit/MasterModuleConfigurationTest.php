<?php

use CodeIgniter\Test\CIUnitTestCase;
use Config\Filters;

/** @internal */
final class MasterModuleConfigurationTest extends CIUnitTestCase
{
    public function testMasterRoutesRequireAuthenticatedAdminGroup(): void
    {
        $routes=file_get_contents(APPPATH.'Config/Routes.php');
        $this->assertStringContainsString("manager/master", $routes);
        $this->assertStringContainsString("group:superadmin,operator", $routes);
    }

    public function testRoleRestrictionsAreEnforcedInController(): void
    {
        $source=file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        foreach (["'menu','submenu','users','activity'", "'beranda'", "isSuperAdmin()", "403"] as $needle) {
            $this->assertStringContainsString($needle,$source);
        }
    }

    public function testMasterCrudAndAuditMutationsShareTransactions(): void
    {
        $source = file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString('new AuditLogger($db)', $source);
        $this->assertStringContainsString('$db->transBegin()', $source);
        $this->assertStringContainsString('$db->transCommit()', $source);
        $this->assertStringContainsString('$db->transRollback()', $source);
    }

    public function testSettingsGroupsPersistValuesAndAuditAtomically(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'private function persistSettings');
        $end = strpos($source, 'private function referencedIntegrationSourceChanges', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $persistence = substr($source, $start, $end - $start);
        foreach (['$db->transBegin()', 'service(\'settings\')->setMany($settings)', 'new AuditLogger($db)', '$db->transCommit()', '$db->transRollback()'] as $needle) {
            $this->assertStringContainsString($needle, $persistence);
        }
        $this->assertStringNotContainsString("->set('Ppid.", $source);
    }

    public function testSettingsWriterSerializesConcurrentWritesAndAlwaysReleasesLock(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'private function persistSettings');
        $end = strpos($source, 'private function referencedIntegrationSourceChanges', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);
        $this->assertStringContainsString("GET_LOCK(?, 10)", $method);
        $this->assertStringContainsString("RELEASE_LOCK(?)", $method);
        $this->assertStringContainsString('$transactionStarted = false;', $method);
        $this->assertLessThan(strpos($method, '$db->transBegin()'), strpos($method, 'try {'));
        $this->assertStringContainsString('finally {', $method);
    }

    public function testSettingsUpsertNormalizesLegacyDuplicateRowsBeforeWriting(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'private function persistSettings');
        $end = strpos($source, 'private function referencedIntegrationSourceChanges', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $method = substr($source, $start, $end - $start);
        $dedupe = strpos($method, 'ORDER BY id DESC FOR UPDATE');
        $upsert = strpos($method, "service('settings')->setMany(\$settings)");
        $this->assertNotFalse($dedupe);
        $this->assertNotFalse($upsert);
        $this->assertLessThan($upsert, $dedupe);
        $this->assertStringContainsString('$duplicateSettingIds[]', $method);
        $this->assertStringContainsString("->whereIn('id', \$duplicateSettingIds)->delete()", $method);
    }

    public function testSuperAdminRemovalUsesRowLocksInsideTheMutationTransaction(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString('FOR UPDATE', $source);
        $this->assertStringContainsString('lockActiveSuperAdminIds($db)', $source);
        $this->assertStringContainsString("WHERE agu.`group` = ?", $source);
        $this->assertStringContainsString("if (in_array(\$id, \$activeSuperAdmins, true) && count(\$activeSuperAdmins) <= 1)", $source);
    }

    public function testLandingHeroExternalTargetsRequireHttpsCaseInsensitively(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("strtolower((string) parse_url(\$slide[\$urlKey], PHP_URL_SCHEME)) !== 'https'", $source);
    }

    public function testIntegrationAllowlistUpdatesProtectReferencedTargetsIncludingArchivedObjects(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("'drive_album_sources' => 'album_foto_drive'", $source);
        $this->assertStringContainsString("'embed_internal_sources' => 'embed_internal'", $source);
        $this->assertStringContainsString('$this->referencedIntegrationSourceChanges($settingKey', $source);
        $this->assertStringContainsString('SELECT id FROM jenis_objek WHERE kode = ? FOR UPDATE', $source);
        $this->assertStringContainsString("->where('jo.kode', \$objectCode)", $source);
        $this->assertStringContainsString("TrustedSourceRegistry::findReferencedSourceChanges", $source);
        $this->assertStringContainsString('Soft-deleted objects are included', $source);
        $this->assertStringContainsString('ORDER BY id DESC LIMIT 1 FOR UPDATE', $source);
        $this->assertStringNotContainsString('$settings->get(\'Ppid.\' . $settingKey)', $source);
        $this->assertStringContainsString('Folder Drive tidak dapat dihapus atau dialihkan', $source);
        $this->assertStringContainsString('Sumber Embed Internal tidak dapat dihapus atau dialihkan', $source);
    }

    public function testTrustedSourceAllowlistAndObjectMutationsShareTypeRowLock(): void
    {
        $master = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $objects = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');

        $persistStart = strpos($master, 'private function persistSettings');
        $persistEnd = strpos($master, 'private function referencedIntegrationSourceChanges', $persistStart);
        $this->assertNotFalse($persistStart);
        $this->assertNotFalse($persistEnd);
        $persist = substr($master, $persistStart, $persistEnd - $persistStart);
        $this->assertStringContainsString('SELECT id FROM jenis_objek WHERE kode = ? FOR UPDATE', $persist);
        $this->assertStringContainsString('$this->referencedIntegrationSourceChanges($settingKey', $persist);
        $this->assertStringContainsString('service(\'settings\')->setMany($settings)', $persist);

        $storeStart = strpos($objects, 'public function store()');
        $storeEnd = strpos($objects, 'public function edit(', $storeStart);
        $store = substr($objects, $storeStart, $storeEnd - $storeStart);
        $this->assertLessThan(strpos($store, '$this->validatedObject()'), strpos($store, '$this->lockObjectTypeRow'));
        $this->assertLessThan(strpos($store, '$db->table(\'objek\')->insert'), strpos($store, '$this->validatedObject()'));

        $updateStart = strpos($objects, 'public function update(int $id)');
        $updateEnd = strpos($objects, 'public function syncAlbum(', $updateStart);
        $update = substr($objects, $updateStart, $updateEnd - $updateStart);
        $this->assertLessThan(strpos($update, '$this->validatedObject('), strpos($update, '$this->lockObjectTypeRow'));
        $this->assertLessThan(strpos($update, '$db->table(\'objek\')->where(\'id\', $id)->update'), strpos($update, '$this->validatedObject('));

        $this->assertStringContainsString('SELECT id, kode, aktif FROM jenis_objek WHERE id = ? FOR UPDATE', $objects);
    }

    public function testMenuAndSubmenuDeletionLockParentPagesAndChildRowsInCanonicalOrder(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'public function delete(string $resource, int $id)');
        $end = strpos($source, 'public function restore(string $resource, int $id)', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $delete = substr($source, $start, $end - $start);

        $menuLock = strpos($delete, 'SELECT id, halaman_id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $pageLock = strpos($delete, 'SELECT id FROM halaman WHERE id = ? FOR UPDATE');
        $childLock = strpos($delete, 'SELECT id FROM sub_menu WHERE menu_id = ? AND deleted_at IS NULL ORDER BY id ASC FOR UPDATE');
        $this->assertNotFalse($menuLock);
        $this->assertNotFalse($pageLock);
        $this->assertNotFalse($childLock);
        $this->assertLessThan($pageLock, $menuLock, 'Menu must be locked before referenced pages.');
        $this->assertLessThan($childLock, $pageLock, 'Referenced pages must be locked before submenu rows.');

        $submenuBranchStart = strpos($delete, "} elseif (\$resource === 'submenu') {");
        $this->assertNotFalse($submenuBranchStart);
        $submenuDelete = substr($delete, $submenuBranchStart);
        $submenuParentLock = strpos($submenuDelete, 'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $submenuPageLock = strpos($submenuDelete, "SELECT id FROM halaman WHERE id = ? AND rezim = 'dinamis' AND deleted_at IS NULL FOR UPDATE");
        $submenuRowLock = strpos($submenuDelete, 'SELECT id FROM sub_menu WHERE id = ? AND menu_id = ? AND halaman_id = ? AND deleted_at IS NULL FOR UPDATE');
        $this->assertNotFalse($submenuParentLock);
        $this->assertNotFalse($submenuPageLock);
        $this->assertNotFalse($submenuRowLock);
        $this->assertLessThan($submenuPageLock, $submenuParentLock, 'Submenu deletion must lock its parent Menu before its target Page.');
        $this->assertLessThan($submenuRowLock, $submenuPageLock, 'Submenu deletion must lock its target Page before its own row.');
    }

    public function testMenuAndSubmenuReferencesAreValidatedAgainstStoredPageRegime(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("pageReferenceExists((int) \$validatedPageId, ['dinamis', 'landing'])", $source);
        $this->assertStringContainsString("pageReferenceExists(\$pageId, ['dinamis'])", $source);
        $this->assertStringContainsString("whereIn('rezim', \$allowedRegimes)", $source);
        $this->assertStringContainsString("where('deleted_at', null)", $source);
        $this->assertStringContainsString('menuReferenceExists($menuId)', $source);
        $this->assertStringContainsString('Sub-menu hanya boleh merujuk halaman dinamis', $source);
    }

    public function testMenuRestoreTracksCascadeOwnershipAndValidatesRetainedReferences(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $schema = file_get_contents(ROOTPATH . 'database/schema.sql');
        $patch = file_get_contents(ROOTPATH . 'database/patches/007_submenu_restore_ownership.sql');
        $this->assertStringContainsString("'deleted_with_menu' => 1", $source);
        $this->assertStringContainsString("'deleted_with_menu' => 0", $source);
        $this->assertStringContainsString("->where('deleted_with_menu', 1)", $source);
        $this->assertStringContainsString('ORDER BY id ASC FOR UPDATE', $source);
        $this->assertStringContainsString('$this->lockNavigationReferences($db, $resource, $row)', $source);
        $this->assertStringContainsString("['dinamis', 'landing'] : ['dinamis']", $source);
        $this->assertStringContainsString('deleted_with_menu TINYINT(1) NOT NULL DEFAULT 0', $schema);
        $this->assertStringContainsString('information_schema.columns', $patch);
        $this->assertStringContainsString('deleted_with_menu', $patch);
        $updateStart = strpos($source, 'public function update(string $resource, int $id)');
        $updateEnd = strpos($source, 'public function delete(string $resource, int $id)', $updateStart);
        $this->assertNotFalse($updateStart);
        $this->assertNotFalse($updateEnd);
        $update = substr($source, $updateStart, $updateEnd - $updateStart);
        $menuRecordLock = strpos($update, 'SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $menuPageLock = strpos($update, '$this->lockNavigationReferences');
        $this->assertNotFalse($menuRecordLock);
        $this->assertNotFalse($menuPageLock);
        $this->assertLessThan(
            $menuPageLock,
            $menuRecordLock,
            'Menu update must lock its own parent row before its target Page.'
        );

        $submenuBranchStart = strpos($update, "} elseif (\$resource === 'submenu') {");
        $this->assertNotFalse($submenuBranchStart);
        $submenuUpdate = substr($update, $submenuBranchStart);
        $submenuReferencesLock = strpos($submenuUpdate, '$this->lockNavigationReferences');
        $submenuRecordLock = strpos($submenuUpdate, 'SELECT id FROM sub_menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $this->assertNotFalse($submenuReferencesLock);
        $this->assertNotFalse($submenuRecordLock);
        $this->assertLessThan(
            $submenuRecordLock,
            $submenuReferencesLock,
            'Sub-menu update must lock parent Menu and target Page before its own row.'
        );
    }

    public function testNavigationMutationsAndPageDeletionSerializeOnReferencedRows(): void
    {
        $master = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $pages = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringContainsString('lockNavigationReferences($db, $resource, $data)', $master);
        $this->assertStringContainsString('SELECT id FROM menu WHERE id = ? AND deleted_at IS NULL FOR UPDATE', $master);
        $this->assertStringContainsString('SELECT id FROM halaman WHERE id = ? AND rezim IN (', $master);
        $this->assertStringContainsString('SELECT id FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE', $pages);
        $this->assertStringContainsString('$menuReferences > 0 || $submenuReferences > 0', $pages);
        $this->assertStringContainsString("->where('deleted_with_menu', 1)", $master);
        $this->assertStringContainsString('ORDER BY id ASC FOR UPDATE', $master);
    }

    public function testIntegrationSyncAuditIsOwnedByAtomicSyncServices(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $sapa = file_get_contents(APPPATH . 'Services/SapaStatisticsSyncService.php');
        $wordpress = file_get_contents(APPPATH . 'Services/WordPressNewsSyncService.php');
        $start = strpos($controller, 'public function syncIntegration');
        $end = strpos($controller, 'public function settings', $start);
        $action = substr($controller, $start, $end - $start);

        $this->assertStringNotContainsString('new AuditLogger()', $action);
        $this->assertStringContainsString('new AuditLogger($db)', $sapa);
        $this->assertStringContainsString('new AuditLogger($db)', $wordpress);
    }

    public function testAuditLoggerDoesNotAcceptOldOrNewValues(): void
    {
        $source=file_get_contents(APPPATH.'Libraries/AuditLogger.php');
        $this->assertStringContainsString("ringkasan", $source);
        $this->assertStringNotContainsString("nilai_lama", $source);
        $this->assertStringNotContainsString("nilai_baru", $source);
        $this->assertStringNotContainsString("isi_lama", $source);
    }

    public function testSettingsUseExistingSettingsLibrary(): void
    {
        $settings=file_get_contents(APPPATH.'Config/Settings.php');
        $schema=file_get_contents(ROOTPATH.'database/schema.sql');
        $this->assertStringContainsString("CodeIgniter\\Settings\\Config\\Settings", $settings);
        $this->assertStringNotContainsString("CREATE TABLE IF NOT EXISTS setting ", $schema);
    }

    public function testUserCreationUsesShieldIdentityLifecycle(): void
    {
        $source=file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("'email' => \$email", $source);
        $this->assertStringContainsString("'password' => \$password", $source);
        $this->assertStringContainsString('$model->save($user)', $source);
        $this->assertStringNotContainsString('addEmailIdentity', $source);
    }

    public function testCrudWhitelistExcludesSettingsAndActivityResources(): void
    {
        $source=file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString("! in_array(\$resource, ['tahun', 'menu', 'submenu', 'users'], true)", $source);
    }

    public function testUserEditFormUsesShieldEntityId(): void
    {
        $source=file_get_contents(APPPATH.'Views/manager/master/form.php');
        $this->assertStringContainsString("\$row->id", $source);
    }

    public function testSuperAdminAreaLinksToImplementedModules(): void
    {
        $source=file_get_contents(APPPATH.'Views/manager/system.php');
        foreach (["manager/master/users", "manager/master/menu", "manager/master/activity", "manager/master/setting/"] as $path) {
            $this->assertStringContainsString($path, $source);
        }
        $this->assertStringNotContainsString("disiapkan untuk pengelolaan", $source);
    }

    public function testDriveSourcesAreManageableByBothRolesButEmbedAllowlistIsSuperAdminOnly(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $layout = file_get_contents(APPPATH . 'Views/manager/layout.php');
        $settings = file_get_contents(APPPATH . 'Views/manager/master/settings.php');
        $this->assertStringContainsString("'integrasi' => ['drive_album_sources','embed_internal_sources']", $controller);
        $this->assertStringContainsString("'landing' => ['landing_hero_background','landing_hero_slides','landing_hero_autoplay']", $controller);
        $this->assertStringContainsString("! in_array(\$group, ['beranda', 'integrasi', 'wp', 'sapa', 'landing'], true)", $controller);
        $this->assertStringContainsString("! in_array(\$group, ['beranda', 'integrasi', 'landing'], true)", $controller);
        $this->assertStringContainsString("'canEditDriveSources' => \$canEditDriveSources", $controller);
        $this->assertStringContainsString("'canEditEmbedSources' => \$isSuperAdmin", $controller);
        $this->assertStringContainsString("if (\$group === 'integrasi' && \$key === 'embed_internal_sources' && ! \$this->isSuperAdmin())", $controller);
        $this->assertStringContainsString("if (\$group === 'integrasi' && ! \$this->isSuperAdmin()", $controller);
        $this->assertStringContainsString('manager/master/setting/integrasi', $layout);
        $this->assertStringContainsString('Sumber Tepercaya', $layout);
        $this->assertStringContainsString('anyone: reader', $settings);
        $this->assertStringContainsString('\$canEditDriveSources', $settings);
        $this->assertStringContainsString('\$canEditEmbedSources', $settings);
        $this->assertStringContainsString('Hanya Super Admin yang dapat mengubah allowlist Embed Internal.', $settings);
    }

    public function testSettingsKeysAndValidationFollowMasterDocument(): void
    {
        $source=file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $view=file_get_contents(APPPATH.'Views/manager/master/settings.php');
        $this->assertStringNotContainsString("'wp_endpoint'", $source);
        $this->assertStringContainsString("isAllowedSettingUrl", $source);
        $this->assertStringContainsString("wp_jumlah_beranda", $source);
        $this->assertStringContainsString("type=" . '"number"', $view);
    }

    public function testGeneralSettingsUrlPolicyRejectsEmbeddedCredentials(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'private function isAllowedSettingUrl');
        $end = strpos($source, 'private function table', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $policy = substr($source, $start, $end - $start);
        $this->assertStringContainsString("! isset(\$parts['user'])", $policy);
        $this->assertStringContainsString("! isset(\$parts['pass'])", $policy);
    }

    public function testWordPressBaseUrlSettingsRejectNonOriginUrlsAndCustomPorts(): void
    {
        $source = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $start = strpos($source, 'if ($key === \'wp_base_url\'');
        $end = strpos($source, 'if ($key === \'sapa_url_sumber\'', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $validation = substr($source, $start, $end - $start);
        foreach (['isset($parts[\'port\'])', 'isset($parts[\'query\'])', 'isset($parts[\'fragment\'])', '! in_array($parts[\'path\'], [\'\', \'/\'], true)'] as $rule) {
            $this->assertStringContainsString($rule, $validation);
        }
    }

    public function testLegacyHomepageSettingsRedirectToSharedPageEditor(): void
    {
        $source = file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString('if ($group === \'beranda\')', $source);
        $this->assertStringContainsString("manager/halaman/' . \$landing['id'] . '/editor", $source);
        $this->assertStringNotContainsString("'beranda' => ['hero_judul'", $source);
        $this->assertStringNotContainsString("landing_slot_order", $source);
    }

    public function testSuperAdminAccountCannotBeLockedOutBySelfService(): void
    {
        $source=file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $this->assertStringContainsString('Akun yang sedang digunakan tidak boleh menghapus dirinya sendiri.', $source);
        $this->assertStringContainsString('Super Admin terakhir tidak boleh dihapus.', $source);
        $this->assertStringContainsString('Super Admin terakhir tidak boleh diturunkan hak aksesnya.', $source);
    }

    public function testActivityLogRetentionCanOnlyPurgeRecordsOlderThanOneYear(): void
    {
        $controller = file_get_contents(APPPATH.'Controllers/Manager/MasterController.php');
        $routes = file_get_contents(APPPATH.'Config/Routes.php');
        $view = file_get_contents(APPPATH.'Views/manager/master/index.php');
        $this->assertStringContainsString("strtotime('-1 year')", $controller);
        $this->assertStringContainsString("where('created_at <', \$cutoff)", $controller);
        $this->assertStringContainsString('purgeActivity', $routes);
        $this->assertStringContainsString('manager/master/activity/purge', $view);
        $this->assertStringContainsString('Hapus Log di Atas 1 Tahun', $view);
    }

    public function testDatabaseUpgradeAllowsMissingDefaultSettingsToBeSeededWithoutLosingExistingRows(): void
    {
        $script = file_get_contents(ROOTPATH . 'scripts/db-upgrade-v3.1.ps1');
        $this->assertStringContainsString('$afterSettings -lt $beforeSettings', $script);
        $this->assertStringNotContainsString('$afterSettings -ne $beforeSettings', $script);
        $this->assertStringContainsString('PpidSettingsSeeder only inserts missing keys.', $script);
        $drivePatch = strpos($script, '004_google_drive_album_snapshot.sql');
        $sapaPatch = strpos($script, '005_sapa_public_reviews_snapshot.sql');
        $folderPatch = strpos($script, '008_drive_sync_log_folder_identity.sql');
        $this->assertNotFalse($drivePatch);
        $this->assertNotFalse($sapaPatch);
        $this->assertNotFalse($folderPatch);
        $this->assertLessThan($folderPatch, $drivePatch);
        $this->assertLessThan($folderPatch, $sapaPatch);
    }

    public function testWordPressImageOverridesUseActiveMediaLibraryAndProtectReferencedFiles(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MasterController.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $media = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/master/settings.php');

        $this->assertStringContainsString('saveWordPressImage', $controller);
        $this->assertStringContainsString("where('jenis', 'lokal')", $controller);
        $this->assertStringContainsString("wp-image/(:num)", $routes);
        $this->assertStringContainsString("where('gambar_path_lokal', '/media/' . " . '$id' . ')', $media);
        $this->assertStringContainsString('Gambar berita WordPress', $view);
        $this->assertStringContainsString('wpPosts', $controller);
    }

    public function testShieldFiltersRemainRegistered(): void
    {
        $filters=new Filters();
        $this->assertArrayHasKey('superadminOnly',$filters->aliases);
    }
}
