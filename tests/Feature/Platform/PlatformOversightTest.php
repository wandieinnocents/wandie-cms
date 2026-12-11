<?php

namespace Tests\Feature\Platform;

use App\Http\Middleware\VerifyCsrfToken;
use App\Jobs\ProvisionTenant;
use App\Models\PlatformAuditLog;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Queue;
use Tests\TenancyTestCase;

/** Platform tokens, the activity log, sign-up tracking and file clean-up on delete. */
class PlatformOversightTest extends TenancyTestCase
{
    private function platform(string $path): string
    {
        return 'http://'.self::BASE.'/api/platform/v1/'.ltrim($path, '/');
    }

    public function test_a_platform_admin_lists_and_revokes_their_tokens(): void
    {
        $admin = $this->platformAdmin();
        $current = $admin->createToken('current')->plainTextToken;
        $leaked = $admin->createToken('leaked');

        $tokens = $this->api($current)->getJson($this->platform('auth/tokens'))->assertOk()->json('data');
        $this->assertContains($leaked->accessToken->id, array_column($tokens, 'id'));
        $this->assertArrayNotHasKey('token', $tokens[0]);
        $this->assertTrue(collect($tokens)->firstWhere('name', 'current')['current']);

        $this->api($current)->deleteJson($this->platform('auth/tokens/'.$leaked->accessToken->id))->assertOk();
        $this->api($leaked->plainTextToken)->getJson($this->platform('me'))->assertUnauthorized();
        $this->api($current)->deleteJson($this->platform('auth/tokens/99999999'))->assertNotFound();
    }

    public function test_platform_changes_are_recorded_without_request_bodies(): void
    {
        $admin = $this->platformAdmin();
        $token = $admin->createToken('test')->plainTextToken;
        $since = PlatformAuditLog::max('id') ?? 0;

        try {
            $this->api($token)->postJson($this->platform('tenants/beta/suspend'))->assertOk();
            $this->api($token)->getJson($this->platform('tenants/beta'))->assertOk();     // reads are not logged
            $this->api($token)->postJson($this->platform('tenants/beta/reset-password'), ['email' => 'nobody@example.com'])->assertStatus(422); // failures are not logged
        } finally {
            $this->api($token)->postJson($this->platform('tenants/beta/activate'))->assertOk();
        }

        $logs = PlatformAuditLog::where('id', '>', $since)->orderBy('id')->get();
        $this->assertSame(['tenants.suspend', 'tenants.activate'], $logs->pluck('action')->all());
        $this->assertSame('beta', $logs[0]->tenant_id);
        $this->assertSame('api', $logs[0]->via);
        $this->assertSame($admin->email, $logs[0]->actor);

        $entries = $this->api($token)->getJson($this->platform('audit?filter[tenant]=beta&filter[action]=tenants.suspend'))->assertOk()->json('data');
        $this->assertSame('tenants.suspend', $entries[0]['action']);

        $this->api($admin->createToken('ro', ['tenants:read'])->plainTextToken)->getJson($this->platform('audit'))->assertForbidden();
    }

    public function test_console_changes_are_recorded_too(): void
    {
        $since = PlatformAuditLog::max('id') ?? 0;
        $admin = $this->platformAdmin();
        $this->withoutMiddleware(VerifyCsrfToken::class);

        try {
            $this->actingAs($admin, 'platform')->post('http://'.self::BASE.'/admin/tenants/beta/suspend')->assertRedirect();
        } finally {
            $this->actingAs($admin, 'platform')->post('http://'.self::BASE.'/admin/tenants/beta/activate')->assertRedirect();
        }

        $log = PlatformAuditLog::where('id', '>', $since)->orderBy('id')->first();
        $this->assertSame('tenants.suspend', $log->action);
        $this->assertSame('console', $log->via);
        $this->assertSame('beta', $log->tenant_id);
    }

    public function test_a_signup_can_be_followed_and_failures_are_listed(): void
    {
        config(['platform.signup.enabled' => true]);
        $this->withoutMiddleware(ThrottleRequests::class);
        Queue::fake();

        $subdomain = 'track'.random_int(1000, 9999);
        $signup = $this->api()->postJson($this->platform('signup'), ['name' => 'Tracked', 'subdomain' => $subdomain, 'email' => 'owner@example.com', 'terms' => true])
            ->assertStatus(202)->assertJsonPath('data.status', 'awaiting_approval')->json('data');

        try {
            Queue::assertNotPushed(ProvisionTenant::class);
            $this->api()->getJson($this->platform('signup/'.$signup['id']))->assertOk()->assertJsonPath('data.status', 'awaiting_approval')->assertJsonMissingPath('data.error');

            // A platform admin approves it through the API: now the site is queued.
            $writer = $this->platformAdmin()->createToken('test', ['tenants:write'])->plainTextToken;
            $this->api($writer)->postJson($this->platform('signups/'.$signup['id'].'/approve'), ['plan' => 'business'])
                ->assertStatus(202)->assertJsonPath('data.status', 'pending')->assertJsonPath('data.plan', 'business');
            Queue::assertPushed(ProvisionTenant::class, fn ($job) => $job->signupId !== null && $job->plan === 'business');
            $this->api($writer)->postJson($this->platform('signups/'.$signup['id'].'/approve'))->assertStatus(422); // already reviewed
            $this->api()->getJson($this->platform('signup/'.$signup['id']))->assertOk()->assertJsonPath('data.status', 'pending');
            $this->api()->getJson($this->platform('signup/00000000-0000-0000-0000-000000000000'))->assertNotFound();

            // The background job gives up.
            $record = PlatformSignup::where('public_id', $signup['id'])->first();
            (new ProvisionTenant('Tracked', $record->subdomain, 'owner@example.com', null, $record->id))->failed(new \RuntimeException('database server down'));

            $this->api()->getJson($this->platform('signup/'.$signup['id']))->assertOk()->assertJsonPath('data.status', 'failed');

            $token = $this->platformAdmin()->createToken('test', ['tenants:read'])->plainTextToken;
            $failed = $this->api($token)->getJson($this->platform('signups?filter[status]=failed'))->assertOk()->json('data');
            $row = collect($failed)->firstWhere('id', $signup['id']);
            $this->assertSame('database server down', $row['error']);
        } finally {
            PlatformSignup::where('public_id', $signup['id'])->delete();
        }
    }

    public function test_deleting_a_site_removes_its_files(): void
    {
        $tenant = new Tenant;
        $tenant->id = 'deleted-files-test';
        $uploads = public_path('uploads/tenants/deleted-files-test/website');
        $storage = base_path('storage/tenantdeleted-files-test/app');
        File::ensureDirectoryExists($uploads);
        File::ensureDirectoryExists($storage);
        File::put($uploads.'/photo.jpg', 'x');
        File::put($storage.'/cv.pdf', 'x');

        app(TenantProvisioner::class)->deleteFiles($tenant);

        $this->assertDirectoryDoesNotExist(public_path('uploads/tenants/deleted-files-test'));
        $this->assertDirectoryDoesNotExist(base_path('storage/tenantdeleted-files-test'));
        $this->assertDirectoryExists(public_path('uploads/tenants'));

        $odd = new Tenant;
        $odd->id = '../../etc';
        app(TenantProvisioner::class)->deleteFiles($odd); // ignored, no exception
    }
}
