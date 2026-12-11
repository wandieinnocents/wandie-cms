<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GeographyController;
use App\Http\Controllers\Admin\SignupController;
use App\Http\Controllers\Admin\SignupReviewController;
use App\Http\Controllers\Admin\TenantApiAccessController;
use App\Http\Controllers\Admin\TenantBackupController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\TenantDomainController;
use App\Http\Controllers\Admin\TenantSettingsController;
use App\Http\Controllers\Admin\TenantSupportController;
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

            // Self-service sign-up (SIGNUP_ENABLED=true) and the on-demand TLS check for Caddy.
            Route::get('/signup', [SignupController::class, 'create'])->name('signup');
            Route::post('/signup', [SignupController::class, 'store'])->middleware('throttle:3,10')->name('signup.store');
            Route::get('/signup/done', [SignupController::class, 'done'])->name('signup.done');
            Route::get('/signup/check', [SignupController::class, 'check'])->middleware('throttle:30,1')->name('signup.check');
            Route::get('/tls/ask', [TenantDomainController::class, 'tlsAsk'])->name('tls.ask');

            Route::post('/logout', [LoginController::class, 'logout'])
                ->middleware('auth:platform')
                ->name('logout');

            Route::prefix('admin')->middleware(['auth:platform', 'platform.audit:console'])->group(function () {
                Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

                // Self-service sign-ups wait here for approval before their site is created.
                Route::get('signups', [SignupReviewController::class, 'index'])->name('signups.index');
                Route::post('signups/{signup}/approve', [SignupReviewController::class, 'approve'])->whereNumber('signup')->name('signups.approve');
                Route::post('signups/{signup}/reject', [SignupReviewController::class, 'reject'])->whereNumber('signup')->name('signups.reject');

                Route::resource('tenants', TenantController::class)
                    ->only(['index', 'create', 'store', 'show', 'destroy']);
                Route::post('tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->name('tenants.suspend');
                Route::post('tenants/{tenant}/activate', [TenantController::class, 'activate'])->name('tenants.activate');
                Route::put('tenants/{tenant}/settings', [TenantSettingsController::class, 'update'])->name('tenants.settings');
                Route::post('tenants/{tenant}/webhook/test', [TenantSettingsController::class, 'testWebhook'])->name('tenants.webhook.test');
                Route::post('tenants/{tenant}/webhook/rotate', [TenantSettingsController::class, 'rotateSecret'])->name('tenants.webhook.rotate');
                Route::post('tenants/{tenant}/domains', [TenantDomainController::class, 'store'])->name('tenants.domains.store');
                Route::post('tenants/{tenant}/domains/{domain}/verify', [TenantDomainController::class, 'verify'])->where('domain', '[A-Za-z0-9.\-]+')->name('tenants.domains.verify');
                Route::delete('tenants/{tenant}/domains/{domain}', [TenantDomainController::class, 'destroy'])->where('domain', '[A-Za-z0-9.\-]+')->name('tenants.domains.destroy');
                Route::post('tenants/{tenant}/api-tokens', [TenantApiAccessController::class, 'store'])->name('tenants.api_tokens.store');
                Route::delete('tenants/{tenant}/api-tokens/{token}', [TenantApiAccessController::class, 'destroy'])->whereNumber('token')->name('tenants.api_tokens.destroy');
                Route::post('tenants/{tenant}/reset-password', [TenantSupportController::class, 'resetPassword'])->name('tenants.reset_password');
                Route::post('tenants/{tenant}/impersonate', [TenantSupportController::class, 'impersonate'])->name('tenants.impersonate');
                Route::post('tenants/{tenant}/backups', [TenantBackupController::class, 'store'])->name('tenants.backups.store');
                Route::get('tenants/{tenant}/backups/{backup}', [TenantBackupController::class, 'download'])->where('backup', '\d{8}-\d{6}\.zip')->name('tenants.backups.download');
                Route::post('tenants/{tenant}/backups/{backup}/restore', [TenantBackupController::class, 'restore'])->where('backup', '\d{8}-\d{6}\.zip')->name('tenants.backups.restore');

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
