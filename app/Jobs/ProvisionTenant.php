<?php

namespace App\Jobs;

use App\Mail\TenantAdminCredentials;
use App\Models\PlatformSignup;
use App\Services\Platform\PlatformAudit;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Creates a tenant in the background (database, migrations, seed data, admin)
 * and emails the admin their sign-in details. Used by self-service sign-up,
 * where creating a database is too slow to do during the web request.
 * Progress is kept on the sign-up (platform_signups): ready, email_failed or failed.
 */
class ProvisionTenant implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public int $tries = 1; // a half-made tenant is rolled back by the provisioner; do not retry blindly

    public int $timeout = 600;

    public function __construct(
        public string $name,
        public string $subdomain,
        public string $adminEmail,
        public ?string $plan = null,
        public ?int $signupId = null,
    ) {}

    public function handle(TenantProvisioner $provisioner, PlatformAudit $audit): void
    {
        $result = $provisioner->create($this->name, $this->subdomain, $this->adminEmail, null, null, $this->plan);
        $tenant = $result['tenant'];
        $tenant->update(['contact_email' => $this->adminEmail]);
        $this->mark('ready', null, (string) $tenant->getTenantKey());
        $audit->record('signup.provisioned', (string) $tenant->getTenantKey(), ['signup_id' => $this->signupId], actor: $this->adminEmail);

        try {
            Mail::to($this->adminEmail)->send(new TenantAdminCredentials(
                $this->name,
                (string) $tenant->url('/login'),
                $result['admin_email'],
                $result['admin_password'],
            ));
        } catch (\Throwable $e) {
            // The site exists; only the email did not go out. A platform admin resets the
            // password (which can email new details) for this sign-up.
            Log::error("Sign-up email for {$tenant->getTenantKey()} failed: ".$e->getMessage());
            $this->mark('email_failed', 'The site was created but the sign-in email could not be sent: '.$e->getMessage(), (string) $tenant->getTenantKey());
            $audit->record('signup.email_failed', (string) $tenant->getTenantKey(), ['signup_id' => $this->signupId], actor: $this->adminEmail);
        }
    }

    /** The job gave up (the provisioner has rolled back the half-made site). */
    public function failed(\Throwable $e): void
    {
        $this->mark('failed', $e->getMessage());
        app(PlatformAudit::class)->record('signup.failed', null, ['signup_id' => $this->signupId, 'subdomain' => $this->subdomain], actor: $this->adminEmail);
    }

    private function mark(string $status, ?string $error = null, ?string $tenantId = null): void
    {
        if (! $this->signupId) {
            return;
        }

        $values = ['status' => $status, 'error' => $error];
        if ($tenantId !== null) {
            $values['tenant_id'] = $tenantId;
        }
        PlatformSignup::whereKey($this->signupId)->update($values);
    }
}
