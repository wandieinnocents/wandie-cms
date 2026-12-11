<?php

namespace Tests\Feature\Platform;

use App\Jobs\ProvisionTenant;
use App\Mail\SignupAwaitingApproval;
use App\Mail\SignupRejected;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TenancyTestCase;

/** Sign-ups wait for approval; the redesigned console, login and landing pages. */
class SignupApprovalAndConsoleTest extends TenancyTestCase
{
    private function console(string $path): string
    {
        return 'http://'.self::BASE.'/'.ltrim($path, '/');
    }

    private function signUp(string $subdomain): PlatformSignup
    {
        $this->post($this->console('signup'), ['name' => 'Spam Or Not', 'subdomain' => $subdomain, 'email' => 'person@example.com', 'terms' => '1'])
            ->assertRedirect($this->console('signup/done'));

        return PlatformSignup::where('subdomain', $subdomain)->firstOrFail();
    }

    public function test_a_signup_waits_for_approval_and_an_admin_approves_it(): void
    {
        config(['platform.signup.enabled' => true]);
        $this->withoutMiddleware(ThrottleRequests::class);
        Queue::fake();
        Mail::fake();
        $admin = $this->platformAdmin();
        $subdomain = 'approve'.random_int(1000, 9999);

        $signup = $this->signUp($subdomain);
        try {
            $this->assertSame(PlatformSignup::AWAITING_APPROVAL, $signup->status);
            Queue::assertNotPushed(ProvisionTenant::class);
            Mail::assertSent(SignupAwaitingApproval::class);

            // The address is held: nobody else may ask for it meanwhile.
            $this->getJson($this->console('signup/check?subdomain='.$subdomain))->assertJsonPath('available', false);

            $this->actingAs($admin, 'platform')->get($this->console('admin/signups'))
                ->assertOk()->assertSee('Spam Or Not')->assertSee('Approve');
            $this->actingAs($admin, 'platform')->get($this->console('admin'))->assertOk()->assertSee('Waiting for approval');

            $this->actingAs($admin, 'platform')->post($this->console("admin/signups/{$signup->id}/approve"), ['plan' => 'starter', 'note' => 'Checked by phone'])
                ->assertRedirect();
            Queue::assertPushed(ProvisionTenant::class, fn ($job) => $job->subdomain === $subdomain && $job->plan === 'starter' && $job->signupId === $signup->id);

            $signup->refresh();
            $this->assertSame(PlatformSignup::PENDING, $signup->status);
            $this->assertSame($admin->id, $signup->reviewed_by);
            $this->assertSame('Checked by phone', $signup->review_note);

            // Cannot be reviewed twice.
            $this->actingAs($admin, 'platform')->post($this->console("admin/signups/{$signup->id}/reject"))->assertSessionHasErrors('status');
        } finally {
            $signup->delete();
        }
    }

    public function test_a_rejected_signup_frees_its_address_and_is_told_why(): void
    {
        config(['platform.signup.enabled' => true]);
        $this->withoutMiddleware(ThrottleRequests::class);
        Queue::fake();
        Mail::fake();
        $subdomain = 'reject'.random_int(1000, 9999);

        $signup = $this->signUp($subdomain);
        try {
            $this->actingAs($this->platformAdmin(), 'platform')
                ->post($this->console("admin/signups/{$signup->id}/reject"), ['reason' => 'Could not verify the organisation.', 'notify' => '1'])
                ->assertRedirect();

            $this->assertSame(PlatformSignup::REJECTED, $signup->fresh()->status);
            Queue::assertNotPushed(ProvisionTenant::class);
            Mail::assertSent(SignupRejected::class, fn ($mail) => $mail->hasTo('person@example.com'));
            $this->getJson($this->console('signup/check?subdomain='.$subdomain))->assertJsonPath('available', true);
        } finally {
            $signup->delete();
        }
    }

    public function test_the_console_pages_render_with_the_sidebar(): void
    {
        $admin = $this->platformAdmin();
        foreach (['admin', 'admin/tenants', 'admin/tenants?status=active', 'admin/tenants/create', 'admin/tenants/alpha', 'admin/signups?status=all', 'admin/geography/districts'] as $page) {
            $this->actingAs($admin, 'platform')->get($this->console($page))->assertOk()->assertSee('class="sidebar"', false);
        }
    }

    public function test_a_platform_admin_can_sign_in_through_the_login_form(): void
    {
        // The activity-log package must not write its tenant-only `logs` table here.
        $admin = $this->platformAdmin();

        $this->post($this->console('/login'), ['email' => $admin->email, 'password' => 'secret-password'])
            ->assertRedirect(route('platform.dashboard'));
        $this->assertAuthenticatedAs($admin, 'platform');
    }

