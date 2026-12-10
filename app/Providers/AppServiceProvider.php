<?php

namespace App\Providers;

use App\Observers\ContentWebhookObserver;
use App\Services\Modules\WebsiteModules;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Website\About\AboutPageService;
use App\Services\Website\About\CoreValueService;
use App\Services\Website\About\GoalService;
use App\Services\Website\About\MissionVisionService;
use App\Services\Website\Configuration\WebsiteSettingsService;
use App\Services\Website\Programs\ProgramService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Laravel\Dusk\DuskServiceProvider;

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
        $this->app->scoped(PaymentGatewayManager::class);

        // Website content services: one instance per request, so data they load
        // (settings, the programme list) is read from the database only once.
        foreach ([
            WebsiteSettingsService::class,
            MissionVisionService::class,
            // GoalService::class,
            // CoreValueService::class,
            // AboutPageService::class,
            ProgramService::class,
        ] as $service) {
            $this->app->scoped($service);
        }

        // dusk testing only for local
        if ($this->app->environment('local')) {
            $this->app->register(DuskServiceProvider::class);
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

        // Content changes notify the tenant's front-end (only when it has a webhook URL).
        foreach (array_keys(ContentWebhookObserver::models()) as $model) {
            $model::observe(ContentWebhookObserver::class);
        }
    }
}
