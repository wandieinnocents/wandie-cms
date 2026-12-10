<?php

namespace Database\Seeders;

use App\Services\Modules\ModuleCatalog;
use Illuminate\Database\Eloquent\Model;

/**
 * Seeds a freshly provisioned tenant database.
 *
 * Same reference data as DatabaseSeeder, but deliberately WITHOUT
 * CreateAdminUserSeeder (a shared developer account must never exist in
 * client tenants) and without demo suppliers/clients. The tenant's own
 * Super Admin is created by App\Services\Provisioning\TenantProvisioner.
 */
class TenantDatabaseSeeder extends DatabaseSeeder
{
    public function run()
    {
        Model::unguard();

        try {
            // Countries/geography are central (CentralSeeder), not per tenant.
            $this->call([
                PermissionCategoryTableSeeder::class,
                PermissionTableSeeder::class,
                RolesTableSeeder::class,
                StaffPositionsTableSeeder::class,
            ]);

            app(ModuleCatalog::class)->applyDefaults();

            $this->call([
                BranchTableSeeder::class,
                PaymentMethodSeeder::class,
                SizeColorSeeder::class,
            ]);

            $this->seedOrganisationDetails();
        } finally {
            Model::reguard();
        }
    }
}