    public function test_creating_a_site_rejects_addresses_already_on_the_platform(): void
    {
        $admin = $this->platformAdmin();
        $beta = $this->tenant('beta');
        $beta->pending_domains = ['www.taken-example.com' => 'token'];
        $beta->save();
        PlatformSignup::create(['public_id' => (string) Str::uuid(), 'name' => 'Waiting', 'subdomain' => 'waiting-site',
            'email' => 'w@example.com', 'status' => PlatformSignup::AWAITING_APPROVAL]);
        $count = Tenant::count();

        $create = fn (array $data) => $this->actingAs($admin, 'platform')
            ->from($this->console('admin/tenants/create'))
            ->post($this->console('admin/tenants'), $data + ['name' => 'Dup', 'admin_name' => 'Site Administrator', 'admin_email' => 'dup@example.com',
                'admin_password' => 'Chosen22#pass', 'admin_password_confirmation' => 'Chosen22#pass']);

        $create(['subdomain' => 'alpha'])->assertSessionHasErrors(['subdomain' => 'alpha.'.self::BASE.' is already used by another site on the platform.']);
        $create(['subdomain' => 'waiting-site'])->assertSessionHasErrors('subdomain');
        $create(['subdomain' => 'fresh-site', 'custom_domain' => 'https://WWW.Taken-Example.com/'])->assertSessionHasErrors('custom_domain');
        $create(['subdomain' => 'fresh-site', 'custom_domain' => 'beta.'.self::BASE])->assertSessionHasErrors('custom_domain');

        $this->assertSame($count, Tenant::count(), 'No site is created when an address is taken.');
    }

    public function test_a_console_site_is_approved_first_and_gets_the_typed_admin_as_its_only_super_admin(): void
    {
        $admin = $this->platformAdmin();
        $form = ['name' => 'Typed Site', 'subdomain' => 'typed-site', 'admin_name' => 'Site Administrator',
            // The same person can be the Super Admin of several sites: alpha's admin email again.
            'admin_email' => 'admin@alpha.test', 'admin_password' => 'Chosen22#pass'];

        $this->actingAs($admin, 'platform')->post($this->console('admin/tenants'), $form + ['admin_password_confirmation' => 'nope'])
            ->assertSessionHasErrors('admin_password');

        PlatformSignup::where('subdomain', 'typed-site')->delete();

        try {
            // Requesting creates nothing: the site waits for approval like any sign-up.
            $this->actingAs($admin, 'platform')->post($this->console('admin/tenants'), $form + ['admin_password_confirmation' => 'Chosen22#pass'])
                ->assertSessionHasNoErrors()->assertRedirect($this->console('admin/signups?status=awaiting_approval'));
            $this->assertNull(Tenant::find('typed-site'));
            $request = PlatformSignup::where('subdomain', 'typed-site')->firstOrFail();
            $this->assertSame([PlatformSignup::AWAITING_APPROVAL, 'console', $admin->id], [$request->status, $request->source, $request->requested_by]);
            $this->assertNotSame('Chosen22#pass', $request->getRawOriginal('admin_password'), 'The chosen password is stored encrypted.');

            // The same address cannot be requested twice while it waits.
            $this->actingAs($admin, 'platform')->post($this->console('admin/tenants'), $form + ['admin_password_confirmation' => 'Chosen22#pass'])
                ->assertSessionHasErrors('subdomain');

            Mail::fake();
            $this->actingAs($admin, 'platform')->post($this->console("admin/signups/{$request->id}/approve"))->assertRedirect();
            $this->assertSame('ready', $request->fresh()->status);
            $this->assertNull($request->fresh()->getRawOriginal('admin_password'), 'The password is wiped once the site exists.');
            Mail::assertNothingSent();

            Tenant::findOrFail('typed-site')->run(function () {
                $users = User::all();
                $this->assertCount(1, $users, 'The typed admin is the only user.');
                $this->assertSame(['Site', 'Administrator'], [$users[0]->first_name, $users[0]->last_name]);
                $this->assertTrue(Hash::check('Chosen22#pass', $users[0]->password));
                $this->assertTrue($users[0]->hasRole('Super Admin'));
            });
        } finally {
            Tenant::find('typed-site')?->delete();
            PlatformSignup::where('subdomain', 'typed-site')->delete();
        }
    }

    public function test_public_pages_have_no_console_sidebar(): void
    {
        $this->get($this->console('/'))->assertOk()->assertSee('Request your site', false)->assertDontSee('class="sidebar"', false);
        $this->get($this->console('login'))->assertOk()->assertSee('Welcome back')->assertDontSee('class="sidebar"', false);

        $this->actingAs($this->platformAdmin(), 'platform')->get($this->console('/'))->assertRedirect(route('platform.dashboard'));
    }
}
