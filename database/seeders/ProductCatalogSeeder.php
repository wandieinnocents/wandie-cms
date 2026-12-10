<?php

namespace Database\Seeders;

use App\Services\Website\WebsiteDemoDataSeeder;
use Illuminate\Database\Seeder;

/**
 * Seeds only the product catalogue. The products themselves are defined in
 * App\Services\Website\DemoContent\ProductsContent and written by WebsiteDemoDataSeeder,
 * the same as `php artisan website:seed-demo --only=products`.
 *
 *     php artisan db:seed --class=ProductCatalogSeeder
 */
class ProductCatalogSeeder extends Seeder
{
    public function run(WebsiteDemoDataSeeder $seeder): void
    {
        $stats = $seeder->seedModule('products');

        $this->command?->info(sprintf('Product catalogue: %d created, %d updated, %d unchanged.', $stats['created'], $stats['updated'], $stats['unchanged']));
    }
}
