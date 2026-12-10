<?php

namespace App\Http\Resources\Platform;

use App\Models\Tenant;
use App\Services\Platform\DomainManager;
use App\Services\Platform\PlanLimits;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A client site as the platform API returns it. The list view is short;
 * withDetail() adds pending domains, webhook secret, plan limits and usage.
 *
 * @mixin Tenant
 */
class TenantResource extends JsonResource
{
    private bool $detail = false;

    public function withDetail(): static
    {
        $this->detail = true;

        return $this;
    }

    public function toArray($request): array
    {
        $limits = app(PlanLimits::class);
        $domains = $this->relationLoaded('domains') ? $this->domains : $this->domains()->get();

        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status,
            'plan' => $limits->planKey($this->resource),
            'plan_label' => $this->planLabel(),
            'url' => $this->url(),
            'admin_url' => $this->url('/admin/dashboard'),
            'api_url' => $this->url('/api/v1'),
            'domains' => $domains->sortBy('id')->pluck('domain')->values(),
            'contact_email' => $this->contact_email,
            'frontend_url' => $this->frontend_url,
            'webhook_url' => $this->webhook_url,
            'is_legacy_import' => $this->getInternal('create_database') === false,
            'created_at' => optional($this->created_at)->toIso8601String(),
            'updated_at' => optional($this->updated_at)->toIso8601String(),
        ];

        if ($this->detail) {
            $manager = app(DomainManager::class);
            $plan = $limits->plan($this->resource) ?? [];

            $data += [
                'pending_domains' => collect($this->pending_domains ?? [])
                    ->map(fn ($token, $domain) => ['domain' => $domain, 'dns_record' => $manager->instructions($domain, $token)])
                    ->values(),
                'webhook_secret' => $this->webhook_secret,
                'limits' => [
                    'users' => $plan['users'] ?? null,
                    'storage_mb' => $plan['storage_mb'] ?? null,
                    'custom_domains' => $plan['custom_domains'] ?? null,
                    'api_write' => (bool) ($plan['api_write'] ?? true),
                ],
                'usage' => $this->usage ?: null,
            ];
        }

        return $data;
    }
}
