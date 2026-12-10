<?php

namespace Database\Seeders;

use App\Models\WebsiteSetting;
use App\Services\Modules\ModuleCatalog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seeders mass-assign ids / audit columns on models that may not list them as fillable.
        Model::unguard();

        try {
            $this->call([
                CountriesSeeder::class,
                PermissionCategoryTableSeeder::class,
                PermissionTableSeeder::class,
                RolesTableSeeder::class,
                StaffPositionsTableSeeder::class,
            ]);

            app(ModuleCatalog::class)->applyDefaults();

            $this->call([
                CreateAdminUserSeeder::class,
                BranchTableSeeder::class,
                PaymentMethodSeeder::class,
            ]);

            $this->seedOrganisationDetails();

            $this->call([
                SupplierTableSeeder::class,
                ClientTableSeeder::class,
                SizeColorSeeder::class,
            ]);
        } finally {
            Model::reguard();
        }
    }

    /**
     * Starting organisation details: name in Website Settings, email in Contact Information. Existing values are left alone.
     */
    protected function seedOrganisationDetails(): void
    {
        $defaults = [
            'general' => ['site_name' => config('app.name')],
            'contact' => ['company_email' => config('mail.from.address')],
        ];

        foreach ($defaults as $group => $values) {
            $existing = WebsiteSetting::group($group);
            WebsiteSetting::saveGroup($group, array_filter(
                $values,
                fn ($value, $key) => empty($existing[$key]) && ! empty($value),
                ARRAY_FILTER_USE_BOTH
            ));
        }
    }
}
