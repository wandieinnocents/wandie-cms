<?php

namespace Tests\Feature\Platform;

use App\Models\CentralUser;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Tests\TenancyTestCase;

class PlatformApiTest extends TenancyTestCase
{
    private function platform(string $path): string
    {
        return 'http://'.self::BASE.'/api/platform/v1/'.ltrim($path, '/');
    }

    private function platformToken(array $abilities = ['*']): string
    {
        return $this->platformAdmin()->createToken('test', $abilities)->plainTextToken;
    }

    public function test_a_token_is_issued_to_active_platform_admins_only(): void
    {
        $admin = $this->platformAdmin();

        $this->api()->postJson($this->platform('auth/token'), [
            'email' => $admin->email, 'password' => 'secret-password', 'device_name' => 'phpunit', 'abilities' => ['tenants:read'],
        ])->assertCreated()->assertJsonPath('data.abilities', ['tenants:read']);

        $this->api()->postJson($this->platform('auth/token'), [
            'email' => $admin->email, 'password' => 'wrong', 'device_name' => 'phpunit',
        ])->assertStatus(422);

        $disabled = CentralUser::query()->firstOrCreate(
            ['email' => 'platform-disabled@example.com'],
            ['name' => 'Disabled', 'password' => bcrypt('secret-password'), 'is_active' => false]
        );
        $this->api()->postJson($this->platform('auth/token'), [
            'email' => $disabled->email, 'password' => 'secret-password', 'device_name' => 'phpunit',
        ])->assertStatus(422);
    }

    public function test_platform_and_site_tokens_do_not_cross(): void
    {
        $platform = $this->platformToken();
        $site = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'));

        $this->api($platform)->getJson($this->platform('me'))->assertOk();
        $this->api($platform)->getJson($this->url('alpha', 'api/v1/me'))->assertUnauthorized();
        $this->api($site)->getJson($this->platform('tenants'))->assertUnauthorized();
    }

    public function test_the_platform_api_is_not_served_on_site_hosts(): void
    {
        $this->api($this->platformToken())->getJson($this->url('alpha', 'api/platform/v1/tenants'))->assertNotFound();
    }

    public function test_sites_are_listed_and_shown(): void
    {
        $token = $this->platformToken(['tenants:read']);

        $ids = collect($this->api($token)->getJson($this->platform('tenants?per_page=100'))->assertOk()->json('data'))->pluck('id');
        $this->assertContains('alpha', $ids);
        $this->assertContains('beta', $ids);

        $this->api($token)->getJson($this->platform('tenants/alpha'))
            ->assertOk()
            ->assertJsonPath('data.id', 'alpha')
            ->assertJsonStructure(['data' => ['domains', 'pending_domains', 'limits', 'usage', 'api_url']]);

        $this->api($token)->getJson($this->platform('tenants/nope'))->assertNotFound();
        $this->api($token)->getJson($this->platform('plans'))->assertOk()->assertJsonFragment(['key' => 'unlimited']);
    }

    public function test_a_read_token_cannot_change_sites(): void
    {
        $this->api($this->platformToken(['tenants:read']))
            ->postJson($this->platform('tenants/alpha/suspend'))->assertForbidden();
        $this->api($this->platformToken(['geography:write']))
            ->getJson($this->platform('tenants'))->assertForbidden();
    }

    public function test_suspending_through_the_api_closes_the_site(): void
    {
        $token = $this->platformToken(['tenants:write']);

        try {
            $this->api($token)->postJson($this->platform('tenants/beta/suspend'))->assertOk()->assertJsonPath('data.status', 'suspended');
            $this->api()->getJson($this->url('beta', 'api/v1/site'))->assertForbidden();
        } finally {
            $this->api($token)->postJson($this->platform('tenants/beta/activate'))->assertOk()->assertJsonPath('data.status', 'active');
        }

        $this->api()->getJson($this->url('beta', 'api/v1/site'))->assertOk();
    }

    public function test_site_details_are_updated_partially(): void
    {
        $token = $this->platformToken();
        $tenant = $this->tenant('beta');
        $before = ['name' => $tenant->name, 'contact_email' => $tenant->contact_email];

        try {
            $this->api($token)->patchJson($this->platform('tenants/beta'), ['contact_email' => 'ops@beta.test'])
                ->assertOk()
                ->assertJsonPath('data.contact_email', 'ops@beta.test')
                ->assertJsonPath('data.name', $before['name']);
        } finally {
            $tenant = Tenant::find('beta');
            $tenant->contact_email = $before['contact_email'];
            $tenant->save();
        }
    }

    public function test_provisioning_validates_the_subdomain_and_delete_needs_confirmation(): void
    {
        $token = $this->platformToken();

        $this->api($token)->postJson($this->platform('tenants'), [
            'name' => 'Reserved', 'subdomain' => 'admin', 'admin_email' => 'x@example.com',
        ])->assertStatus(422)->assertJsonStructure(['errors' => ['subdomain']]);

        $this->api($token)->postJson($this->platform('tenants'), [
            'name' => 'Taken', 'subdomain' => 'alpha', 'admin_email' => 'x@example.com',
        ])->assertStatus(422);

        // A valid request creates nothing yet: it waits for approval.
        $this->api($token)->postJson($this->platform('tenants'), [
            'name' => 'Via Api', 'subdomain' => 'via-api', 'admin_email' => 'x@example.com', 'admin_password' => 'Chosen22#pass',
        ])->assertStatus(202)->assertJsonPath('data.status', 'awaiting_approval')->assertJsonPath('data.source', 'api')->assertJsonMissingPath('data.admin_password');
        $this->assertNull(Tenant::find('via-api'));
        PlatformSignup::where('subdomain', 'via-api')->delete();

        $this->api($token)->deleteJson($this->platform('tenants/beta'), ['confirm_id' => 'alpha'])->assertStatus(422);
        $this->assertNotNull(Tenant::find('beta'));
    }

    public function test_geography_is_managed_on_the_platform_and_read_by_sites(): void
    {
        $token = $this->platformToken(['geography:write']);
        $name = 'Testland '.uniqid();

        $id = $this->api($token)->postJson($this->platform('geography/countries'), ['country_name' => $name, 'country_code' => 'TL'])
            ->assertCreated()->assertJsonPath('data.name', $name)->json('data.id');

        try {
            $this->api($token)->patchJson($this->platform("geography/countries/$id"), ['country_code' => 'TX'])
                ->assertOk()->assertJsonPath('data.country_code', 'TX')->assertJsonPath('data.name', $name);

            $this->api()->getJson($this->url('alpha', "api/v1/geography/countries/$id"))
                ->assertOk()->assertJsonPath('data.name', $name);
            $this->api()->postJson($this->url('alpha', 'api/v1/geography/countries'), ['country_name' => 'x'])
                ->assertStatus(405);

            $this->api($this->platformToken(['geography:read']))
                ->deleteJson($this->platform("geography/countries/$id"))->assertForbidden();
            $this->api($token)->deleteJson($this->platform("geography/countries/$id"))->assertOk();
        } finally {
            DB::connection('central')->table('countries')->where('id', $id)->delete();
        }
    }
}
