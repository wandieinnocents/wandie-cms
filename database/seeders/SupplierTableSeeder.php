<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $suppliers = [
            [
            'id' => '1', 
            'supplier_code' => 'SPL-1',
            'supplier_name' => 'General Supplier',
            'supplier_email' => '',
            'supplier_phone' => '',
            'supplier_city' => '',
            'supplier_address' => '',
            'supplier_country' => 1 ?? '',
            'supplier_organization' => '',
            'supplier_status' => 1,
            'supplier_description' => '',
            'supplier_website_url' => '',
            'supplier_image' => null,
            'created_by' => 1,
            'updated_by' => 1
            ],

        ];

    
        //only insert one company record
        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(
            ['supplier_code' => $supplier['supplier_code']], // Condition to check if exists
            [
                'supplier_name' => $supplier['supplier_name'],
                'supplier_email' => $supplier['supplier_email'],
                'supplier_phone' => $supplier['supplier_phone'],
                'supplier_city' => $supplier['supplier_city'],
                'supplier_address' => $supplier['supplier_address'],
                'supplier_country' => $supplier['supplier_country'],
                'supplier_organization' => $supplier['supplier_organization'],
                'supplier_status' => $supplier['supplier_status'],
                'supplier_description' => $supplier['supplier_description'],
                'supplier_website_url' => $supplier['supplier_website_url'],
                'supplier_image' => $supplier['supplier_image'],
                'created_by' => 1,
                'updated_by' => 1
            ]
            );
        }
    }
}
