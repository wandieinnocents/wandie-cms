<?php

namespace Tests\Feature\Api;

use App\Models\Goal;
use Tests\TenancyTestCase;

class ApiAuthenticationTest extends TenancyTestCase
{
    public function test_a_token_is_issued_for_valid_credentials_only(): void
    {
        $this->api()->postJson($this->url('alpha', 'api/v1/auth/token'), [
            'email' => 'admin@alpha.test', 'password' => 'secret-password', 'device_name' => 'phpunit',
        ])->assertCreated()->assertJsonStructure(['data' => ['token', 'user']]);

        $this->api()->postJson($this->url('alpha', 'api/v1/auth/token'), [
            'email' => 'admin@alpha.test', 'password' => 'wrong', 'device_name' => 'phpunit',
        ])->assertStatus(422);
    }

    public function test_a_token_only_works_on_the_site_that_issued_it(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'));

        $this->api($token)->getJson($this->url('alpha', 'api/v1/me'))->assertOk();
        $this->api($token)->getJson($this->url('beta', 'api/v1/me'))->assertUnauthorized();
    }

    public function test_writes_need_a_token(): void
    {
        $this->api()->postJson($this->url('alpha', 'api/v1/goals'), ['title' => 'x'])->assertUnauthorized();
    }

    public function test_writes_need_the_token_ability(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['faqs:write']);

        $this->api($token)->postJson($this->url('alpha', 'api/v1/goals'), ['title' => 'x'])->assertForbidden();
    }

    public function test_writes_need_the_user_permission(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha'), ['goals:write']);

        $this->api($token)->postJson($this->url('alpha', 'api/v1/goals'), ['title' => 'x'])->assertForbidden();
    }

    public function test_a_permitted_write_creates_the_record_in_that_site_only(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['goals:write']);
        $title = 'Api goal '.uniqid();

        $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/goals'), ['title' => $title, 'is_active' => true])
            ->assertCreated()->assertJsonPath('data.title', $title)->json('data.id');

        $this->api($token)->patchJson($this->url('alpha', "api/v1/goals/$id"), ['description' => 'Changed'])
            ->assertOk()->assertJsonPath('data.title', $title)->assertJsonPath('data.description', 'Changed');

        $this->assertTrue($this->inTenant('alpha', fn () => Goal::where('title', $title)->exists()));
        $this->assertFalse($this->inTenant('beta', fn () => Goal::where('title', $title)->exists()));

        $this->api($token)->deleteJson($this->url('alpha', "api/v1/goals/$id"))->assertOk();
        $this->inTenant('alpha', fn () => Goal::withTrashed()->whereKey($id)->forceDelete());
    }

    public function test_validation_errors_use_the_envelope(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['content:write']);

        $this->api($token)->postJson($this->url('alpha', 'api/v1/goals'), [])
            ->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonStructure(['errors' => ['title']]);
    }

    public function test_read_only_modules_refuse_writes(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['content:write']);

        $this->api($token)->postJson($this->url('alpha', 'api/v1/page-heroes'), ['title' => 'x'])->assertStatus(405);
    }
}
