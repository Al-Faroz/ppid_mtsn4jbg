<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class HalamanModuleContractTest extends CIUnitTestCase
{
    public function testRichTextEditorUsesRangeBasedFormattingWithoutDeprecatedExecCommand(): void
    {
        $view = file_get_contents(APPPATH . 'Views/manager/halaman/editor.php');
        $this->assertStringContainsString('document.createRange()', $view);
        $this->assertStringContainsString('range.extractContents()', $view);
        $this->assertStringContainsString('data-command="align"', $view);
        $this->assertStringContainsString('data-command="separator"', $view);
        $this->assertStringContainsString('data-command="indent"', $view);
        $this->assertStringContainsString('function indentBlock(direction)', $view);
        $this->assertStringContainsString('nested.appendChild(node)', $view);
        $this->assertStringContainsString('parentItem.after(node)', $view);
        $this->assertStringContainsString('ppid-indent-3', $view);
        $this->assertStringContainsString('mailto:|\\/(?!\\/)|#', $view);
        $this->assertStringNotContainsString('document.execCommand', $view);
        $this->assertStringContainsString('p[align|class]', file_get_contents(APPPATH . 'Services/PageBlockService.php'));
        $this->assertStringContainsString('array_intersect($classes, [\'ppid-indent-1\'', file_get_contents(APPPATH . 'Services/PageBlockService.php'));
        $this->assertStringContainsString("getData('text/plain')", $view);
        $this->assertStringContainsString("const lines=plainText.split('\\n');", $view);
        $this->assertStringContainsString("editor.addEventListener('paste'", $view);
        $this->assertStringContainsString("editor.addEventListener('drop'", $view);
        $this->assertStringContainsString('function closestBlock(node)', $view);
        $this->assertStringContainsString('blockTags=[\'P\',\'H1\',\'H2\',\'H3\',\'H4\',\'H5\',\'H6\',\'BLOCKQUOTE\',\'LI\']', $view);
        $this->assertStringContainsString("if(node.tagName==='LI')", $view);
        $this->assertStringNotContainsString('Daftar hanya dapat dibuat dari satu blok teks.', $view);
        $this->assertStringContainsString('range.insertNode(fragment)', $view);
        $this->assertStringContainsString("node.tagName==='BR'", $view);
        $this->assertStringContainsString('function flushLine()', $view);
    }

    public function testMediaLibraryManagementIsRoleProtectedAndImageDeliveryIsPublic(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertStringContainsString("'media/(:num)'", $routes);
        $this->assertStringContainsString("'manager/media'", $routes);
        $this->assertStringContainsString("'(:num)/restore'", $routes);
        $this->assertStringContainsString("group:superadmin,operator", $routes);

        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $this->assertStringContainsString('MAX_UPLOAD_BYTES = 5242880', $controller);
        $this->assertStringContainsString('getimagesize(', $controller);
        $this->assertStringContainsString('X-Content-Type-Options', $controller);
        $this->assertStringContainsString('halaman_blok_media', $controller);
    }

    public function testMediaLibraryAndEditorPickerProvideSearchAndPagination(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/MediaController.php');
        $editorController = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $editor = file_get_contents(APPPATH . 'Views/manager/halaman/editor.php');
        $mediaView = file_get_contents(APPPATH . 'Views/manager/media/index.php');
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');

        $this->assertStringContainsString('public function search(): ResponseInterface', $controller);
        $this->assertStringContainsString("'has_more' => \$hasMore", $controller);
        $this->assertStringContainsString('->limit($perPage + 1', $controller);
        $this->assertStringNotContainsString("->limit(60)", $editorController);
        $this->assertStringContainsString('media-picker-search', $editor);
        $this->assertStringContainsString('loadMediaPicker', $editor);
        $this->assertStringContainsString('Cari gambar tersimpan', $editor);
        $this->assertStringContainsString('Unggah dan sisipkan', $editor);
        $this->assertStringContainsString('name="q"', $mediaView);
        $this->assertStringContainsString("'Manager\\\\MediaController::search'", $routes);
    }

    public function testMockupPagesAreExcludedFromSearchIndexing(): void
    {
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $this->assertStringContainsString("!empty(\$preview) || !empty(\$page['is_mockup'])", $layout);
        $this->assertStringContainsString("\$seoRobots = \$isNoIndex ? 'noindex,nofollow'", $layout);
        $this->assertStringContainsString('name="robots" content="<?= esc($seoRobots,', $layout);
    }

    public function testPagesContainingMockupObjectsAreExcludedFromSearchIndexing(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $layout = file_get_contents(APPPATH . 'Views/public/layout.php');
        $this->assertStringContainsString("! empty(\$block['object']['is_mockup'])", $renderer);
        $this->assertStringContainsString("!empty(\$page['has_mockup_content'])", $layout);
    }

    public function testPageRoutesAreRestrictedToAuthenticatedAdminRoles(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        $this->assertStringContainsString("manager/halaman", $routes);
        $this->assertStringContainsString("group:superadmin,operator", $routes);
        $this->assertStringContainsString("HalamanController::restore", $routes);
    }

    public function testPageEditorBlockListQualifiesColumnsAfterJoiningObjects(): void
    {
        $service = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $start = strpos($service, 'public function listForPage');
        $end = strpos($service, 'public function createRichText', $start);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);
        $query = substr($service, $start, $end - $start);
        $this->assertStringContainsString("->where('halaman_blok.halaman_id', \$pageId)", $query);
        $this->assertStringContainsString("->orderBy('halaman_blok.id', 'ASC')", $query);
        $this->assertStringContainsString("->orderBy('halaman_blok.urutan', 'ASC')", $query);
    }

    public function testPageMetadataAndPublicationLockActivePageRowsInsideTransactions(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringContainsString(
            'SELECT id, slug, rezim, template FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
            $controller
        );
        $this->assertStringContainsString(
            'SELECT id, status, is_mockup FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE',
            $controller
        );
        $this->assertStringContainsString(
            'SELECT id FROM halaman WHERE id = ? AND deleted_at IS NOT NULL FOR UPDATE',
            $controller
        );
        $publicationLock = strpos($controller, 'SELECT id, status, is_mockup FROM halaman WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
        $publicationStatusCheck = strpos($controller, "if (\$lockedPage['status'] === \$status");
        $this->assertNotFalse($publicationLock);
        $this->assertNotFalse($publicationStatusCheck);
        $this->assertLessThan($publicationStatusCheck, $publicationLock, 'Publication state must be rechecked only after the active page row is locked.');
        $this->assertStringContainsString("->where('id', \$id)->where('deleted_at', null)->update([", $controller);
    }

    public function testPageModuleUsesRegistryAndAuditLogger(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringContainsString('PageBlockService', $controller);
        $this->assertStringNotContainsString('jenis_konten', $controller);
        $this->assertStringNotContainsString('jenis_konten_id', $controller);
        $this->assertStringContainsString('new AuditLogger($db)', $controller);
        $this->assertStringContainsString('$db->transBegin()', $controller);
        $this->assertStringContainsString('$db->transCommit()', $controller);
        $this->assertStringContainsString("'halaman'", $controller);
    }

    public function testSlugChangesCreate301RedirectsAndPreventChains(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringContainsString("'kode_http' => 301", $controller);
        $this->assertStringContainsString("where('ke_path', \$oldPath)->update", $controller);
        $this->assertStringContainsString("where('dari_path', \$newPath)->delete", $controller);
    }

    public function testLandingPageUsesSharedEditorButRemainsProtectedFromDeletion(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $service = file_get_contents(APPPATH . 'Services/PageBlockService.php');
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');

        $this->assertStringContainsString('public function editor(int $id)', $controller);
        $this->assertStringContainsString('public function saveEditor(int $id)', $controller);
        $this->assertStringNotContainsString("where('id', \$id)->where('rezim', 'dinamis')", $controller);
        $this->assertStringContainsString("Halaman Beranda tidak dapat dihapus", $controller);
        $this->assertStringContainsString("private function assertEditablePage(int \$pageId): void", $service);
        $this->assertStringNotContainsString("where('rezim', 'dinamis')", $service);
        $this->assertStringNotContainsString("where('id', \$id)->where('rezim', 'dinamis')", $renderer);
    }

    public function testLandingPageUsesSharedPublicRendererWithoutDirectIntegrationCalls(): void
    {
        $home = file_get_contents(APPPATH . 'Controllers/Home.php');

        $this->assertStringContainsString('$renderer->renderPage($landing)', $home);
        $this->assertStringContainsString('findLandingPage()', $home);
        $this->assertStringNotContainsString('SapaStatisticsSyncService', $home);
        $this->assertStringNotContainsString('WordPressNewsSyncService', $home);
        $this->assertStringNotContainsString('landing_slot_order', $home);
    }

    public function testPageModuleDoesNotImplementObjectOrItemCrud(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringNotContainsString("table('objek')", $controller);
        $this->assertStringNotContainsString("table('item_konten')", $controller);
    }


    public function testPageEditorAllowsObjectsWithoutContentTypeRestrictions(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/HalamanController.php');
        $this->assertStringNotContainsString('referencesFitContentType', $controller);
        $this->assertStringContainsString('public function editor(int $id)', $controller);
        $this->assertStringContainsString('public function saveEditor(int $id)', $controller);
        $this->assertStringContainsString("whereIn('jo.kode'", $controller);
    }

    public function testPieChartUsesDistinctColorsForEachDataSegment(): void
    {
        $chart = file_get_contents(APPPATH . 'Views/public/objects/grafik.php');
        $this->assertStringContainsString('$pieColors =', $chart);
        $this->assertStringContainsString('$pieColors[$index % count($pieColors)]', $chart);
        $this->assertStringContainsString('class="chart-legend"', $chart);
    }

    public function testCalendarRendererHonorsMonthAndAgendaModesWithMobileFallback(): void
    {
        $calendar = file_get_contents(APPPATH . 'Views/public/objects/kalender.php');
        $this->assertStringContainsString("['config']['mode'] ?? 'agenda'", $calendar);
        $this->assertStringContainsString('calendar-month-view', $calendar);
        $this->assertStringContainsString('calendar-agenda-fallback', $calendar);
        $this->assertStringContainsString('calendar-grid', $calendar);
    }

    public function testBarAndLineChartsRenderNegativeValuesOnAZeroCenteredScale(): void
    {
        $chart = file_get_contents(APPPATH . 'Views/public/objects/grafik.php');
        $this->assertStringContainsString('$scaledValues = array_map(static fn ($value): float => (float) $value / $absoluteMax, $values);', $chart);
        $this->assertStringContainsString('$minValue = $scaledValues === [] ? 0.0 : min(array_merge([0.0], $scaledValues));', $chart);
        $this->assertStringContainsString('$maxValue = $scaledValues === [] ? 1.0 : max(array_merge([0.0], $scaledValues));', $chart);
        $this->assertStringContainsString('$zeroY = 20 + ($maxValue / $valueRange * 180);', $chart);
        $this->assertStringContainsString('$barLeft = $barValue < 0 ? 400 - $barWidth : 400;', $chart);
        $this->assertStringContainsString('<rect x="<?= esc((string) $barLeft', $chart);
        $this->assertStringNotContainsString('style=', $chart);
    }


    public function testObjectUsageSeparatesActiveUsageFromAllRetainedReferences(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $this->assertStringContainsString("->where('objek_id', \$id)->where('aktif', 1)->where('deleted_at', null)", $controller);
        $this->assertSame(1, substr_count($controller, "->where('objek_id', \$id)->where('aktif', 1)->where('deleted_at', null)"));

        preg_match('/private function pageReferenceCount\\(int \\$id\\): int\\s*\\{(.*?)\\n    \\}/s', $controller, $referenceMethod);
        $this->assertNotEmpty($referenceMethod, 'Deletion reference counter must remain a separate method.');
        $this->assertStringContainsString("->where('objek_id', \$id)", $referenceMethod[1]);
        $this->assertStringNotContainsString("->where('deleted_at', null)", $referenceMethod[1]);
        $this->assertStringNotContainsString("->where('aktif', 1)", $referenceMethod[1]);
    }


    public function testDatatableRendererChecksAttachmentLinkStatusBeforeShowingAvailability(): void
    {
        $renderer = file_get_contents(APPPATH . 'Services/PageRendererService.php');
        $view = file_get_contents(APPPATH . 'Views/public/objects/datatable.php');

        $this->assertStringContainsString("f.status_link AS file_status", $renderer);
        $this->assertStringContainsString("f.deleted_at IS NULL", $renderer);
        $this->assertStringContainsString("!empty(\$item['file_verified'])", $view);
        $this->assertStringContainsString("(string) \$item['file_status'] === 'ok'", $view);
        $this->assertStringContainsString('Dokumen tidak tersedia', $view);
    }


    public function testDatatableDocumentProfileUsesGoogleDriveLinksInsteadOfMediaLibraryFiles(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ItemKontenController.php');
        $form = file_get_contents(APPPATH . 'Views/manager/item_konten/form.php');
        $this->assertStringContainsString("['drive.google.com', 'docs.google.com']", $controller);
        $this->assertStringContainsString('Tautan Google Drive wajib diisi sebelum dokumen diterbitkan.', $controller);
        $this->assertStringNotContainsString('file_id', $controller);
        $this->assertStringNotContainsString('file_id', $form);
    }



    public function testObjectEditImpactIncludesInactiveRetainedPageBlockReferences(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $view = file_get_contents(APPPATH . 'Views/manager/objek/form.php');

        $this->assertStringContainsString("'referenceCount' => \$this->pageReferenceCount(\$id)", $controller);
        $this->assertStringContainsString("->select('halaman_id, aktif, deleted_at')", $controller);
        $this->assertStringContainsString('$page[\'blok_nonaktif\'] =', $controller);
        $this->assertStringContainsString("where('deleted_at', null)", $controller);
        $this->assertStringContainsString('$referenceCount > 0', $view);
        $this->assertStringContainsString('blok nonaktif', $view);
        $this->assertStringContainsString('blok terhapus', $view);
        $this->assertStringContainsString('Perubahan isi/konfigurasi akan memengaruhi seluruh referensi', $view);
    }

    public function testObjectDeletionProtectsInactiveButRetainedPageBlockReferences(): void
    {
        $controller = file_get_contents(APPPATH . 'Controllers/Manager/ObjekController.php');
        $this->assertStringContainsString('$referenceCount = $this->pageReferenceCount($id);', $controller);
        $this->assertStringContainsString('if ($referenceCount > 0 || $itemUsageCount > 0)', $controller);
        $matched = preg_match('/private function pageReferenceCount\\(int \\$id\\): int\\s*\\{(.*?)\\n    \\}/s', $controller, $method);
        $this->assertSame(1, $matched, 'Metode pageReferenceCount harus tersedia.');
        $this->assertStringContainsString("->where('objek_id', \$id)", $method[1]);
        $this->assertStringNotContainsString("->where('deleted_at', null)", $method[1]);
        $this->assertStringNotContainsString("->where('aktif', 1)", $method[1]);
    }

    public function testManagerItemListExposesGoogleDriveDocumentLinks(): void
    {
        $view = file_get_contents(APPPATH . 'Views/manager/item_konten/index.php');
        $form = file_get_contents(APPPATH . 'Views/manager/item_konten/form.php');

        $this->assertStringContainsString('tautan', $view);
        $this->assertStringContainsString('tautan', $form);
        $this->assertStringContainsString('drive.google.com', $form);
        $this->assertStringContainsString('docs.google.com', $form);
        $this->assertStringNotContainsString('file_status', $view);
    }

    public function testObjectLibraryExposesFiltersForAllSevenSupportedTypes(): void
    {
        $view = file_get_contents(APPPATH . 'Views/manager/objek/index.php');
        foreach ([
            'tombol_cta' => 'Button CTA',
            'datatable' => 'Datatable',
            'grafik' => 'Grafik',
            'statistik' => 'Statistik',
            'kalender' => 'Kalender',
            'album_foto_drive' => 'Album Foto Drive',
            'embed_internal' => 'Embed Internal',
        ] as $code => $label) {
            $this->assertStringContainsString("'" . $code . "'=>'" . $label . "'", $view);
        }
    }

}
