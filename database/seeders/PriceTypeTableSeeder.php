<?php

namespace Database\Seeders;

use App\Models\PriceType;
use Illuminate\Database\Seeder;

class PriceTypeTableSeeder extends Seeder
{
    public function run(): void
    {
        $priceTypes = [
            ['name' => 'Retail'],
            ['name' => 'Wholesale'],
        ];

        foreach ($priceTypes as $priceType) {
            PriceType::updateOrCreate(
                ['name' => $priceType['name']],
                [
                    'status' => 1,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]
            );
        }
    }
}
