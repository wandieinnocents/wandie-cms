<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GeographyController;
use App\Http\Controllers\Admin\TenantController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Central (platform) Web Routes
|--------------------------------------------------------------------------
|
| Served ONLY on the central domains (CENTRAL_DOMAINS, e.g. wandiecms.test).
| This is the platform console used to create and manage tenants.
| Tenant sites, their /admin back office and /login are in routes/tenant.php.
|
| Routes are registered once per central domain; only the first domain gets
| route names (route() then always points at the primary central domain).
|
*/

foreach (config('tenancy.central_domains') as $index => $domain) {
    Route::domain($domain)
        ->name($index === 0 ? 'platform.' : "platform.alias{$index}.")
        ->group(function () {
            Route::get('/', [DashboardController::class, 'landing'])->name('home');

            Route::middleware('guest:platform')->group(function () {
                Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
                Route::post('/login', [LoginController::class, 'login'])
                    ->middleware('throttle:5,1')
                    ->name('login.attempt');
            });

            Route::post('/logout', [LoginController::class, 'logout'])
                ->middleware('auth:platform')
                ->name('logout');

            Route::prefix('admin')->middleware('auth:platform')->group(function () {
                Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

                Route::resource('tenants', TenantController::class)
                    ->only(['index', 'create', 'store', 'show', 'destroy']);
                Route::post('tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->name('tenants.suspend');
                Route::post('tenants/{tenant}/activate', [TenantController::class, 'activate'])->name('tenants.activate');

                // Shared geography (central DB): countries, districts > counties > sub-counties > parishes > villages.
                Route::prefix('geography/{type}')
                    ->where(['type' => implode('|', array_keys(GeographyController::TYPES)), 'id' => '[0-9]+'])
                    ->name('geography.')
                    ->controller(GeographyController::class)
                    ->group(function () {
                        Route::get('/', 'index')->name('index');
                        Route::get('/create', 'create')->name('create');
                        Route::post('/', 'store')->name('store');
                        Route::get('/{id}/edit', 'edit')->name('edit');
                        Route::put('/{id}', 'update')->name('update');
                        Route::delete('/{id}', 'destroy')->name('destroy');
                    });
            });
        });
}
