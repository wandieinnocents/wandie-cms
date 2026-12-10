<?php

namespace App\Services\Platform;

use App\Models\Tenant;
use App\Models\User;
use App\Services\Modules\ModuleCatalog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

/**
 * What a tenant's plan allows (config/plans.php). Every method takes the tenant,
 * or uses the current one; on the central platform (no tenant) nothing is limited.
 */
class PlanLimits
{
    public function plans(): array
    {
        return config('plans.plans', []);
    }

    public function planKey(?Tenant $tenant = null): ?string
    {
        $tenant ??= $this->current();
        if (! $tenant) {
            return null;
        }

        $key = $tenant->plan ?: config('plans.default');

        return array_key_exists($key, $this->plans()) ? $key : config('plans.default');
    }

    public function plan(?Tenant $tenant = null): ?array
    {
        $key = $this->planKey($tenant);

        return $key ? ($this->plans()[$key] ?? null) : null;
    }

    /** A limit, or null when unlimited (or outside a tenant). */
    public function limit(string $key, ?Tenant $tenant = null): mixed
    {
        return $this->plan($tenant)[$key] ?? null;
    }

    public function allowsModule(int $moduleId, ?Tenant $tenant = null): bool
    {
        $plan = $this->plan($tenant);
        if (! $plan || ($plan['modules'] ?? '*') === '*') {
            return true;
        }

        $catalog = app(ModuleCatalog::class);
        if (in_array($moduleId, $catalog->alwaysActiveIds(), true)) {
            return true;
        }

        return in_array($moduleId, $this->moduleIds($plan['modules']), true);
    }

    public function allowsApiWrites(?Tenant $tenant = null): bool
    {
        return (bool) ($this->plan($tenant)['api_write'] ?? true);
    }

    /** Throws a validation error when the tenant already has as many users as its plan allows. */
    public function assertCanAddUser(): void
    {
        $max = $this->limit('users');
        if ($max !== null && User::query()->count() >= $max) {
            throw ValidationException::withMessages([
                'email' => "Your plan allows {$max} users. Remove a user or upgrade the plan to add more.",
            ]);
        }
    }

    public function assertCanAddCustomDomain(Tenant $tenant): void
    {
        $max = $this->limit('custom_domains', $tenant);
        if ($max === null) {
            return;
        }

        $custom = $tenant->domains()->where('domain', 'like', '%.%')->count() + count($tenant->pending_domains ?? []);
        if ($custom >= $max) {
            throw ValidationException::withMessages([
                'domain' => $max === 0
                    ? 'The '.$this->plan($tenant)['label'].' plan does not include custom domains.'
                    : "The plan allows {$max} custom domain(s).",
            ]);
        }
    }

    /** Bytes of uploaded files, cached for a few minutes (walking the folders is slow). */
    public function storageUsed(?Tenant $tenant = null, bool $fresh = false): int
    {
        $tenant ??= $this->current();
        if (! $tenant) {
            return 0;
        }

        $key = 'plan-storage:'.$tenant->getTenantKey();
        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, now()->addMinutes(10), function () use ($tenant) {
            $suffix = config('tenancy.filesystem.suffix_base', 'tenant').$tenant->getTenantKey();

            return $this->folderSize(public_path('uploads/tenants/'.$tenant->getTenantKey()))
                + $this->folderSize(base_path('storage/'.$suffix));
        });
    }

    /** Throws when $incoming more bytes would go over the plan's storage. */
    public function assertStorageAvailable(int $incoming): void
    {
        $mb = $this->limit('storage_mb');
        if ($mb === null || $incoming <= 0) {
            return;
        }

        if ($this->storageUsed() + $incoming > $mb * 1024 * 1024) {
            throw ValidationException::withMessages([
                'storage' => "Your plan's file storage ({$mb} MB) is full. Delete files you no longer need or upgrade the plan.",
            ]);
        }

        Cache::forget('plan-storage:'.$this->current()->getTenantKey());
    }

    private function moduleIds(array $modules): array
    {
        $ids = [];
        foreach ($modules as $module) {
            $ids[] = is_int($module) ? $module : (int) config("website_modules.modules.$module.id");
        }

        return array_values(array_unique(array_filter($ids)));
    }

    private function folderSize(string $path): int
    {
        if (! is_dir($path)) {
            return 0;
        }

        $size = 0;
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $size += $file->isFile() ? $file->getSize() : 0;
        }

        return $size;
    }

    private function current(): ?Tenant
    {
        $tenant = tenancy()->initialized ? tenant() : null;

        return $tenant instanceof Tenant ? $tenant : null;
    }
}
