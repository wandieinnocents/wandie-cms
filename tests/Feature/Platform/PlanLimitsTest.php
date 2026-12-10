<?php

namespace Tests\Feature\Platform;

use App\Services\Platform\PlanLimits;
use Illuminate\Validation\ValidationException;
use Tests\TenancyTestCase;

class PlanLimitsTest extends TenancyTestCase
{
    private function onPlan(string $plan, callable $test): void
    {
        $tenant = $this->tenant('beta');
        $previous = $tenant->plan;
        $tenant->plan = $plan;
        $tenant->save();

        try {
            $test();
        } finally {
            $tenant->plan = $previous;
            $tenant->save();
        }
    }

    public function test_starter_sites_cannot_change_content_through_the_api(): void
    {
        $token = $this->token('beta', $this->tenantUser('beta', 'Super Admin'), ['content:write']);

        $this->onPlan('starter', function () use ($token) {
            $this->api($token)->postJson($this->url('beta', 'api/v1/goals'), ['title' => 'x'])
                ->assertForbidden()
                ->assertJsonPath('message', 'Changing content through the API is not included in this plan.');
        });
    }

    public function test_starter_sites_do_not_get_the_shop_modules(): void
    {
        $token = $this->token('beta', $this->tenantUser('beta', 'Super Admin'), ['admin:read']);

        $this->onPlan('starter', function () use ($token) {
            $this->api($token)->getJson($this->url('beta', 'api/v1/admin/products'))->assertNotFound();
        });
        $this->api($token)->getJson($this->url('beta', 'api/v1/admin/products'))->assertOk();
    }

    public function test_user_limit(): void
    {
        foreach (range(1, 3) as $i) {
            $this->tenantUser('beta');
        }

        $this->onPlan('starter', function () {
            $this->inTenant('beta', function () {
                // The site now has more users than the starter plan's 3.
                $this->expectException(ValidationException::class);
                app(PlanLimits::class)->assertCanAddUser();
            });
        });
    }

    public function test_limits_follow_the_plan(): void
    {
        $limits = app(PlanLimits::class);
        $tenant = $this->tenant('beta');

        $this->onPlan('business', function () use ($limits, $tenant) {
            $tenant->refresh();
            $this->assertSame(2, $limits->limit('custom_domains', $tenant));
            $this->assertTrue($limits->allowsApiWrites($tenant));
        });
    }
}
