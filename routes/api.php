<?php

use App\Http\Controllers\Api\V1\Auth\AuthApiController;
use App\Http\Controllers\Api\V1\AuthTokenController;
use App\Http\Controllers\Api\V1\Branches\BranchApiController;
use App\Http\Controllers\Api\V1\SiteController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant API Routes  (prefix /api, 'api' middleware group)
|--------------------------------------------------------------------------
|
| Every API call is made against a tenant host, e.g.
|   https://acme.wandiecms.com/api/v1/site
| The tenant is identified exactly like the website. See
| documentation/WANDIE_CMS_API_GUIDE.md.
|
*/

Route::middleware([
    InitializeTenancyByDomainOrSubdomain::class,
    PreventAccessFromCentralDomains::class,
    'tenant.active',
])->group(function () {

    /*
    | API v1 (Sanctum personal access tokens, stored in the tenant database)
    */
    Route::prefix('v1')->name('api.v1.')->group(function () {
        Route::post('/auth/token', [AuthTokenController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('auth.token.store');

        // Public site information (used by headless front-ends).
        Route::get('/site', [SiteController::class, 'show'])->name('site.show');

        Route::middleware('auth:sanctum')->group(function () {
            Route::delete('/auth/token', [AuthTokenController::class, 'destroy'])->name('auth.token.destroy');
            Route::get('/me', [AuthTokenController::class, 'me'])->name('me');
        });
    });

    /*
    | DEPRECATED: legacy JWT endpoints (tymon/jwt-auth). Kept for existing
    | clients only - new integrations must use the Sanctum endpoints above.
    | Scheduled for removal in roadmap phase 5.
    */
    Route::prefix('v1')->middleware('tenant.jwt')->group(function () {
        Route::post('/login', [AuthApiController::class, 'login']);
        Route::post('/register', [AuthApiController::class, 'register']);
        Route::post('/logout', [AuthApiController::class, 'logout']);
        Route::post('/refresh', [AuthApiController::class, 'refresh']);
        Route::get('/profile', [AuthApiController::class, 'userProfile']);
    });

    Route::middleware(['tenant.jwt', 'auth:api'])->prefix('v1')->group(function () {
        Route::get('/branches', [BranchApiController::class, 'index']);
        Route::post('/branches', [BranchApiController::class, 'store']);
        Route::get('/branches/{id}', [BranchApiController::class, 'show']);
        Route::put('/branch/{id}', [BranchApiController::class, 'update']);
        Route::delete('/branch/{id}', [BranchApiController::class, 'destroy']);
    });
});
