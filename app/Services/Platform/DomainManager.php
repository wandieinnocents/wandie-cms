<?php

namespace App\Services\Platform;

use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Models\Domain;

/**
 * A tenant's custom domains (roadmap phase 4.3).
 *
 * A new custom domain waits in the tenant's pending_domains until the client
 * proves they own it with a DNS TXT record:
 *
 *   _wandie-verify.www.client.com  TXT  "wandie-verify=<token>"
 *
 * Only then is it added to the domains table, which is what routes requests to
 * the tenant and what the on-demand TLS check (/tls/ask) allows certificates for.
 */
class DomainManager
{
    public function __construct(
        private TenantProvisioner $provisioner,
        private PlanLimits $limits,
        private DnsResolver $dns,
    ) {}

    /** Adds a pending custom domain and returns its verification token. */
    public function request(Tenant $tenant, string $domain): string
    {
        $domain = $this->provisioner->normaliseDomain($domain);
        $this->assertValid($domain);

        $pending = $tenant->pending_domains ?? [];
        if (isset($pending[$domain])) {
            return $pending[$domain];
        }

        $this->limits->assertCanAddCustomDomain($tenant);
        try {
            $this->provisioner->assertDomainAvailable($domain);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['domain' => $e->getMessage()]);
        }
        if ($this->pendingElsewhere($domain, $tenant)) {
            throw ValidationException::withMessages(['domain' => 'Another site is already verifying this domain.']);
        }

        $pending[$domain] = Str::random(32);
        $tenant->pending_domains = $pending;
        $tenant->save();

        return $pending[$domain];
    }

    /**
     * Fails when a custom domain cannot be given to a site: badly formed, a platform
     * address, already connected to a site, or another site is verifying it.
     *
     * @throws ValidationException (key: domain)
     */
    public function assertAvailable(string $domain, ?Tenant $except = null): string
    {
        $domain = $this->provisioner->normaliseDomain($domain);
        $this->assertValid($domain);

        try {
            $this->provisioner->assertDomainAvailable($domain);
        } catch (\InvalidArgumentException) {
            throw ValidationException::withMessages(['domain' => "{$domain} is already connected to another site on the platform."]);
        }
        if ($this->pendingElsewhere($domain, $except)) {
            throw ValidationException::withMessages(['domain' => "{$domain} has already been added to another site and is waiting for verification."]);
        }

        return $domain;
    }

    /** The DNS record the client must add for a pending domain. */
    public function instructions(string $domain, string $token): array
    {
        return [
            'type' => 'TXT',
            'name' => config('platform.domain_verification.record_prefix').'.'.$domain,
            'value' => 'wandie-verify='.$token,
            'target' => config('platform.domain_verification.target'),
        ];
    }

    /** Checks the TXT record; on success the domain goes live for the tenant. */
    public function verify(Tenant $tenant, string $domain): bool
    {
        $pending = $tenant->pending_domains ?? [];
        $token = $pending[$domain] ?? null;
        if (! $token) {
            return false;
        }

        $record = $this->instructions($domain, $token);
        $values = array_merge($this->dns->txt($record['name']), $this->dns->txt($domain));
        if (! in_array($record['value'], array_map('trim', $values), true)) {
            return false;
        }

        try {
            $this->provisioner->assertDomainAvailable($domain);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['domain' => $e->getMessage()]);
        }

        $tenant->domains()->create(['domain' => $domain]);
        unset($pending[$domain]);
        $tenant->pending_domains = $pending;
        $tenant->save();

        return true;
    }

    /** Removes a live or pending domain. The tenant keeps at least one live domain. */
    public function remove(Tenant $tenant, string $domain): void
    {
        $pending = $tenant->pending_domains ?? [];
        if (isset($pending[$domain])) {
            unset($pending[$domain]);
            $tenant->pending_domains = $pending;
            $tenant->save();

            return;
        }

        $record = $tenant->domains()->where('domain', $domain)->first();
        if (! $record) {
            return;
        }
        if ($tenant->domains()->count() <= 1) {
            throw ValidationException::withMessages(['domain' => 'A site needs at least one domain.']);
        }

        $record->delete();
    }

    /** Is $host served by a tenant? Used by the on-demand TLS check. */
    public function isServed(string $host): bool
    {
        $host = strtolower(trim($host));
        if ($host === '' || in_array($host, config('tenancy.central_domains'), true)) {
            return $host !== '';
        }

        if (Domain::query()->where('domain', $host)->exists()) {
            return true;
        }

        // <subdomain>.<central domain>
        foreach (config('tenancy.central_domains') as $central) {
            if (str_ends_with($host, '.'.$central)) {
                $sub = substr($host, 0, -strlen('.'.$central));

                return ! str_contains($sub, '.') && Domain::query()->where('domain', $sub)->exists();
            }
        }

        return false;
    }

    private function assertValid(string $domain): void
    {
        if (! preg_match('/^(?!-)[a-z0-9-]+(\.[a-z0-9-]+)*\.[a-z]{2,}$/', $domain)) {
            throw ValidationException::withMessages(['domain' => 'Enter a domain such as www.example.com.']);
        }

        foreach (config('tenancy.central_domains') as $central) {
            if ($domain === $central || str_ends_with($domain, '.'.$central)) {
                throw ValidationException::withMessages(['domain' => 'Platform addresses are managed by the subdomain.']);
            }
        }
    }

    private function pendingElsewhere(string $domain, ?Tenant $except): bool
    {
        return Tenant::query()->when($except, fn ($q) => $q->where('id', '!=', $except->getTenantKey()))->get()
            ->contains(fn (Tenant $t) => isset(($t->pending_domains ?? [])[$domain]));
    }
}
