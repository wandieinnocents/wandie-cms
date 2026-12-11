<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // Platform maintenance (needs the scheduler cron: * * * * * php artisan schedule:run).
        $schedule->command('tenants:backup --all')->dailyAt('02:00')->withoutOverlapping()->onOneServer();
        $schedule->command('tenants:usage')->hourly()->withoutOverlapping();
        $schedule->command('tenants:api-tokens')->dailyAt('08:00')->withoutOverlapping()->onOneServer();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
