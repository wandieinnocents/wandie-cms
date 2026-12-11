<?php

namespace App\Services\Provisioning;

use App\Models\Tenant;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\TenantDatabaseSeeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Creates, imports and removes tenants.
 *
 * Creating a Tenant fires stancl's TenantCreated pipeline (see
 * TenancyServiceProvider): CreateDatabase -> MigrateDatabase. This service
 * then seeds reference data and creates the tenant's own Super Admin.
 */
class TenantProvisioner
{
    public const RESERVED_SUBDOMAINS = ['www', 'admin', 'api', 'app', 'mail', 'central', 'platform'];

    /**
     * @return array{tenant: Tenant, admin_email: string, admin_password: string}
     */
    public function create(
        string $name,
        string $subdomain,
        string $adminEmail,
        ?string $customDomain = null,
        ?string $adminPassword = null,
        ?string $plan = null,
        ?string $adminName = null
    ): array {
        $subdomain = $this->normaliseSubdomain($subdomain);
        $this->assertDomainAvailable($subdomain);

        if ($customDomain) {
            $customDomain = $this->normaliseDomain($customDomain);
            $this->assertDomainAvailable($customDomain);
        }

        $adminPassword = $adminPassword ?: Str::random(16);

        try {
            /** @var Tenant $tenant */
            $tenant = Tenant::create([
                'id' => $subdomain,
                'name' => $name,
                'status' => Tenant::STATUS_ACTIVE,
                'plan' => $plan,
                'contact_email' => $adminEmail,
            ]);
            // ^ TenantCreated has now created + migrated the tenant database.
        } catch (\Throwable $e) {
            // Creating or migrating the database failed: remove the half-made tenant
            // (TenantDeleted drops its database, if it was created).
            if (tenancy()->initialized) {
                tenancy()->end();
            }
            Tenant::find($subdomain)?->delete();

            throw $e;
        }

        try {
            $tenant->domains()->create(['domain' => $subdomain]);

            if ($customDomain) {
                $tenant->domains()->create(['domain' => $customDomain]);
            }

            $this->withoutAuthenticatedUser(fn () => $tenant->run(function () use ($name, $adminEmail, $adminPassword, $adminName) {
                Artisan::call('db:seed', [
                    '--class' => TenantDatabaseSeeder::class,
                    '--force' => true,
                ]);

                WebsiteSetting::saveGroup('general', ['site_name' => $name]);
                WebsiteSetting::saveGroup('contact', ['company_email' => $adminEmail]);

                $this->createTenantAdmin($name, $adminEmail, $adminPassword, $adminName);
            }));
        } catch (\Throwable $e) {
            // Roll back: deleting the tenant also drops its database (TenantDeleted pipeline).
            $tenant->delete();

            throw $e;
        }

        return [
            'tenant' => $tenant->fresh(),
            'admin_email' => $adminEmail,
            'admin_password' => $adminPassword,
        ];
    }

    /**
     * Register an existing single-site Wandie CMS database as a tenant,
     * without creating, copying or migrating anything.
     */
    public function importLegacy(string $id, string $name, string $databaseName, array $domains): Tenant
    {
        $id = $this->normaliseSubdomain($id);

        if (! $this->databaseExists($databaseName)) {
            throw new InvalidArgumentException("Database [{$databaseName}] does not exist.");
        }

        foreach ($domains as $domain) {
            $this->assertDomainAvailable($this->normaliseDomain($domain));
        }

        /** @var Tenant $tenant */
        $tenant = Tenant::create([
            'id' => $id,
            'name' => $name,
            'status' => Tenant::STATUS_ACTIVE,
            'tenancy_db_name' => $databaseName,
            // Stops the CreateDatabase/MigrateDatabase pipeline for this tenant.
            'tenancy_create_database' => false,
        ]);

        foreach ($domains as $domain) {
            $tenant->domains()->create(['domain' => $this->normaliseDomain($domain)]);
        }

        return $tenant;
    }

    /**
     * Shared geography tables, parents first. They live in the central DB.
     */
    public const GEOGRAPHY_TABLES = ['countries', 'districts', 'counties', 'sub_counties', 'parishes', 'villages'];

    /**
     * Copy geography rows from a legacy single-site database into the central
     * tables, keeping their ids so existing tenant references stay valid.
     * A central table that already has rows is skipped (ids could clash).
     *
     * @return array<string, string> table => outcome
     */
    public function importGeography(string $databaseName): array
    {
        $central = DB::connection('central');
        $report = [];

        foreach (self::GEOGRAPHY_TABLES as $table) {
            $sourceExists = $central->table('information_schema.tables')
                ->where('table_schema', $databaseName)
                ->where('table_name', $table)
                ->exists();

            if (! $sourceExists) {
                $report[$table] = 'not in source';

                continue;
            }

            if ($central->table($table)->exists()) {
                $report[$table] = 'skipped (central table already has rows)';

                continue;
            }

            $columns = $central->getSchemaBuilder()->getColumnListing($table);
            $sourceColumns = array_column(
                $central->select('select column_name as name from information_schema.columns where table_schema = ? and table_name = ?', [$databaseName, $table]),
                'name'
            );
            $shared = array_values(array_intersect($columns, $sourceColumns));
            $quoted = implode(', ', array_map(fn ($c) => "`{$c}`", $shared));

            $count = $central->affectingStatement(
                "insert into `{$table}` ({$quoted}) select {$quoted} from `{$databaseName}`.`{$table}`"
            );

            $report[$table] = "copied {$count} rows";
        }

        return $report;
    }

