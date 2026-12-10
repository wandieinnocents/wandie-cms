<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
  
      //Creating the user
    $user = User::withTrashed()->firstOrNew(['email' => 'wandieinnocent2@gmail.com']);
    $isNew = ! $user->exists;

    $user->fill([
        'first_name' => 'Engineer',
        'last_name' => 'Wandie',
        'username' => 'engineer',
        'phone' => '0706382817',
        'staff_position_id' => 1,
        'photo' => 'placeholder.png',
        'password' => Hash::make('Wanran22#'),
    ]);

    if ($isNew) {
        $user->pin = User::generateUniquePin();
    }

    $user->save();

    if (method_exists($user, 'trashed') && $user->trashed()) {
        $user->restore();
    }


        $user->syncRoles(['Super Admin']);
    }
}
