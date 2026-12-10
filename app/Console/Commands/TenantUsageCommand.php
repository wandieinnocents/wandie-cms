<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Platform\TenantUsage;
use Illuminate\Console\Command;

/** Collects usage figures for the platform dashboard (scheduled hourly). */
class TenantUsageCommand extends Command
{
    protected $signature = 'tenants:usage {tenant?* : Tenant id(s); all when left out}';

    protected $description = 'Collect usage figures (users, content, storage) for the platform dashboard';

    public function handle(TenantUsage $usage): int
    {
        $ids = (array) $this->argument('tenant');
        $tenants = $ids ? Tenant::query()->whereIn('id', $ids)->get() : Tenant::all();

        foreach ($tenants as $tenant) {
            try {
                $figures = $usage->collect($tenant);
                $this->line(sprintf('%s: %d users, %d content records, %.1f MB', $tenant->id, $figures['users'], $figures['content_records'], $figures['storage_bytes'] / 1048576));
            } catch (\Throwable $e) {
                report($e);
                $this->error("{$tenant->id}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
