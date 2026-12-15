<?php

namespace Tests\Feature\Tenancy;

use Tests\TenancyTestCase;

class TenantResolutionTest extends TenancyTestCase
{
    public function test_each_subdomain_serves_its_own_site(): void
    {
        $this->api()->getJson($this->url('alpha', 'api/v1/site'))
            ->assertOk()->assertJsonPath('data.tenant_id', 'alpha');

        $this->api()->getJson($this->url('beta', 'api/v1/site'))
            ->assertOk()->assertJsonPath('data.tenant_id', 'beta');
    }

    public function test_unknown_host_is_not_found(): void
    {
        $this->api()->getJson('http://nobody.'.self::BASE.'/api/v1/site')->assertNotFound();
    }

    public function test_central_domain_does_not_serve_the_tenant_api(): void
    {
        $this->api()->getJson('http://'.self::BASE.'/api/v1/site')->assertNotFound();
    }

    public function test_central_landing_page_loads(): void
    {
        $this->get('http://'.self::BASE.'/')->assertOk();
    }

    public function test_site_address_shows_the_placeholder_page(): void
    {
        $tenant = $this->tenant('alpha');
        $tenant->update(['frontend_url' => null]);
        $this->get($this->url('alpha', '/'))->assertOk()->assertSee($tenant->name)->assertDontSee('Visit our website');

        tenancy()->end(); // the next request loads the site again
        $tenant->update(['frontend_url' => 'https://www.alpha.example']);
        try {
            $this->get($this->url('alpha', '/'))->assertOk()->assertSee('href="https://www.alpha.example"', false);
        } finally {
            $tenant->update(['frontend_url' => null]);
        }

        $this->get($this->url('alpha', 'shop'))->assertNotFound();
    }

    public function test_payment_result_page_loads(): void
    {
        $this->get($this->url('alpha', 'thank-you?payment=paid&order=ORD-1'))->assertOk()->assertSee('payment was received')->assertSee('ORD-1');
        $this->get($this->url('alpha', 'thank-you?payment=failed'))->assertOk()->assertSee('did not go through');
        $this->get($this->url('alpha', 'thank-you'))->assertOk()->assertSee('checking your payment');
    }

    public function test_suspended_site_is_refused(): void
    {
        $tenant = $this->tenant('beta');
        $tenant->update(['status' => 'suspended']);

        try {
            $this->api()->getJson($this->url('beta', 'api/v1/site'))->assertForbidden();
        } finally {
            $tenant->update(['status' => 'active']);
        }
    }
}
