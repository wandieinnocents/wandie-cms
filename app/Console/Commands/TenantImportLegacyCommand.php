<?php

namespace App\Console\Commands;

use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Console\Command;

class TenantImportLegacyCommand extends Command
{
    protected $signature = 'tenants:import-legacy
        {id : Tenant id (also usable as subdomain)}
        {database : Existing single-site database name, e.g. africaglobalimpact}
        {domains* : One or more domains/subdomains to serve it on}
        {--name= : Display name (defaults to the id)}
        {--with-geography : Copy the legacy districts/counties/... into the (empty) central geography tables}';

    protected $description = 'Register an existing single-site Wandie CMS database as a tenant (its tables are not copied or migrated)';

    public function handle(TenantProvisioner $provisioner): int
    {
        try {
            $tenant = $provisioner->importLegacy(
                $this->argument('id'),
                $this->option('name') ?: $this->argument('id'),
                $this->argument('database'),
                $this->argument('domains'),
            );
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info("Imported [{$this->argument('database')}] as tenant [{$tenant->id}].");

        if ($this->option('with-geography')) {
            $report = $provisioner->importGeography($this->argument('database'));
            $this->table(['Geography table', 'Result'], collect($report)->map(fn ($v, $k) => [$k, $v])->values()->all());
        }

        $this->line('Files in storage/app (e.g. volunteer CVs) must move to storage/tenant'.$tenant->id.'/app.');
        $this->line('Run any new tenant migrations with: php artisan tenants:migrate --tenants='.$tenant->id);

        return self::SUCCESS;
    }
}
