<?php

namespace Tests\Feature\Api;

use App\Models\Brand;
use Tests\TenancyTestCase;

class AdminApiTest extends TenancyTestCase
{
    public function test_back_office_endpoints_need_a_token(): void
    {
        $this->api()->getJson($this->url('alpha', 'api/v1/admin/brands'))->assertUnauthorized();
    }

    public function test_the_user_needs_the_admin_screen_permission(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha'), ['admin:read']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/brands'))->assertForbidden();
    }

    public function test_a_read_token_cannot_write(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/brands'))->assertOk();
        $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/brands'), ['brand_name' => 'x'])->assertForbidden();
    }

    public function test_records_are_created_updated_and_deleted_in_their_own_site(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $name = 'Brand '.uniqid();

        $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/brands'), ['brand_name' => $name, 'brand_status' => 1])
            ->assertCreated()->assertJsonPath('data.brand_name', $name)->json('data.id');

        $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/brands/$id"), ['brand_description' => 'Changed'])
            ->assertOk()->assertJsonPath('data.brand_name', $name)->assertJsonPath('data.brand_description', 'Changed');

        $this->assertFalse($this->inTenant('beta', fn () => Brand::where('brand_name', $name)->exists()));

        $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/brands/$id"))->assertOk();
        $this->assertFalse($this->inTenant('alpha', fn () => Brand::where('brand_name', $name)->exists()));
        $this->inTenant('alpha', fn () => Brand::withTrashed()->whereKey($id)->forceDelete());
    }

    public function test_actions_a_module_does_not_offer_are_refused(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);

        // Contact inquiries arrive from the website form; the back office cannot create them.
        $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/contact-inquiries'), ['name' => 'x'])->assertStatus(405);
    }

    public function test_users_never_expose_secrets(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']);

        $user = $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/users?per_page=1'))->assertOk()->json('data.0');
        foreach (['password', 'pin', 'security_answer', 'remember_token'] as $secret) {
            $this->assertArrayNotHasKey($secret, $user);
        }
    }

    public function test_stock_reports_are_listed_and_served(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/reports/stock'))->assertOk();
        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/reports/stock/valuation'))->assertOk();
        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/reports/stock/nope'))->assertNotFound();
    }
}
