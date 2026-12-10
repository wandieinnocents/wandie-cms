<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Seeds the CENTRAL database (wandie_cms_central):
 * shared reference data and the platform administrators.
 *
 *   php artisan db:seed --class=CentralSeeder
 *
 * Platform admins are defined in PlatformAdminSeeder.
 */
class CentralSeeder extends Seeder
{
    public function run()
    {
        // Shared reference data used by every tenant.
        $this->call(CountriesSeeder::class);

        // Platform (super) administrators.
        $this->call(PlatformAdminSeeder::class);
    }
}
