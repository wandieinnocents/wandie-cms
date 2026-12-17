<?php

namespace Tests\Feature\Api;

use App\Jobs\ProvisionTenant;
use App\Models\PermissionCategory;
use App\Models\PlatformSignup;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TenancyTestCase;

/** Dashboard, module switches, users and roles, and platform sign-up through the API. */
class AdministrationApiTest extends TenancyTestCase
{
    public function test_the_dashboard_is_built_for_the_user(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/dashboard'))
            ->assertOk()->assertJsonStructure(['data' => ['cards', 'inventoryCards', 'charts', 'lists']]);
        $this->api()->getJson($this->url('alpha', 'api/v1/admin/dashboard'))->assertUnauthorized();
    }

    public function test_module_switches_are_read_and_changed_by_admins_only(): void
    {
        $admin = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['settings:write']);
        $before = $this->inTenant('alpha', fn () => PermissionCategory::pluck('is_module_active', 'id')->all());

        try {
            $toggles = $this->api($admin)->getJson($this->url('alpha', 'api/v1/admin/module-switches'))->assertOk()->json('data');
            $products = collect($toggles)->firstWhere('key', 'products');
            $this->assertNotNull($products);

            $this->api($admin)->patchJson($this->url('alpha', 'api/v1/admin/module-switches'), ['off' => ['products']])->assertOk();
            $this->assertFalse(collect($this->api($admin)->getJson($this->url('alpha', 'api/v1/admin/module-switches'))->json('data'))->firstWhere('key', 'products')['active']);

            $this->api($admin)->patchJson($this->url('alpha', 'api/v1/admin/module-switches'), ['on' => ['products']])->assertOk();
            $this->assertTrue(collect($this->api($admin)->getJson($this->url('alpha', 'api/v1/admin/module-switches'))->json('data'))->firstWhere('key', 'products')['active']);

            $this->api($admin)->putJson($this->url('alpha', 'api/v1/admin/module-switches'), ['modules' => ['no-such-module']])->assertStatus(422);

            $plain = $this->token('alpha', $this->tenantUser('alpha'), ['settings:write']);
            $this->api($plain)->getJson($this->url('alpha', 'api/v1/admin/module-switches'))->assertForbidden();
        } finally {
            $this->inTenant('alpha', function () use ($before) {
                foreach ($before as $id => $active) {
                    PermissionCategory::whereKey($id)->update(['is_module_active' => $active]);
                }
            });
        }
    }

    public function test_users_are_created_updated_and_deleted(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $name = 'apiuser'.Str::lower(Str::random(6));

        $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/users'), [
            'first_name' => 'Api', 'last_name' => 'Tester', 'username' => $name, 'email' => "$name@example.com", 'pin' => $this->inTenant('alpha', fn () => User::generateUniquePin()),
            'password' => 'long-password', 'confirm-password' => 'long-password', 'roles' => ['Admin'],
        ])->assertCreated()->assertJsonMissingPath('data.password')->assertJsonMissingPath('data.pin')->json('data.id');

        try {
            $this->assertTrue($this->inTenant('alpha', fn () => User::find($id)->hasRole('Admin')));

            $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/users/$id"), ['last_name' => 'Changed'])
                ->assertOk()->assertJsonPath('data.last_name', 'Changed')->assertJsonPath('data.username', $name);
            $this->assertTrue($this->inTenant('alpha', fn () => User::find($id)->hasRole('Admin')));

            $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/users'), ['first_name' => 'x', 'username' => $name, 'email' => 'bad'])
                ->assertStatus(422)->assertJsonValidationErrors(['username', 'email', 'password', 'roles'], 'errors');

            $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/users/$id"))->assertOk();

            // A user already on the site (even removed, in any letter case) cannot be added again.
            foreach (['admin@alpha.test', strtoupper("$name@example.com")] as $email) {
                $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/users'), [
                    'first_name' => 'Again', 'last_name' => 'Tester', 'username' => $name.'x', 'email' => $email, 'pin' => $this->inTenant('alpha', fn () => User::generateUniquePin()),
                    'password' => 'long-password', 'confirm-password' => 'long-password', 'roles' => ['Admin'],
                ])->assertStatus(422)->assertJsonValidationErrors(['email'], 'errors');
            }
        } finally {
            $this->inTenant('alpha', fn () => User::withTrashed()->whereKey($id)->forceDelete());
        }
    }

    public function test_only_a_super_admin_gives_the_super_admin_role(): void
    {
        $actor = $this->tenantUser('alpha', null, ['user-list', 'user-create', 'user-edit', 'user-delete']);
        $token = $this->token('alpha', $actor, ['admin:read', 'admin:write']);
        $name = 'apiuser'.Str::lower(Str::random(6));

        $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/users'), [
            'first_name' => 'Api', 'last_name' => 'Tester', 'username' => $name, 'email' => "$name@example.com", 'pin' => $this->inTenant('alpha', fn () => User::generateUniquePin()),
            'password' => 'long-password', 'confirm-password' => 'long-password', 'roles' => ['Super Admin'],
        ])->assertStatus(422)->assertJsonValidationErrors('roles', 'errors');

        $superAdmin = $this->tenantUser('alpha', 'Super Admin');
        $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/users/{$superAdmin->id}"), ['last_name' => 'x'])->assertForbidden();
        $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/users/{$superAdmin->id}"))->assertForbidden();
        $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/users/{$actor->id}"))->assertStatus(409);
    }

    public function test_roles_are_created_updated_and_deleted(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $name = 'Api role '.Str::random(5);

        $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/roles'), ['name' => $name, 'permission' => ['user-list', 'brand-list']])
            ->assertCreated()->assertJsonPath('data.name', $name)->json('data.id');

        try {
            $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/roles/$id"), ['permission' => ['brand-list']])->assertOk();
            $this->assertSame(['brand-list'], $this->inTenant('alpha', fn () => Role::findById($id, 'web')->permissions->pluck('name')->all()));

            $member = $this->tenantUser('alpha', $name);
            $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/roles/$id"))->assertStatus(409);
            $this->inTenant('alpha', fn () => $member->removeRole($name));

            $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/roles/$id"))->assertOk();
        } finally {
            $this->inTenant('alpha', fn () => Role::where('name', $name)->delete());
        }
    }

    public function test_a_task_is_moved_to_another_status(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $was = $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->value('is_module_active'));
        $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => 1]));

        try {
            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/project-tasks/999999/status'), ['status_id' => 1])->assertNotFound();
            $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/projects?filter[mine]=1'))->assertOk();
        } finally {
            $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => $was]));
        }
    }

    public function test_platform_signup_is_public_when_enabled(): void
    {
        $central = 'http://'.config('tenancy.central_domains')[0].'/api/platform/v1';

        config(['platform.signup.enabled' => false]);
        $this->api()->postJson("$central/signup", [])->assertNotFound();

        config(['platform.signup.enabled' => true]);
        $this->withoutMiddleware(ThrottleRequests::class);
        Queue::fake();
        $this->api()->getJson("$central/signup/check?subdomain=alpha")->assertOk()->assertJsonPath('data.available', false);
        $this->api()->postJson("$central/signup", ['name' => 'x', 'subdomain' => 'Bad Name!', 'email' => 'no'])->assertStatus(422);
        $subdomain = 'newsite'.random_int(100, 999);
        $this->api()->postJson("$central/signup", ['name' => 'New Site', 'subdomain' => $subdomain, 'email' => 'owner@example.com', 'terms' => true])
            ->assertStatus(202)->assertJsonPath('data.status', 'awaiting_approval');
        // Nothing is created until a platform admin approves the request.
        Queue::assertNotPushed(ProvisionTenant::class);
        PlatformSignup::where('subdomain', $subdomain)->delete();
    }
}
