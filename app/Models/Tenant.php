<?php

namespace App\Models;

use App\Services\Platform\PlanLimits;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

/**
 * A client site on the Wandie CMS platform. Lives in the central database.
 *
 * Real columns: id, name, status, plan, created_at, updated_at.
 * Anything else set on the model is stored in the `data` JSON column, e.g.
 *   contact_email      who to contact about the site
 *   frontend_url       the client's separate front-end (https://www.client.com)
 *   webhook_url        notified when content changes (App\Jobs\SendContentWebhook)
 *   webhook_secret     signs those notifications (X-Wandie-Signature)
 *   pending_domains    custom domains waiting for DNS verification: [domain => token]
 *   usage              latest usage figures (tenants:usage)
 *   tenancy_db_name    internal: the database of an imported legacy site
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase, HasDomains;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_SUSPENDED = 'suspended';

    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'status',
            'plan',
        ];
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /**
     * The tenant's primary domain (first one attached).
     */
    public function primaryDomain(): ?string
    {
        return $this->domains()->orderBy('id')->value('domain');
    }

    /** Absolute URL on the tenant's primary domain, e.g. url('/admin'). */
    public function url(string $path = ''): ?string
    {
        $domain = $this->primaryDomain();
        if (! $domain) {
            return null;
        }

        if (! str_contains($domain, '.')) {
            $domain .= '.'.(config('tenancy.central_domains')[0] ?? 'localhost');
        }

        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';

        return $scheme.'://'.$domain.'/'.ltrim($path, '/');
    }

    /** The plan's label, e.g. "Business". */
    public function planLabel(): string
    {
        $limits = app(PlanLimits::class);

        return $limits->plan($this)['label'] ?? ucfirst((string) $limits->planKey($this));
    }
}
