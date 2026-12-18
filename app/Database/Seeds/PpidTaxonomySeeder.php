<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Taxonomy seeder intentionally performs no writes.
 *
 * The project owner confirmed that the four PPID classification categories
 * (Berkala, Serta Merta, Setiap Saat, Dikecualikan) are not required.
 * The legacy kategori_data table remains for schema compatibility only;
 * no built-in categories or static years are inserted.
 */
class PpidTaxonomySeeder extends Seeder
{
    public function run()
    {
        // Intentionally empty. Do not seed default categories or years.
    }
}
