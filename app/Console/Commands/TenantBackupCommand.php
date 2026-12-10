<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Platform\TenantBackups;
use Illuminate\Console\Command;

/**
 *   php artisan tenants:backup acme        back up one tenant
 *   php artisan tenants:backup --all       every tenant (scheduled daily)
 */
class TenantBackupCommand extends Command
{
    protected $signature = 'tenants:backup {tenant?* : Tenant id(s)} {--all : Every tenant}';

    protected $description = "Back up tenants' databases and uploaded files (storage/app/backups/<id>)";

    public function handle(TenantBackups $backups): int
    {
        $tenants = $this->option('all') ? Tenant::all() : Tenant::query()->whereIn('id', (array) $this->argument('tenant'))->get();
        if ($tenants->isEmpty()) {
            $this->error('No tenants given (use ids or --all).');

            return self::FAILURE;
        }

        $failed = 0;
        foreach ($tenants as $tenant) {
            try {
                $file = $backups->backup($tenant);
                $this->info("{$tenant->id}: ".basename($file).' ('.number_format(filesize($file) / 1024).' KB)');
            } catch (\Throwable $e) {
                $failed++;
                report($e);
                $this->error("{$tenant->id}: {$e->getMessage()}");
            }
        }

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