    /**
     * Gives a tenant user a new random password (the platform's "reset admin password").
     * Without an email, the tenant's first Super Admin is used.
     *
     * @return array{email: string, password: string}
     */
    public function resetAdminPassword(Tenant $tenant, ?string $email = null): array
    {
        $password = Str::random(16);

        $user = $tenant->run(function () use ($email, $password) {
            $user = $email
                ? User::query()->where('email', $email)->first()
                : User::role('Super Admin')->orderBy('id')->first();

            if (! $user) {
                throw new InvalidArgumentException($email ? "No user with email [{$email}] in this site." : 'This site has no Super Admin.');
            }

            $user->forceFill(['password' => Hash::make($password)])->save();
            // Signed-in sessions and API tokens of that user stop working.
            $user->tokens()->delete();

            return $user;
        });

        return ['email' => $user->email, 'password' => $password];
    }

    public function suspend(Tenant $tenant): Tenant
    {
        $tenant->update(['status' => Tenant::STATUS_SUSPENDED]);

        return $tenant;
    }

    public function activate(Tenant $tenant): Tenant
    {
        $tenant->update(['status' => Tenant::STATUS_ACTIVE]);

        return $tenant;
    }

    /**
     * Permanently delete a tenant AND its database. Imported legacy
     * databases are detached only (their database is kept).
     */
    public function delete(Tenant $tenant): void
    {
        if ($tenant->getInternal('create_database') === false) {
            // Imported legacy DB: never drop data we did not create.
            $tenant->domains()->delete();
            Tenant::withoutEvents(fn () => $tenant->delete());

            return;
        }

        $tenant->delete();
        $this->deleteFiles($tenant);
    }

    /**
     * A deleted site's own files: its uploads (public/uploads/tenants/<id>) and its
     * private storage (storage/tenant<id>: CVs, exports). Backups are kept, as the
     * only way back; they are in config('platform.backups.path').
     */
    public function deleteFiles(Tenant $tenant): void
    {
        $id = (string) $tenant->getTenantKey();
        if (! preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]*$/', $id)) {
            return; // never build a path from an unexpected id
        }

        foreach ([
            public_path('uploads/tenants/'.$id),
            base_path('storage/'.config('tenancy.filesystem.suffix_base', 'tenant').$id),
        ] as $dir) {
            if (is_dir($dir) && ! File::deleteDirectory($dir)) {
                Log::warning("Could not delete the files of deleted site {$id} in {$dir}.");
            }
        }
    }

    /**
     * Run tenant seeding with NO authenticated user. When provisioning from the
     * platform console, auth:platform makes the platform admin the default user,
     * and models that stamp created_by/updated_by would write a central user id
     * into the tenant database (breaking its foreign keys to tenant `users`).
     */
    protected function withoutAuthenticatedUser(callable $callback): mixed
    {
        $auth = app('auth');
        $previous = $auth->getDefaultDriver();

        // Use the tenant `web` guard (so spatie/permission keeps guard_name "web")
        // and make sure it holds no user.
        $auth->shouldUse('web');
        $auth->guard('web')->forgetUser();

        try {
            return $callback();
        } finally {
            $auth->shouldUse($previous);
        }
    }

    protected function createTenantAdmin(string $tenantName, string $email, string $password, ?string $adminName = null): User
    {
        $user = User::withTrashed()->firstOrNew(['email' => $email]);
        $isNew = ! $user->exists;

        // "Site Administrator" unless a name is given; the last word is the last name.
        $parts = preg_split('/\s+/', trim($adminName ?: 'Site Administrator'));
        $lastName = count($parts) > 1 ? array_pop($parts) : '';

        $user->fill([
            'first_name' => implode(' ', $parts),
            'last_name' => $lastName,
            'username' => Str::before($email, '@'),
            'staff_position_id' => DB::table('staff_positions')->value('id'),
            'photo' => 'placeholder.png',
            'password' => Hash::make($password),
        ]);

        if ($isNew) {
            $user->pin = User::generateUniquePin();
        }

        $user->save();

        if ($user->trashed()) {
            $user->restore();
        }

        $user->syncRoles(['Super Admin']);

        return $user;
    }

    public function normaliseSubdomain(string $value): string
    {
        $slug = Str::slug($value);

        if ($slug === '' || strlen($slug) > 50) {
            throw new InvalidArgumentException('Subdomain must be 1-50 characters of letters, numbers and dashes.');
        }

        if (in_array($slug, self::RESERVED_SUBDOMAINS, true)) {
            throw new InvalidArgumentException("Subdomain [{$slug}] is reserved.");
        }

        return $slug;
    }

    public function normaliseDomain(string $value): string
    {
        $host = strtolower(trim($value));
        $host = preg_replace('#^https?://#', '', $host);

        return rtrim(explode('/', $host)[0], '.');
    }

    public function assertDomainAvailable(string $domain): void
    {
        if (in_array($domain, config('tenancy.central_domains', []), true)) {
            throw new InvalidArgumentException("[{$domain}] is a central domain.");
        }

        $domainModel = config('tenancy.domain_model');

        if ($domainModel::where('domain', $domain)->exists()) {
            throw new InvalidArgumentException("Domain [{$domain}] is already in use.");
        }

        if (! str_contains($domain, '.') && Tenant::whereKey($domain)->exists()) {
            throw new InvalidArgumentException("Tenant id [{$domain}] is already in use.");
        }
    }

    protected function databaseExists(string $name): bool
    {
        return DB::connection('central')
            ->table('information_schema.schemata')
            ->where('schema_name', $name)
            ->exists();
    }
}
