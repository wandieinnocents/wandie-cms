<?php

namespace Tests;

use App\Models\CentralUser;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PDO;

/**
 * Base class for tests that need real tenants.
 *
 * Uses its own databases only (phpunit.xml): central `wandie_cms_test_central`,
 * tenants `wandie_cms_test_<id>`. Two tenants, "alpha" and "beta", are created on
 * the first run and reused afterwards (creating a tenant database takes a while);
 * TEST_FRESH_TENANTS=1 rebuilds everything. Tests clean up the records they add.
 */
abstract class TenancyTestCase extends TestCase
{
    public const BASE = 'wandiecms.test';

    private static bool $prepared = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (! self::$prepared) {
            $this->prepareDatabases();
            self::$prepared = true;
        }
    }

    protected function tearDown(): void
    {
        if (tenancy()->initialized) {
            tenancy()->end();
        }

        parent::tearDown();
    }

    protected function tenant(string $id = 'alpha'): Tenant
    {
        return Tenant::findOrFail($id);
    }

    protected function url(string $tenant, string $path): string
    {
        return 'http://'.$tenant.'.'.self::BASE.'/'.ltrim($path, '/');
    }

    /** A tenant user with the given role (or none) and optional direct permissions. */
    protected function tenantUser(string $tenant, ?string $role = null, array $permissions = []): User
    {
        return $this->tenant($tenant)->run(function () use ($role, $permissions) {
            $user = new User;
            $user->forceFill([
                'first_name' => 'Test',
                'last_name' => 'User',
                'email' => 'test-'.Str::random(8).'@example.com',
                'username' => 'test'.Str::random(6),
                'password' => bcrypt('secret-password'),
                'staff_position_id' => DB::table('staff_positions')->value('id'),
                'photo' => 'placeholder.png',
                'pin' => User::generateUniquePin(),
            ])->save();

            if ($role) {
                $user->assignRole($role);
            }
            if ($permissions) {
                $user->givePermissionTo($permissions);
            }

            return $user;
        });
    }

    /** A Sanctum token for $user, stored in the tenant's own database. */
    protected function token(string $tenant, User $user, array $abilities = ['*']): string
    {
        return $this->tenant($tenant)->run(fn () => User::findOrFail($user->id)->createToken('test', $abilities)->plainTextToken);
    }

    /** JSON headers, plus the bearer token when given. Forgets the user from the previous request. */
    protected function api(?string $token = null): static
    {
        $this->app['auth']->forgetGuards();
        if (tenancy()->initialized) {
            tenancy()->end();
        }

        $this->flushHeaders()->withHeader('Accept', 'application/json');

        return $token ? $this->withHeader('Authorization', 'Bearer '.$token) : $this;
    }

    /** Runs $callback inside the tenant (for setting up and checking data). */
    protected function inTenant(string $tenant, callable $callback): mixed
    {
        return $this->tenant($tenant)->run($callback);
    }

    protected function platformAdmin(): CentralUser
    {
        return CentralUser::query()->firstOrCreate(
            ['email' => 'platform-test@example.com'],
            ['name' => 'Platform Test', 'password' => bcrypt('secret-password'), 'is_active' => true]
        );
    }

    private function prepareDatabases(): void
    {
        $central = config('database.connections.central.database');
        $prefix = config('tenancy.database.prefix');
        if (! str_starts_with($central, 'wandie_cms_test_') || $prefix !== 'wandie_cms_test_') {
            $this->fail('Refusing to run: tests must use the wandie_cms_test_ databases (phpunit.xml).');
        }

        $fresh = (bool) env('TEST_FRESH_TENANTS', false);
        $pdo = $this->serverConnection();

        if ($fresh) {
            foreach ($pdo->query("SHOW DATABASES LIKE 'wandie\\_cms\\_test\\_%'")->fetchAll(PDO::FETCH_COLUMN) as $db) {
                $pdo->exec('DROP DATABASE `'.$db.'`');
            }
        }
        $pdo->exec('CREATE DATABASE IF NOT EXISTS `'.$central.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
        DB::purge('central');
        DB::purge(config('database.default'));

        Artisan::call('migrate', ['--force' => true]);

        $provisioner = app(TenantProvisioner::class);
        foreach (['alpha' => 'Alpha Site', 'beta' => 'Beta Site'] as $id => $name) {
            $exists = Tenant::find($id);
            $dbExists = (bool) $pdo->query("SHOW DATABASES LIKE '{$prefix}{$id}'")->fetchColumn();

            if ($exists && ! $dbExists) {
                Tenant::withoutEvents(fn () => $exists->delete());
                $exists = null;
            }
            if (! $exists) {
                if ($dbExists) {
                    $pdo->exec('DROP DATABASE `'.$prefix.$id.'`');
                }
                $provisioner->create($name, $id, 'admin@'.$id.'.test', null, 'secret-password', 'unlimited');
            }
        }

        Artisan::call('tenants:migrate', ['--force' => true]);
    }

    private function serverConnection(): PDO
    {
        $c = config('database.connections.central');

        return new PDO("mysql:host={$c['host']};port={$c['port']}", $c['username'], $c['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    }
}
