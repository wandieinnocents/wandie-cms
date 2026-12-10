<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Platform\TenantBackups;
use Illuminate\Console\Command;

/**
 *   php artisan tenants:restore acme 20261210-020000.zip
 * Replaces the tenant's current data and files. A fresh backup is taken first.
 */
class TenantRestoreCommand extends Command
{
    protected $signature = 'tenants:restore {tenant} {backup : File name from tenants:backup} {--force : Do not ask for confirmation}';

    protected $description = "Restore a tenant's database and files from a backup";

    public function handle(TenantBackups $backups): int
    {
        $tenant = Tenant::find($this->argument('tenant'));
        if (! $tenant) {
            $this->error('Tenant not found.');

            return self::FAILURE;
        }

        $backups->path($tenant, $this->argument('backup')); // fails early if missing

        if (! $this->option('force') && ! $this->confirm("Replace ALL data and files of [{$tenant->id}] with {$this->argument('backup')}?")) {
            return self::FAILURE;
        }

        $safety = $backups->backup($tenant);
        $this->line('Current state saved as '.basename($safety).'.');

        $backups->restore($tenant, $this->argument('backup'));
        $this->info('Restored.');

        return self::SUCCESS;
    }
}
