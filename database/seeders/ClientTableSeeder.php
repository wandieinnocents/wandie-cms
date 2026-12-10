<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use App\Models\Client;

class ClientTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        /*
        ------- Faker seeder data ------------
        $faker = Faker::create();
        $clients = [];

        for ($i = 0; $i < 1000; $i++) {
            $clients[] = [
                'client_code' => strtoupper(Str::random(10)),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'other_names' => $faker->name,
                'age' => $faker->numberBetween(18, 90),
                'email' => $faker->unique()->safeEmail,
                'profession' => $faker->jobTitle,
                'phone' => $faker->phoneNumber,
                'country_id' => $faker->numberBetween(1, 250), // Assuming 250 countries
                'address' => $faker->address,
                'website' => $faker->url,
                'client_status' => $faker->randomElement(['active', 'inactive', 'pending']),
                'organization' => $faker->company,
                'client_photo' => '',
                'description' => $faker->text(200),
                'created_by' => $faker->numberBetween(1, 10),
                'updated_by' => $faker->numberBetween(1, 10),
                'created_at' => now(),
                'updated_at' => now()
            ];

            // Insert in batches of 10,000 to improve performance
            if (count($clients) === 300) {
                DB::table('clients')->insert($clients);
                $clients = []; // Reset array
            }
        }

        // Insert remaining records
        if (!empty($clients)) {
            DB::table('clients')->insert($clients);
        }

        */



        //default client seeder
        $clients = [
            [
            'id' => '1', 
            'client_code' => 'CLI-1',
            'first_name' => 'Walkin',
            'last_name' => 'Client',
            'other_names' => '',
            'age' => 30,
            'email' => '',
            'profession' => '',
            'phone' => '',
            'country_id' => 1,
            'address' => '',
            'website' => '',
            'client_status' => 1,
            'organization' => '',
            'client_photo' => null,
            'description' => '',
            ],

        ];

    
        //only insert one company record
        foreach ($clients as $client) {
            Client::firstOrCreate(
            ['client_code' => $client['client_code']], // Condition to check if exists
            [
                'first_name' => $client['first_name'],
                'last_name' => $client['last_name'],
                'other_names' => $client['other_names'],
                'age' => $client['age'],
                'email' => $client['email'],
                'profession' => $client['profession'],
                'phone' => $client['phone'],
                'country_id' => $client['country_id'],
                'address' => $client['address'],
                'website' => $client['website'],
                'client_status' => $client['client_status'],
                'organization' => $client['organization'],
                'client_photo' => $client['client_photo'],
                'description' => $client['description'],
                'created_by' => 1,
                'updated_by' => 1
            ]
            );
        }

    }
}
