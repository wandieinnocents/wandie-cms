<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Api\ApiAccessService;
use Illuminate\Console\Command;

/**
 * Daily API token housekeeping on every active site: emails Super Admins about
 * tokens expiring within a week (once per token) and deletes long-expired tokens.
 */
class TenantApiTokensCommand extends Command
{
    protected $signature = 'tenants:api-tokens {tenant?* : Tenant id(s); all when left out}';

    protected $description = 'Warn Super Admins about API tokens that expire soon and remove long-expired tokens';

    public function handle(ApiAccessService $access): int
    {
        $ids = (array) $this->argument('tenant');
        $tenants = $ids ? Tenant::query()->whereIn('id', $ids)->get() : Tenant::all();

        foreach ($tenants as $tenant) {
            if (! $tenant->isActive()) {
                continue;
            }
            try {
                [$reminded, $pruned] = $tenant->run(fn () => [$access->remindExpiring($tenant), $access->pruneExpired()]);
                $this->line("{$tenant->id}: {$reminded} expiring soon (emailed), {$pruned} expired removed");
            } catch (\Throwable $e) {
                report($e);
                $this->error("{$tenant->id}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
