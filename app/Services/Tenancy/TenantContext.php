<?php

namespace App\Services\Tenancy;

use App\Models\Tenant;
use Stancl\Tenancy\Bootstrappers\CacheTenancyBootstrapper;

/**
 * Small, dependency-free access point for "which tenant are we serving?".
 * Prefer this over calling tenant() directly so the rest of the app
 * stays easy to test and to read.
 */
class TenantContext
{
    public function current(): ?Tenant
    {
        $tenant = tenancy()->initialized ? tenant() : null;

        return $tenant instanceof Tenant ? $tenant : null;
    }

    public function id(): ?string
    {
        return $this->current()?->getTenantKey();
    }

    public function isTenant(): bool
    {
        return $this->current() !== null;
    }

    /**
     * Build a cache key that cannot collide between tenants.
     * With CacheTenancyBootstrapper on (redis/memcached) the cache is already
     * tagged per tenant, so the key is used as it is.
     */
    public function cacheKey(string $key): string
    {
        if ($this->cacheIsTenantTagged()) {
            return $key;
        }

        return ($this->id() ? 'tenant:'.$this->id() : 'central').':'.$key;
    }

    public function cacheIsTenantTagged(): bool
    {
        return in_array(CacheTenancyBootstrapper::class, (array) config('tenancy.bootstrappers'), true);
    }

    /**
     * Absolute base URL of the current tenant (scheme taken from APP_URL).
     */
    public function url(string $path = ''): ?string
    {
        $domain = $this->current()?->primaryDomain();

        if (! $domain) {
            return null;
        }

        if (! str_contains($domain, '.')) {
            $domain .= '.'.$this->baseDomain();
        }

        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';

        return rtrim($scheme.'://'.$domain, '/').'/'.ltrim($path, '/');
    }

    /**
     * The first central domain; tenant subdomains hang off it.
     */
    public function baseDomain(): string
    {
        return (string) (config('tenancy.central_domains')[0] ?? 'localhost');
    }
}
