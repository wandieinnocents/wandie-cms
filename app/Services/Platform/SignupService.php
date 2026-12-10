<?php

namespace App\Services\Platform;

use App\Jobs\ProvisionTenant;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Models\Domain;

/**
 * Self-service sign-up (SIGNUP_ENABLED=true). Shared by the sign-up page on the
 * central domain and POST /api/platform/v1/signup. The site is created by a queued
 * job (ProvisionTenant) and the sign-in details are emailed. Each sign-up is kept
 * in platform_signups with its progress (pending, ready, email_failed, failed),
 * which the sign-up page can poll and platform admins can list.
 */
class SignupService
{
    public function __construct(private TenantProvisioner $provisioner, private PlatformAudit $audit) {}

    public function enabled(): bool
    {
        return (bool) config('platform.signup.enabled');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'subdomain' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/'],
            'email' => ['required', 'email', 'max:190'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'subdomain.regex' => 'Use lowercase letters, numbers and single dashes only.',
            'terms.accepted' => 'Please accept the terms to continue.',
        ];
    }

    /**
     * Validates and queues the new site. Returns the full address it will get.
     *
     * @throws ValidationException
     */
    public function start(array $input, ?string $ip = null): array
    {
        $data = Validator::make($input, $this->rules(), $this->messages())->validate();

        try {
            $subdomain = $this->provisioner->normaliseSubdomain($data['subdomain']);
            $this->provisioner->assertDomainAvailable($subdomain);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['subdomain' => 'That address is taken. Try another.']);
        }

        $signup = PlatformSignup::create([
            'public_id' => (string) Str::uuid(),
            'name' => $data['name'],
            'subdomain' => $subdomain,
            'email' => $data['email'],
            'status' => 'pending',
            'ip_address' => $ip,
        ]);
        $this->audit->record('signup.store', null, ['signup_id' => $signup->id, 'subdomain' => $subdomain], via: 'api', ip: $ip, actor: $data['email']);

        ProvisionTenant::dispatch($data['name'], $subdomain, $data['email'], config('plans.signup_plan'), $signup->id);

        return $this->present($signup->fresh());
    }

    /** What the person who signed up may see (no error details, no other sign-ups). */
    public function present(PlatformSignup $signup, bool $admin = false): array
    {
        $tenant = $signup->status === 'ready' || $signup->status === 'email_failed' ? Tenant::find($signup->tenant_id) : null;

        return [
            'id' => $signup->public_id,
            'status' => $signup->status,
            'email' => $signup->email,
            'domain' => $signup->subdomain,
            'login_url' => $tenant ? (string) $tenant->url('/login') : null,
            'created_at' => $signup->created_at?->toIso8601String(),
        ] + ($admin ? [
            'name' => $signup->name,
            'tenant_id' => $signup->tenant_id,
            'error' => $signup->error,
            'ip_address' => $signup->ip_address,
            'updated_at' => $signup->updated_at?->toIso8601String(),
        ] : []);
    }

    public function findPublic(string $publicId): ?PlatformSignup
    {
        return Str::isUuid($publicId) ? PlatformSignup::where('public_id', $publicId)->first() : null;
    }

    /** Is this subdomain free? */
    public function check(string $subdomain): array
    {
        try {
            $subdomain = $this->provisioner->normaliseSubdomain($subdomain);
        } catch (\InvalidArgumentException $e) {
            return ['available' => false];
        }

        $taken = Domain::query()->where('domain', $subdomain)->exists() || Tenant::query()->whereKey($subdomain)->exists();

        return ['available' => ! $taken, 'subdomain' => $subdomain];
    }
}
