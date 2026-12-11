<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TenancyTestCase;

/** The client's API access page and the API access card on the console's site page. */
class ApiAccessPageTest extends TenancyTestCase
{
    private function console(string $path): string
    {
        return 'http://'.self::BASE.'/'.ltrim($path, '/');
    }

    public function test_a_site_admin_sees_connection_details_creates_and_revokes_a_token(): void
    {
        $admin = $this->tenantUser('alpha', 'Super Admin');

        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-access'))
            ->assertOk()->assertSee('API base URL')->assertSee('alpha.'.self::BASE.'/api/v1', false)->assertSee('Create a token');

        $response = $this->actingAs($admin)->post($this->url('alpha', 'admin/api-access/tokens'), ['name' => 'Next site', 'preset' => 'content_read', 'expires_in_days' => 30]);
        $plain = session('new_token')['token'];
        $response->assertRedirect();

        $token = $this->inTenant('alpha', fn () => PersonalAccessToken::findToken($plain));
        $this->assertSame(['content:read', 'settings:read'], $token->abilities);
        $this->assertSame($admin->id, (int) $token->tokenable_id);

        // The new token works against the API, and is listed (without its secret) afterwards.
        $this->api($plain)->getJson($this->url('alpha', 'api/v1/me'))->assertOk();
        $page = fn () => $this->actingAs($admin)->get($this->url('alpha', 'admin/api-access'));
        $page()->assertSee($plain); // shown once, right after it is created
        $page()->assertSee('Next site')->assertSee('Read website content')->assertDontSee($plain);

        $this->actingAs($admin)->delete($this->url('alpha', "admin/api-access/tokens/{$token->id}"))->assertRedirect();
        $this->assertNull($this->inTenant('alpha', fn () => PersonalAccessToken::find($token->id)));
    }

    public function test_the_super_admin_menu_holds_api_access_and_shows_in_the_sidebar(): void
    {
        $superAdmin = $this->tenantUser('alpha', 'Super Admin');

        $this->actingAs($superAdmin)->get($this->url('alpha', 'admin/dashboard'))
            ->assertOk()->assertSee('admin/menu/super-admin', false)->assertSee('Super Admin');
        $this->actingAs($superAdmin)->get($this->url('alpha', 'admin/menu/super-admin'))
            ->assertOk()->assertSee('API Access &amp; Tokens', false)->assertSee('admin/api-access', false);
    }

    public function test_only_a_super_admin_opens_the_api_access_page(): void
    {
        $this->actingAs($this->tenantUser('alpha', null, ['user-list']))->get($this->url('alpha', 'admin/api-access'))->assertForbidden();
        $admin = $this->tenantUser('alpha', 'Admin');
        $this->actingAs($admin)->get($this->url('alpha', 'admin/api-access'))->assertForbidden();
        $this->actingAs($admin)->post($this->url('alpha', 'admin/api-access/tokens'), ['name' => 'x', 'preset' => 'full'])->assertForbidden();
        $this->actingAs($admin)->get($this->url('alpha', 'admin/menu/administration'))->assertOk()->assertDontSee('API Access')->assertDontSee('admin/menu/super-admin');
        $this->actingAs($admin)->get($this->url('alpha', 'admin/menu/super-admin'))->assertForbidden();
    }

    public function test_the_console_shows_a_sites_api_access_and_creates_a_token_for_its_super_admin(): void
    {
        $admin = $this->platformAdmin();

        $this->actingAs($admin, 'platform')->get($this->console('admin/tenants/alpha'))
            ->assertOk()->assertSee('API access')->assertSee('alpha.'.self::BASE.'/api/v1', false);

        $this->actingAs($admin, 'platform')->post($this->console('admin/tenants/alpha/api-tokens'), ['name' => 'Agency build', 'preset' => 'full'])
            ->assertRedirect();
        $plain = session('new_token')['token'];

        $token = $this->inTenant('alpha', fn () => PersonalAccessToken::findToken($plain));
        $this->assertSame(['*'], $token->abilities);
        $this->assertTrue($this->inTenant('alpha', fn () => User::find($token->tokenable_id)->hasRole('Super Admin')));

        $page = fn () => $this->actingAs($admin, 'platform')->get($this->console('admin/tenants/alpha'));
        $page()->assertSee($plain); // shown once, right after it is created
        $page()->assertSee('Agency build')->assertDontSee($plain);

        $this->actingAs($admin, 'platform')->delete($this->console("admin/tenants/alpha/api-tokens/{$token->id}"))->assertRedirect();
        $this->assertNull($this->inTenant('alpha', fn () => PersonalAccessToken::find($token->id)));
    }
}
