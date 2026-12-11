<?php

use App\Http\Controllers\Api\Platform\ActivityController;
use App\Http\Controllers\Api\Platform\AuthTokenController;
use App\Http\Controllers\Api\Platform\GeographyController;
use App\Http\Controllers\Api\Platform\PlanController;
use App\Http\Controllers\Api\Platform\SignupController;
use App\Http\Controllers\Api\Platform\SignupReviewController;
use App\Http\Controllers\Api\Platform\TenantBackupController;
use App\Http\Controllers\Api\Platform\TenantController;
use App\Http\Controllers\Api\Platform\TenantDomainController;
use App\Http\Controllers\Api\Platform\TenantSupportController;
use App\Services\Platform\GeographyService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Platform API  (prefix /api/platform/v1, central domains only)
|--------------------------------------------------------------------------
|
| For platform admins (CentralUser) and their tools: provision and manage
| client sites, their domains, backups and the shared geography data.
| Tokens: POST /auth/token, then "Authorization: Bearer <token>".
| Loaded once per central domain by RouteServiceProvider.
| Same logic as the platform console: app/Services/Platform/*.
|
*/

Route::post('/auth/token', [AuthTokenController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('auth.token.store');

// Public self-service sign-up (SIGNUP_ENABLED=true), for a separate marketing site.
Route::get('/signup/check', [SignupController::class, 'check'])->middleware('throttle:30,1')->name('signup.check');
Route::post('/signup', [SignupController::class, 'store'])->middleware('throttle:3,10')->name('signup.store');
Route::get('/signup/{id}', [SignupController::class, 'show'])->middleware('throttle:60,1')->whereUuid('id')->name('signup.show');

Route::middleware(['auth:platform-api', 'platform.audit:api'])->group(function () {
    Route::delete('/auth/token', [AuthTokenController::class, 'destroy'])->name('auth.token.destroy');
    Route::get('/auth/tokens', [AuthTokenController::class, 'index'])->name('auth.tokens.index');
    Route::delete('/auth/tokens/{id}', [AuthTokenController::class, 'revoke'])->whereNumber('id')->name('auth.tokens.destroy');
    Route::get('/me', [AuthTokenController::class, 'me'])->name('me');

    Route::get('/audit', [ActivityController::class, 'audit'])->middleware('platform.ability:audit,read')->name('audit.index');

    Route::middleware('platform.ability:tenants,read')->group(function () {
        Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');
        Route::get('/signups', [ActivityController::class, 'signups'])->name('signups.index');
        Route::get('/tenants', [TenantController::class, 'index'])->name('tenants.index');
        Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->name('tenants.show');
        Route::get('/tenants/{tenant}/backups', [TenantBackupController::class, 'index'])->name('tenants.backups.index');
        Route::get('/tenants/{tenant}/backups/{backup}', [TenantBackupController::class, 'download'])->where('backup', '\d{8}-\d{6}\.zip')->name('tenants.backups.download');
    });

    Route::middleware('platform.ability:tenants,write')->group(function () {
        Route::post('/signups/{id}/approve', [SignupReviewController::class, 'approve'])->whereUuid('id')->name('signups.approve');
        Route::post('/signups/{id}/reject', [SignupReviewController::class, 'reject'])->whereUuid('id')->name('signups.reject');
        Route::post('/tenants', [TenantController::class, 'store'])->middleware('throttle:10,1')->name('tenants.store');
        Route::match(['put', 'patch'], '/tenants/{tenant}', [TenantController::class, 'update'])->name('tenants.update');
        Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])->name('tenants.destroy');
        Route::post('/tenants/{tenant}/suspend', [TenantController::class, 'suspend'])->name('tenants.suspend');
        Route::post('/tenants/{tenant}/activate', [TenantController::class, 'activate'])->name('tenants.activate');
        Route::post('/tenants/{tenant}/usage', [TenantController::class, 'usage'])->name('tenants.usage');

        Route::post('/tenants/{tenant}/domains', [TenantDomainController::class, 'store'])->name('tenants.domains.store');
        Route::post('/tenants/{tenant}/domains/{domain}/verify', [TenantDomainController::class, 'verify'])->where('domain', '[A-Za-z0-9.\-]+')->name('tenants.domains.verify');
        Route::delete('/tenants/{tenant}/domains/{domain}', [TenantDomainController::class, 'destroy'])->where('domain', '[A-Za-z0-9.\-]+')->name('tenants.domains.destroy');

        Route::post('/tenants/{tenant}/webhook/rotate', [TenantSupportController::class, 'rotateSecret'])->name('tenants.webhook.rotate');
        Route::post('/tenants/{tenant}/webhook/test', [TenantSupportController::class, 'testWebhook'])->name('tenants.webhook.test');
        Route::post('/tenants/{tenant}/reset-password', [TenantSupportController::class, 'resetPassword'])->name('tenants.reset_password');

        Route::post('/tenants/{tenant}/backups', [TenantBackupController::class, 'store'])->name('tenants.backups.store');
        Route::post('/tenants/{tenant}/backups/{backup}/restore', [TenantBackupController::class, 'restore'])->where('backup', '\d{8}-\d{6}\.zip')->name('tenants.backups.restore');
    });

    // Shared geography (central DB): countries, districts > counties > sub_counties > parishes > villages.
    Route::prefix('geography/{type}')
        ->where(['type' => implode('|', array_keys(GeographyService::TYPES)), 'id' => '[0-9]+'])
        ->name('geography.')
        ->controller(GeographyController::class)
        ->group(function () {
            Route::middleware('platform.ability:geography,read')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{id}', 'show')->name('show');
            });
            Route::middleware('platform.ability:geography,write')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::match(['put', 'patch'], '/{id}', 'update')->name('update');
                Route::delete('/{id}', 'destroy')->name('destroy');
            });
        });
});
