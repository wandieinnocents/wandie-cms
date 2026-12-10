<?php

namespace App\Providers;

use App\Services\Modules\WebsiteModules;
use App\Services\Website\AboutService;
use App\Services\Website\CoreValueService;
use App\Services\Website\GoalService;
use App\Services\Website\MissionVisionService;
use App\Services\Website\ProgrammeService;
use App\Services\Website\WebsiteSettingsService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // scoped, not singleton: both cache tenant data (active modules, gateway credentials)
        // and must never carry it over to another tenant in a queue worker.
        // Scoped instances are also flushed on every tenancy switch (TenancyServiceProvider).
        $this->app->scoped(WebsiteModules::class);
        // Online payment providers (config/payment_gateways.php) and their credentials.
        $this->app->scoped(\App\Services\Payments\PaymentGatewayManager::class);

        // Website content services: one instance per request, so data they load
        // (settings, the programme list) is read from the database only once.
        foreach ([
            WebsiteSettingsService::class,
            MissionVisionService::class,
            // GoalService::class,
            // CoreValueService::class,
            // AboutService::class,
            ProgrammeService::class,
        ] as $service) {
            $this->app->scoped($service);
        }

        //dusk testing only for local
        if ($this->app->environment('local')) {
            $this->app->register(\Laravel\Dusk\DuskServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();
    }
}
