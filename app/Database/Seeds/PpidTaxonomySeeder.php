<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * The old PPID classification taxonomy has been retired.
 * Calendar/document years remain operator-managed in the tahun table.
 */
class PpidTaxonomySeeder extends Seeder
{
    public function run()
    {
        // No category or year records are invented by this seeder.
    }
}
