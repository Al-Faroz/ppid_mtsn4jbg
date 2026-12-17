<?php

namespace Tests\Unit;

use App\Libraries\PageContentTypePolicy;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PageContentTypePolicyTest extends CIUnitTestCase
{
    public function testAllowsReferencesWhoseObjectCodesAreInRegistry(): void
    {
        $this->assertTrue(PageContentTypePolicy::allows(
            ['teks_kaya', 'galeri'],
            ['teks_kaya', 'galeri'],
        ));
    }

    public function testRejectsATypeThatWouldInvalidateAnExistingReference(): void
    {
        $this->assertFalse(PageContentTypePolicy::allows(
            ['teks_kaya'],
            ['teks_kaya', 'galeri'],
        ));
    }

    public function testAllowsTypeChangeWhenPageHasNoObjectReferences(): void
    {
        $this->assertTrue(PageContentTypePolicy::allows(['teks_kaya'], []));
    }

    public function testRejectsMalformedReferenceCodes(): void
    {
        $this->assertFalse(PageContentTypePolicy::allows(['teks_kaya'], [null]));
    }
}
