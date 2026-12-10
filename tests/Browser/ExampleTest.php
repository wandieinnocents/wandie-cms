<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseMigrations;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class ExampleTest extends DuskTestCase
{
    /**
     * A basic browser test example.
     */
    public function testBasicExample(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->logout()
                    ->visit('http://business_monitor_herd.test/login')
                    ->assertSee('LOGIN')
                    ->pause(5000); 
        
        });
    }
}
