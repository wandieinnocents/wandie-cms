<?php

namespace App\Listeners\Tenancy;

use Spatie\Permission\PermissionRegistrar;
use Stancl\Tenancy\Events\RevertedToCentralContext;

/**
 * Runs on every tenancy switch (TenancyBootstrapped / RevertedToCentralContext).
 *
 * - spatie/laravel-permission caches all roles & permissions under ONE cache
 *   key. With a shared file cache, tenant A's permissions would be served to
 *   tenant B. Give each tenant its own key and drop the in-memory copy.
 * - Scoped container instances (settings, active modules, payment gateways)
 *   hold tenant data; forget them so the next tenant starts clean.
 */
class ScopeTenantCaches
{
    public function handle(object $event): void
    {
        // RevertedToCentralContext fires while tenancy()->initialized is still true,
        // so decide from the event, not from the tenancy state.
        $tenantId = $event instanceof RevertedToCentralContext ? null : $event->tenancy->tenant?->getTenantKey();
        $baseKey = config('permission.cache.key', 'spatie.permission.cache');

        PermissionRegistrar::$cacheKey = $tenantId ? "{$baseKey}.tenant.{$tenantId}" : $baseKey;
        app(PermissionRegistrar::class)->clearClassPermissions();

        app()->forgetScopedInstances();
    }
}
