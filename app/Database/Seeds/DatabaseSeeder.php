<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('PpidRegistrySeeder');
        $this->call('PpidEmbedHtmlObjectsSeeder');
        $this->call('PpidTaxonomySeeder');
        $this->call('PpidAdminSeeder');
        $this->call('PpidSettingsSeeder');
        $this->call('PpidOfficialChannelsSeeder');
        $this->call('PpidOrganizationSeeder');
        $this->call('PpidPagesSeeder');
        $this->call('PpidNavigationSeeder');
    }
}
