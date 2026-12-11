<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/admin/dashboard';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();
        $this->registerContentRouteMacro();
        $this->registerRecordRouteMacro();
        $this->registerCmsModuleMacro();

        $this->routes(function () {
            // Platform API, on the central domains only (route names only on the first one).
            foreach (config('tenancy.central_domains') as $index => $domain) {
                Route::domain($domain)
                    ->middleware('api')
                    ->prefix('api/platform/v1')
                    ->name($index === 0 ? 'api.platform.' : "api.platform.alias{$index}.")
                    ->group(base_path('routes/platform_api.php'));
            }

            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        // "throttle:api" runs before the tenant is identified and before the token is
        // checked, so buckets use the host name and the bearer token itself.
        RateLimiter::for('api', function (Request $request) {
            $site = $request->getHost();

            if ($token = $request->bearerToken()) {
                return [
                    // A server-side front-end calls on behalf of all its visitors: a roomier bucket per token,
                    Limit::perMinute((int) config('api.rate_limits.token', 300))->by('token|'.$site.'|'.hash('sha256', $token)),
                    // capped per address so made-up tokens cannot be used to dodge the limit.
                    Limit::perMinute((int) config('api.rate_limits.token_ip', 600))->by('token-ip|'.$request->ip()),
                ];
            }

            return Limit::perMinute((int) config('api.rate_limits.anonymous', 60))->by('ip|'.$site.'|'.$request->ip());
        });
    }

    /**
     * Route::content('blogs', BlogController::class) registers a content module's
     * API routes, named api.v1.blogs.*:
     *   GET    blogs             index    (public)
     *   GET    blogs/{key}       show     (public; slug or id)
     *   POST   blogs             store    (Sanctum token)
     *   PATCH  blogs/{id}        update   (Sanctum token; PUT works too)
     *   DELETE blogs/{id}        destroy  (Sanctum token)
     *   PATCH  blogs/{id}/restore       restore      (Sanctum token)
     *   DELETE blogs/{id}/force-delete  forceDelete  (Sanctum token)
     *   PATCH  blogs/{id}/toggle        toggle       (Sanctum token)
     *   POST   blogs/{id}/duplicate     duplicate    (Sanctum token)
     * GET routes also take ?status=all|inactive|trashed with a token.
     */
    protected function registerContentRouteMacro(): void
    {
        Route::macro('content', function (string $uri, string $controller) {
            $name = str_replace('/', '.', $uri);

            Route::get($uri, [$controller, 'index'])->name($name.'.index');
            Route::get($uri.'/{key}', [$controller, 'show'])->name($name.'.show');

            Route::middleware('auth:sanctum')->group(function () use ($uri, $name, $controller) {
                Route::post($uri, [$controller, 'store'])->name($name.'.store');
                Route::match(['put', 'patch'], $uri.'/{id}', [$controller, 'update'])->whereNumber('id')->name($name.'.update');
                Route::delete($uri.'/{id}', [$controller, 'destroy'])->whereNumber('id')->name($name.'.destroy');
                Route::patch($uri.'/{id}/restore', [$controller, 'restore'])->whereNumber('id')->name($name.'.restore');
                Route::delete($uri.'/{id}/force-delete', [$controller, 'forceDelete'])->whereNumber('id')->name($name.'.force-delete');
                Route::patch($uri.'/{id}/toggle', [$controller, 'toggle'])->whereNumber('id')->name($name.'.toggle');
                Route::post($uri.'/{id}/duplicate', [$controller, 'duplicate'])->whereNumber('id')->name($name.'.duplicate');
            });
        });
    }

    /**
     * Route::records('brands', BrandController::class) registers a back-office
     * module's API routes (all need a token; used inside the /admin group):
     *   GET brands, GET brands/{id}, POST brands, PUT|PATCH brands/{id}, DELETE brands/{id}
     */
    protected function registerRecordRouteMacro(): void
    {
        Route::macro('records', function (string $uri, string $controller) {
            Route::get($uri, [$controller, 'index'])->name($uri.'.index');
            Route::post($uri, [$controller, 'store'])->name($uri.'.store');
            Route::get($uri.'/{id}', [$controller, 'show'])->whereNumber('id')->name($uri.'.show');
            Route::match(['put', 'patch'], $uri.'/{id}', [$controller, 'update'])->whereNumber('id')->name($uri.'.update');
            Route::delete($uri.'/{id}', [$controller, 'destroy'])->whereNumber('id')->name($uri.'.destroy');
            Route::patch($uri.'/{id}/restore', [$controller, 'restore'])->whereNumber('id')->name($uri.'.restore');
            Route::delete($uri.'/{id}/force-delete', [$controller, 'forceDelete'])->whereNumber('id')->name($uri.'.force-delete');
            Route::post($uri.'/{id}/duplicate', [$controller, 'duplicate'])->whereNumber('id')->name($uri.'.duplicate');
        });
    }

    /**
     * Route::cmsModule('blogs', BlogController::class) registers an admin website
     * module (routes/cms.php): the resource routes plus
     *   GET blogs/trash, PATCH blogs/{id}/restore, DELETE blogs/{id}/force-delete,
     *   PATCH blogs/{id}/toggle, POST blogs/{id}/duplicate.
     * idParameter: true names the resource parameter {id} instead of the singular.
     */
    protected function registerCmsModuleMacro(): void
    {
        Route::macro('cmsModule', function (string $uri, string $controller, bool $idParameter = false) {
            Route::get($uri.'/trash', [$controller, 'trash'])->name($uri.'.trash');
            Route::patch($uri.'/{id}/restore', [$controller, 'restore'])->name($uri.'.restore');
            Route::delete($uri.'/{id}/force-delete', [$controller, 'forceDelete'])->name($uri.'.force-delete');
            Route::patch($uri.'/{id}/toggle', [$controller, 'toggle'])->name($uri.'.toggle');
            Route::post($uri.'/{id}/duplicate', [$controller, 'duplicate'])->name($uri.'.duplicate');

            $resource = Route::resource($uri, $controller);
            if ($idParameter) {
                $resource->parameters([$uri => 'id']);
            }
        });
    }
}
