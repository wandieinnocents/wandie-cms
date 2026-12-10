<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomainOrSubdomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes (loaded by TenancyServiceProvider)
|--------------------------------------------------------------------------
|
| Everything a client site serves: the public website, /login and the /admin
| back office. The tenant is identified from the host:
|   - acme.wandiecms.test   -> subdomain "acme"
|   - www.acme.com          -> custom domain stored in the `domains` table
| Central domains (CENTRAL_DOMAINS) are rejected here and served by routes/web.php.
|
| The route definitions themselves are unchanged and live in tenant_app.php.
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomainOrSubdomain::class,
    PreventAccessFromCentralDomains::class,
    'tenant.active',
    'tenant.storage',
])->group(base_path('routes/tenant_app.php'));
