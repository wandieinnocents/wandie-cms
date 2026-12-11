<?php

namespace App\Services\Platform;

use App\Jobs\ProvisionTenant;
use App\Mail\SignupAwaitingApproval;
use App\Mail\SignupRejected;
use App\Models\CentralUser;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Models\Domain;

/**
 * Self-service sign-up (SIGNUP_ENABLED=true). Shared by the sign-up page on the
 * central domain and POST /api/platform/v1/signup.
 *
 * A sign-up only asks for a site: it waits as "awaiting_approval" and nothing is
 * created (no database, no admin) until a platform admin approves it in the console
 * or through the platform API, which keeps out spam and abuse. Approving queues
 * ProvisionTenant (status "pending", then "ready", "email_failed" or "failed") and
 * the sign-in details are emailed; rejecting emails the reason. Each sign-up is kept
 * in platform_signups, which the sign-up page can poll and platform admins can list.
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
     * Validates and records the request for a platform admin to review.
     * Nothing is created until it is approved.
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
        if ($this->heldBySignup($subdomain)) {
            throw ValidationException::withMessages(['subdomain' => 'That address is taken. Try another.']);
        }

        $signup = PlatformSignup::create([
            'public_id' => (string) Str::uuid(),
            'name' => $data['name'],
            'subdomain' => $subdomain,
            'email' => $data['email'],
            'status' => PlatformSignup::AWAITING_APPROVAL,
            'ip_address' => $ip,
        ]);
        $this->audit->record('signup.store', null, ['signup_id' => $signup->id, 'subdomain' => $subdomain], via: 'api', ip: $ip, actor: $data['email']);
        $this->notifyAdmins($signup);

        return $this->present($signup->fresh());
    }

    /**
     * A platform admin asks for a site from the console or the platform API. Like a
     * self-service sign-up it waits for approval; nothing is created yet.
     *
     * @param  array  $data  validated with TenantManager::provisionRules()
     *
     * @throws ValidationException when the subdomain or custom domain is already on the platform
     */
    public function requestByAdmin(array $data, CentralUser $admin, string $source, ?string $ip = null): PlatformSignup
    {
        app(TenantManager::class)->assertAvailable($data);

        $signup = PlatformSignup::create([
            'public_id' => (string) Str::uuid(),
            'name' => $data['name'],
            'subdomain' => $this->provisioner->normaliseSubdomain($data['subdomain']),
            'custom_domain' => ! empty($data['custom_domain']) ? $this->provisioner->normaliseDomain($data['custom_domain']) : null,
            'email' => $data['admin_email'],
            'admin_name' => $data['admin_name'] ?? null,
            'admin_password' => $data['admin_password'] ?? null,
            'send_credentials' => (bool) ($data['send_credentials'] ?? false) || empty($data['admin_password']),
            'status' => PlatformSignup::AWAITING_APPROVAL,
            'source' => $source,
            'requested_by' => $admin->getKey(),
            'ip_address' => $ip,
        ]);
        $this->audit->record('signup.requested', null, ['signup_id' => $signup->id, 'subdomain' => $signup->subdomain], $admin, $source === PlatformSignup::SOURCE_API ? 'api' : 'console', $ip);
        $this->notifyAdmins($signup, except: $admin);

        return $signup;
    }

    /**
     * A platform admin approves the request: the site is created in the background
     * with $plan (default: the sign-up plan) and the sign-in details are emailed.
     *
     * @throws ValidationException when the request was already reviewed or its address was taken meanwhile
     */
    public function approve(PlatformSignup $signup, CentralUser $admin, ?string $plan = null, ?string $note = null): PlatformSignup
    {
        $this->assertAwaiting($signup);
        $plan = $plan ?: config('plans.default'); // plans are not offered yet: every site gets the default
        if (! array_key_exists($plan, config('plans.plans', []))) {
            throw ValidationException::withMessages(['plan' => 'Unknown plan.']);
        }
        try {
            $this->provisioner->assertDomainAvailable($signup->subdomain);
        } catch (\InvalidArgumentException $e) {
            throw ValidationException::withMessages(['subdomain' => "The address {$signup->subdomain} is no longer free. Reject this request and ask for another address."]);
        }

        $signup->update([
            'status' => PlatformSignup::PENDING,
            'plan' => $plan,
            'reviewed_by' => $admin->getKey(),
            'reviewed_at' => now(),
            'review_note' => $note,
            'error' => null,
        ]);

        ProvisionTenant::dispatch($signup->name, $signup->subdomain, $signup->email, $plan, $signup->id);

        return $signup->fresh();
    }

    /** A platform admin refuses the request; the person is emailed (with $reason, when given). */
    public function reject(PlatformSignup $signup, CentralUser $admin, ?string $reason = null, bool $notify = true): PlatformSignup
    {
        $this->assertAwaiting($signup);
        // Only someone who signed up themselves is emailed; an admin's request is not.
        $notify = $notify && ! $signup->isFromAdmin();

        $signup->update([
            'admin_password' => null,
            'status' => PlatformSignup::REJECTED,
            'reviewed_by' => $admin->getKey(),
            'reviewed_at' => now(),
            'review_note' => $reason,
        ]);

        if ($notify) {
            try {
                Mail::to($signup->email)->send(new SignupRejected($signup));
            } catch (\Throwable $e) {
                Log::warning("Sign-up rejection email to {$signup->email} failed: ".$e->getMessage());
            }
        }

        return $signup->fresh();
    }

    public function awaitingCount(): int
    {
        return PlatformSignup::where('status', PlatformSignup::AWAITING_APPROVAL)->count();
    }

    private function assertAwaiting(PlatformSignup $signup): void
    {
        if (! $signup->isAwaitingApproval()) {
            throw ValidationException::withMessages(['status' => 'This sign-up was already reviewed ('.str_replace('_', ' ', $signup->status).').']);
        }
    }

    /** Another sign-up waiting for approval or being set up already asked for this address. */
    private function heldBySignup(string $subdomain): bool
    {
        return PlatformSignup::where('subdomain', $subdomain)->whereIn('status', PlatformSignup::OPEN)->exists();
    }

    /** Emails every active platform admin; a mail failure never stops the sign-up. */
    private function notifyAdmins(PlatformSignup $signup, ?CentralUser $except = null): void
    {
        $emails = CentralUser::query()->where('is_active', true)
            ->when($except, fn ($q) => $q->whereKeyNot($except->getKey()))
            ->pluck('email')->filter()->all();
        if ($emails === []) {
            return;
        }

        try {
            Mail::to($emails)->send(new SignupAwaitingApproval($signup, route('platform.signups.index', ['status' => PlatformSignup::AWAITING_APPROVAL])));
        } catch (\Throwable $e) {
            Log::warning('Sign-up approval email failed: '.$e->getMessage());
        }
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
            'message' => $this->statusMessage($signup->status),
            'created_at' => $signup->created_at?->toIso8601String(),
        ] + ($admin ? [
            'name' => $signup->name,
            'tenant_id' => $signup->tenant_id,
            'plan' => $signup->plan,
            'error' => $signup->error,
            'ip_address' => $signup->ip_address,
            'source' => $signup->source,
            'requested_by' => $signup->requester?->email,
            'admin_name' => $signup->admin_name,
            'custom_domain' => $signup->custom_domain,
            'reviewed_by' => $signup->reviewer?->email,
            'reviewed_at' => $signup->reviewed_at?->toIso8601String(),
            'review_note' => $signup->review_note,
            'updated_at' => $signup->updated_at?->toIso8601String(),
        ] : []);
    }

    /** What the person who signed up is told about each status. */
    public function statusMessage(string $status): string
    {
        return match ($status) {
            PlatformSignup::AWAITING_APPROVAL => 'Your request was received. We review every new site and email you once it is approved.',
            PlatformSignup::REJECTED => 'Your request was not approved. Check your email for details.',
            PlatformSignup::PENDING => 'Your request was approved. Your site is being created.',
            'ready' => 'Your site is ready. The sign-in details were emailed to you.',
            'email_failed' => 'Your site is ready. We will send you the sign-in details shortly.',
            default => 'Something went wrong while creating your site. We have been notified.',
        };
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

        $taken = Domain::query()->where('domain', $subdomain)->exists() || Tenant::query()->whereKey($subdomain)->exists()
            || $this->heldBySignup($subdomain);

        return ['available' => ! $taken, 'subdomain' => $subdomain];
    }
}
