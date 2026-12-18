<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class TaxonomySeederContractTest extends CIUnitTestCase
{
    public function testTaxonomySeederDoesNotCreateDefaultPpidCategoriesOrYears(): void
    {
        $source = file_get_contents(APPPATH . 'Database/Seeds/PpidTaxonomySeeder.php');

        $this->assertStringNotContainsString("table('kategori_data')", $source);
        $this->assertStringNotContainsString("table('tahun')", $source);
        $this->assertStringNotContainsString('$categories', $source);
    }
}
