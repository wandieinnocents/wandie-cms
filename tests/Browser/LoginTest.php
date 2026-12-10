<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;
use App\Models\User;

class LoginTest extends DuskTestCase
{
   
    use DatabaseMigrations;

    //test user can login
    public function test_user_can_login()
    {
        // Create a test user
        // Use known credentials for the test user
        $user = User::factory()->create([
            'email' => 'wandieinnocent2@gmail.com',
            'password' => bcrypt('Wanran22#'),
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/login')
                    ->type('email', 'wandieinnocent2@gmail.com')
                    ->type('password', 'Wanran22#')
                    ->press('Login')
                    ->assertPathIs('/dashboard')
                    ->assertSee('WANDIE-BI'); 
        });
    }
}
