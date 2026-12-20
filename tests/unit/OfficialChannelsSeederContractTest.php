<?php

use CodeIgniter\Test\CIUnitTestCase;

/** @internal */
final class OfficialChannelsSeederContractTest extends CIUnitTestCase
{
    public function testOfficialChannelSeederOnlyFillsMissingSettings(): void
    {
        $source = file_get_contents(APPPATH . 'Database/Seeds/PpidOfficialChannelsSeeder.php');

        $this->assertStringContainsString('$current = $settings->get($settingKey);', $source);
        $this->assertStringContainsString('$current === null || (is_string($current) && trim($current) === \'\')', $source);
        $this->assertStringContainsString('$settings->set($settingKey, $value);', $source);
        $this->assertStringContainsString('Preserve every non-empty value already managed in CMA.', $source);
    }
}
