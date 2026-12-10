<?php

namespace App\Console\Commands;

use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Console\Command;

class TenantCreateCommand extends Command
{
    protected $signature = 'tenants:create
        {name : Display name of the client site}
        {subdomain : Subdomain / tenant id, e.g. "acme" -> acme.<central domain>}
        {admin_email : Email of the tenant\'s Super Admin}
        {--domain= : Optional custom domain, e.g. www.acme.com}
        {--plan= : Optional plan name}
        {--password= : Admin password (random if omitted)}';

    protected $description = 'Provision a new tenant: database, migrations, seed data and a Super Admin user';

    public function handle(TenantProvisioner $provisioner): int
    {
        $this->info('Provisioning tenant...');

        try {
            $result = $provisioner->create(
                $this->argument('name'),
                $this->argument('subdomain'),
                $this->argument('admin_email'),
                $this->option('domain'),
                $this->option('password'),
                $this->option('plan'),
            );
        } catch (\InvalidArgumentException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $tenant = $result['tenant'];

        $this->table(['Field', 'Value'], [
            ['Tenant id', $tenant->id],
            ['Database', $tenant->database()->getName()],
            ['Domains', $tenant->domains->pluck('domain')->implode(', ')],
            ['Admin email', $result['admin_email']],
            ['Admin password', $this->option('password') ? '(as provided)' : $result['admin_password']],
        ]);

        return self::SUCCESS;
    }
}
