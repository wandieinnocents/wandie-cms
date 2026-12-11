<?php

namespace App\Services\Platform;

use App\Jobs\SendContentWebhook;
use App\Mail\TenantAdminCredentials;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Stancl\Tenancy\Database\Models\Domain;

/**
 * Platform operations on a tenant that both the platform console
 * (App\Http\Controllers\Admin) and the platform API
 * (App\Http\Controllers\Api\Platform) use, so the two never differ.
 */
class TenantManager
{
    public function __construct(
        private TenantProvisioner $provisioner,
        private DomainManager $domains,
    ) {}

    /** Validation rules for provisioning a site. */
    public static function provisionRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'subdomain' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'admin_name' => ['nullable', 'string', 'max:120'],
            'admin_email' => ['required', 'email', 'max:190'],
            // Optional: a strong password is generated when none is given.
            'admin_password' => ['nullable', 'string', Password::min(8)->letters()->numbers()],
            'custom_domain' => ['nullable', 'string', 'max:190', 'regex:/^(?!-)[a-z0-9.-]+\.[a-z]{2,}$/i'],
            'plan' => ['nullable', Rule::in(array_keys(config('plans.plans')))],
            'send_credentials' => ['nullable', 'boolean'],
        ];
    }

    public static function provisionMessages(): array
    {
        return [
            'subdomain.regex' => 'Use lowercase letters, numbers and single dashes only.',
            'custom_domain.regex' => 'Enter a bare domain such as www.example.com.',
        ];
    }

    /** Validation rules for a site's details. With $partial, every field is optional. */
    public static function settingsRules(bool $partial = false): array
    {
        return [
            'name' => [$partial ? 'sometimes' : 'required', 'string', 'max:120'],
            'plan' => ['nullable', Rule::in(array_keys(config('plans.plans')))],
            'contact_email' => ['nullable', 'email', 'max:190'],
            'frontend_url' => ['nullable', 'url', 'max:255'],
            'webhook_url' => ['nullable', 'url', 'max:255', 'starts_with:https://,http://'],
        ];
    }

    /**
     * Checks, before anything is created, that the subdomain and the custom domain are
     * not already used by a site, a pending domain or a sign-up awaiting approval.
     *
     * @throws ValidationException (keys: subdomain, custom_domain)
     */
    public function assertAvailable(array $data): void
    {
        $errors = [];

        try {
            $subdomain = $this->provisioner->normaliseSubdomain((string) ($data['subdomain'] ?? ''));
            $base = config('tenancy.central_domains')[0] ?? null;
            $address = $base ? "{$subdomain}.{$base}" : $subdomain;

            if (Domain::query()->where('domain', $subdomain)->exists() || Tenant::query()->whereKey($subdomain)->exists()) {
                $errors['subdomain'] = "{$address} is already used by another site on the platform.";
            } elseif (PlatformSignup::query()->where('subdomain', $subdomain)->whereIn('status', PlatformSignup::OPEN)->exists()) {
                $errors['subdomain'] = "{$address} has been requested in a sign-up that is waiting for approval.";
            }
        } catch (InvalidArgumentException) {
            $errors['subdomain'] = 'That subdomain is reserved by the platform. Choose another.';
        }

        if (! empty($data['custom_domain'])) {
            try {
                $this->domains->assertAvailable($data['custom_domain']);
            } catch (ValidationException $e) {
                $errors['custom_domain'] = collect($e->errors())->flatten()->first();
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    /**
     * Creates a site with its database and Super Admin. A custom domain is not
     * attached straight away: it waits for DNS verification.
     *
     * @return array{tenant: Tenant, admin_email: string, admin_password: string, domain: ?array, domain_error: ?string, emailed: bool}
     *
     * @throws ValidationException when the subdomain is taken or reserved
     */
    public function provision(array $data): array
    {
        $this->assertAvailable($data);

        try {
            $result = $this->provisioner->create(
                $data['name'],
                $data['subdomain'],
                $data['admin_email'],
                null,
                $data['admin_password'] ?? null,
                $data['plan'] ?? null,
                $data['admin_name'] ?? null,
            );
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['subdomain' => $e->getMessage()]);
        }

        $tenant = $result['tenant'];
        $tenant->update(['contact_email' => $result['admin_email']]);

        $domain = null;
        $domainError = null;
        if (! empty($data['custom_domain'])) {
            try {
                $name = $this->provisioner->normaliseDomain($data['custom_domain']);
                $domain = $this->domains->instructions($name, $this->domains->request($tenant, $name));
            } catch (ValidationException $e) {
                $domainError = collect($e->errors())->flatten()->first();
            }
        }

        $emailed = ! empty($data['send_credentials']);
        if ($emailed) {
            Mail::to($result['admin_email'])->send(new TenantAdminCredentials(
                $tenant->name, (string) $tenant->url('/login'), $result['admin_email'], $result['admin_password']
            ));
        }

        return $result + ['domain' => $domain, 'domain_error' => $domainError, 'emailed' => $emailed, 'password_chosen' => ! empty($data['admin_password'])];
    }

    /** Saves the fields present in $data (validated with settingsRules()). */
    public function updateSettings(Tenant $tenant, array $data): Tenant
    {
        if (array_key_exists('name', $data)) {
            $tenant->name = $data['name'];
        }
        if (array_key_exists('plan', $data)) {
            $tenant->plan = $data['plan'] ?: null;
        }
        if (array_key_exists('contact_email', $data)) {
            $tenant->contact_email = $data['contact_email'] ?: null;
        }
        if (array_key_exists('frontend_url', $data)) {
            $tenant->frontend_url = $data['frontend_url'] ? rtrim($data['frontend_url'], '/') : null;
        }
        if (array_key_exists('webhook_url', $data)) {
            $tenant->webhook_url = $data['webhook_url'] ?: null;
        }
        if ($tenant->webhook_url && ! $tenant->webhook_secret) {
            $tenant->webhook_secret = Str::random(40);
        }
        $tenant->save();

        return $tenant;
    }

    public function rotateWebhookSecret(Tenant $tenant): string
    {
        $tenant->webhook_secret = Str::random(40);
        $tenant->save();

        return $tenant->webhook_secret;
    }

    /**
     * Sends a "content.test" webhook right away.
     *
     * @throws ValidationException when no URL is set or the delivery fails
     */
    public function testWebhook(Tenant $tenant): void
    {
        if (! $tenant->webhook_url) {
            throw ValidationException::withMessages(['webhook_url' => 'Set a webhook URL first.']);
        }

        try {
            $tenant->run(fn () => SendContentWebhook::dispatchSync([
                'event' => 'content.test',
                'tenant' => $tenant->getTenantKey(),
                'type' => 'test',
                'action' => 'test',
                'id' => null,
                'slug' => null,
                'occurred_at' => now()->toIso8601String(),
            ]));
        } catch (\Throwable $e) {
            throw ValidationException::withMessages(['webhook_url' => 'The test webhook failed: '.Str::limit($e->getMessage(), 200)]);
        }
    }

    /**
     * Gives a site user (default: the first Super Admin) a new password and
     * optionally emails it.
     *
     * @return array{email: string, password: string, emailed: bool}
     *
     * @throws ValidationException when the user does not exist
     */
    public function resetPassword(Tenant $tenant, ?string $email, bool $sendEmail): array
    {
        try {
            $credentials = $this->provisioner->resetAdminPassword($tenant, $email ?: null);
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages(['email' => $e->getMessage()]);
        }

        if ($sendEmail) {
            Mail::to($credentials['email'])->send(new TenantAdminCredentials(
                $tenant->name, (string) $tenant->url('/login'), $credentials['email'], $credentials['password'], isReset: true
            ));
        }

        return $credentials + ['emailed' => $sendEmail];
    }
}
