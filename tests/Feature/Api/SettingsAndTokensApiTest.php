<?php

namespace Tests\Feature\Api;

use App\Models\PageHero;
use App\Models\WebsiteSetting;
use Tests\TenancyTestCase;

class SettingsAndTokensApiTest extends TenancyTestCase
{
    public function test_a_token_can_be_limited_and_listed_and_revoked(): void
    {
        $user = $this->tenantUser('alpha', 'Super Admin');

        $this->api()->postJson($this->url('alpha', 'api/v1/auth/token'), [
            'email' => $user->email, 'password' => 'secret-password', 'device_name' => 'phpunit', 'abilities' => ['not-an-ability'],
        ])->assertStatus(422);

        $token = $this->api()->postJson($this->url('alpha', 'api/v1/auth/token'), [
            'email' => $user->email, 'password' => 'secret-password', 'device_name' => 'phpunit',
            'abilities' => ['blogs:write'], 'expires_in_days' => 30,
        ])->assertCreated()->assertJsonPath('data.abilities', ['blogs:write'])->json('data.token');

        $this->api($token)->getJson($this->url('alpha', 'api/v1/me'))->assertOk()->assertJsonPath('data.abilities', ['blogs:write']);
        $this->api($token)->postJson($this->url('alpha', 'api/v1/goals'), ['title' => 'x'])->assertForbidden();

        $other = $this->token('alpha', $user);
        $tokens = $this->api($token)->getJson($this->url('alpha', 'api/v1/auth/tokens'))->assertOk()->json('data');
        $this->assertCount(2, $tokens);
        $this->assertArrayNotHasKey('token', $tokens[0]);

        $otherId = (int) explode('|', $other)[0];
        $this->api($token)->deleteJson($this->url('alpha', "api/v1/auth/tokens/$otherId"))->assertOk();
        $this->api($other)->getJson($this->url('alpha', 'api/v1/me'))->assertUnauthorized();
    }

    public function test_settings_are_read_and_saved_partially(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['settings:write']);
        $before = $this->inTenant('alpha', fn () => WebsiteSetting::group('footer'));

        try {
            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/settings/footer'), ['about_text' => 'Kept'])->assertOk();
            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/settings/footer'), ['copyright_text' => '© Api test'])
                ->assertOk()
                ->assertJsonPath('data.copyright_text', '© Api test')
                ->assertJsonPath('data.about_text', 'Kept');

            $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/settings/footer'))->assertOk()->assertJsonPath('data.about_text', 'Kept');
            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/settings/contact'), ['company_email' => 'not-an-email'])->assertStatus(422);
            $this->assertContains('footer', array_column($this->api($token)->getJson($this->url('alpha', 'api/v1/admin/settings'))->json('data'), 'key'));
        } finally {
            $this->inTenant('alpha', fn () => WebsiteSetting::saveGroup('footer', $before + ['about_text' => null, 'copyright_text' => null]));
        }
    }

    public function test_settings_need_the_ability_and_permission(): void
    {
        $read = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['settings:read']);
        $this->api($read)->getJson($this->url('alpha', 'api/v1/admin/settings/footer'))->assertOk();
        $this->api($read)->patchJson($this->url('alpha', 'api/v1/admin/settings/footer'), ['about_text' => 'x'])->assertForbidden();

        $noPermission = $this->token('alpha', $this->tenantUser('alpha'), ['settings:write']);
        $this->api($noPermission)->getJson($this->url('alpha', 'api/v1/admin/settings/footer'))->assertForbidden();

        $this->api()->getJson($this->url('alpha', 'api/v1/admin/settings/footer'))->assertUnauthorized();
    }

    public function test_a_page_hero_is_updated_partially(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['content:write']);
        $before = $this->inTenant('alpha', fn () => PageHero::where('page', 'about')->first()?->getAttributes());

        try {
            $this->api($token)->putJson($this->url('alpha', 'api/v1/admin/page-heroes/about'), [
                'title' => 'About us', 'subtitle' => 'Kept subtitle', 'is_active' => true,
            ])->assertOk();

            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/page-heroes/about'), ['title' => 'Who we are'])
                ->assertOk()
                ->assertJsonPath('data.title', 'Who we are')
                ->assertJsonPath('data.subtitle', 'Kept subtitle')
                ->assertJsonPath('data.is_active', true);

            $pages = array_column($this->api($token)->getJson($this->url('alpha', 'api/v1/admin/page-heroes'))->assertOk()->json('data'), 'page');
            $this->assertContains('about', $pages);
            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/page-heroes/not_a_page'), ['title' => 'x'])->assertNotFound();
        } finally {
            $this->inTenant('alpha', function () use ($before) {
                $before
                    ? PageHero::where('page', 'about')->update(collect($before)->except(['id', 'created_at'])->all())
                    : PageHero::where('page', 'about')->delete();
            });
        }
    }
}
