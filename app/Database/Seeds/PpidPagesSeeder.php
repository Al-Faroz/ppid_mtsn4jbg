<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PpidPagesSeeder extends Seeder
{
    public function run()
    {
        // Intentionally empty for CMS v3.0.
        //
        // Master CMS v3.0 explicitly separates CMS capability from website
        // content. The former 35-page v2.4 mockup seed is not an approved
        // source for the new website. Page identities and final slugs are
        // incomplete in the approved menu specification, so this seeder
        // must not invent pages, slugs, summaries, or publication states.
        //
        // Dynamic pages are created through Page Management; that workflow
        // atomically creates their initial native Rich Text block.
        // Landing Page is managed by its dedicated module, not this seeder.
    }
}
