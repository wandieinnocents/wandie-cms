<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Branch;

class BranchTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $branches = [
            ['id' => '1', 'branch_code' => 'BC-1', 'branch_name' => 'Main Branch','branch_address' => '' ,'branch_status' => '1'],
        ];
        
        foreach ($branches as $branch) {
            Branch::firstOrCreate(
                ['branch_code' => $branch['branch_code']], // Condition to check if exists
                [
                    'branch_name' => $branch['branch_name'],
                    'branch_address' => $branch['branch_address'],
                    'branch_status' => $branch['branch_status'],
                    'created_by' => 1,
                    'updated_by' => 1
                ]
            );
        }


    }
}
