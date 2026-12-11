<?php

namespace Tests\Feature\Api;

use App\Mail\ApiTokensExpiring;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TenancyTestCase;

/** Token expiry reminders, clean-up, prefix, rate limits and API security headers. */
class ApiSecurityTest extends TenancyTestCase
{
    public function test_super_admins_are_emailed_once_about_tokens_expiring_soon_and_old_ones_are_removed(): void
    {
        Mail::fake();
        $owner = $this->tenantUser('alpha', 'Super Admin');
        [$soon, $later, $old] = $this->inTenant('alpha', fn () => [
            $owner->createToken('Soon site', ['*'], now()->addDays(3))->accessToken->id,
            $owner->createToken('Later site', ['*'], now()->addDays(40))->accessToken->id,
            $owner->createToken('Old site', ['*'], now()->subDays(45))->accessToken->id,
        ]);

        try {
            $this->artisan('tenants:api-tokens', ['tenant' => ['alpha']])->assertSuccessful();

            Mail::assertSent(ApiTokensExpiring::class, fn ($mail) => $mail->hasTo($owner->email)
                && collect($mail->tokens)->pluck('name')->contains('Soon site')
                && ! collect($mail->tokens)->pluck('name')->contains('Later site'));
            $this->assertNull($this->inTenant('alpha', fn () => PersonalAccessToken::find($old)), 'Long-expired tokens are removed.');

            // Sent once per token.
            Mail::fake();
            $this->artisan('tenants:api-tokens', ['tenant' => ['alpha']])->assertSuccessful();
            Mail::assertNothingSent();

            // The API access page flags it.
            $this->actingAs($owner)->get($this->url('alpha', 'admin/api-access'))->assertSee('Expiring soon')->assertSee('within 7 days', false);
        } finally {
            $this->inTenant('alpha', fn () => PersonalAccessToken::query()->whereKey([$soon, $later, $old])->delete());
        }
    }

    public function test_new_tokens_carry_the_prefix_and_still_work(): void
    {
        $owner = $this->tenantUser('alpha', 'Super Admin');
        $plain = $this->inTenant('alpha', fn () => $owner->createToken('Prefixed')->plainTextToken);

        $this->assertMatchesRegularExpression('/^\d+\|wcms_/', $plain);
        $this->api($plain)->getJson($this->url('alpha', 'api/v1/me'))->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_anonymous_and_token_calls_have_separate_limits_per_site(): void
    {
        config(['api.rate_limits.anonymous' => 3, 'api.rate_limits.token' => 5]);
        RateLimiter::clear('ip|alpha.'.self::BASE.'|127.0.0.1');
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'));

        foreach (range(1, 3) as $i) {
            $this->getJson($this->url('alpha', 'api/v1/site'))->assertOk();
        }
        $this->getJson($this->url('alpha', 'api/v1/site'))->assertStatus(429);

        // Another site, and a token holder on the same address, are not blocked by that.
        $this->getJson($this->url('beta', 'api/v1/site'))->assertOk();
        $this->api($token)->getJson($this->url('alpha', 'api/v1/site'))->assertOk();
    }

    public function test_deleting_a_user_revokes_their_tokens(): void
    {
        $actor = $this->tenantUser('alpha', 'Super Admin');
        $user = $this->tenantUser('alpha', 'Admin');
        $tokenId = $this->inTenant('alpha', fn () => $user->createToken('Phone')->accessToken->id);

        $this->api($this->token('alpha', $actor, ['admin:write']))->deleteJson($this->url('alpha', "api/v1/admin/users/{$user->id}"))->assertOk();

        $this->assertNull($this->inTenant('alpha', fn () => PersonalAccessToken::find($tokenId)));
        $this->inTenant('alpha', fn () => User::withTrashed()->whereKey($user->id)->forceDelete());
    }
}
