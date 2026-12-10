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
