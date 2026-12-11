<?php

namespace App\Services\Api;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

/**
 * What a separate front-end (React, Next.js, mobile) needs to connect to one site,
 * and the site's API tokens. Used by the client's admin (API access page) and by the
 * platform console (the site's page). Every method except connection() must run
 * inside the tenant: tokens live in the tenant's own database.
 */
class ApiAccessService
{
    /** Ready-made scopes, so nobody has to know ability names. */
    public const PRESETS = [
        'content_read' => [
            'label' => 'Read website content',
            'description' => 'For a public website: reads every content module, drafts included, and the site settings.',
            'abilities' => ['content:read', 'settings:read'],
        ],
        'content_write' => [
            'label' => 'Read and edit website content',
            'description' => 'For a custom editor or an app that publishes content and settings.',
            'abilities' => ['content:read', 'content:write', 'settings:read', 'settings:write'],
        ],
        'full' => [
            'label' => 'Full access',
            'description' => 'Everything the owner may do, including the shop and back office. Keep it on a server only.',
            'abilities' => ['*'],
        ],
    ];

    /** Addresses, webhook settings and documentation for one site. */
    public function connection(Tenant $tenant): array
    {
        $scheme = parse_url((string) config('app.url'), PHP_URL_SCHEME) ?: 'https';
        $base = config('tenancy.central_domains')[0] ?? 'localhost';
        $hosts = $tenant->domains()->orderBy('id')->pluck('domain')
            ->map(fn ($d) => str_contains($d, '.') ? $d : "{$d}.{$base}");

        // A verified custom domain is the address the client's front-end should use.
        $primary = $hosts->first(fn ($h) => ! str_ends_with($h, '.'.$base)) ?? $hosts->first();

        return [
            'base_url' => $primary ? "{$scheme}://{$primary}/api/v1" : null,
            'api_urls' => $hosts->map(fn ($h) => "{$scheme}://{$h}/api/v1")->values()->all(),
            'site_url' => $primary ? "{$scheme}://{$primary}" : null,
            'frontend_url' => $tenant->frontend_url,
            'webhook_url' => $tenant->webhook_url,
            'webhook_secret' => $tenant->webhook_url ? $tenant->webhook_secret : null,
            'public_endpoints' => ['/site', '/pages', '/blogs', '/events', '/services', '/projects', '/team-members', '/gallery', '/shop/catalog'],
        ];
    }

    /** Every token on the site, newest first, with its owner (never the secret). */
    public function tokens(): Collection
    {
        $tokens = PersonalAccessToken::query()->where('tokenable_type', (new User)->getMorphClass())->latest('id')->get();
        $owners = User::withTrashed()->whereIn('id', $tokens->pluck('tokenable_id')->unique())->get()->keyBy('id');

        return $tokens->map(fn (PersonalAccessToken $t) => [
            'id' => $t->id,
            'name' => $t->name,
            'owner' => $owners[$t->tokenable_id]?->email ?? 'removed user',
            'owner_id' => $t->tokenable_id,
            'scope' => $this->scopeLabel($t->abilities ?? []),
            'abilities' => $t->abilities ?? [],
            'last_used_at' => $t->last_used_at,
            'expires_at' => $t->expires_at,
            'expired' => $t->expires_at !== null && $t->expires_at->isPast(),
            'created_at' => $t->created_at,
        ]);
    }

    public static function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'preset' => ['required', Rule::in(array_keys(self::PRESETS))],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ];
    }

    /**
     * Creates a token owned by $owner. The plain-text token is returned once: only
     * its hash is stored.
     */
    public function create(User $owner, array $data): string
    {
        $preset = self::PRESETS[$data['preset']] ?? throw ValidationException::withMessages(['preset' => 'Choose what the token may do.']);
        $expires = ! empty($data['expires_in_days']) ? now()->addDays((int) $data['expires_in_days']) : null;

        return $owner->createToken($data['name'], $preset['abilities'], $expires)->plainTextToken;
    }

    public function revoke(int $id): bool
    {
        return (bool) PersonalAccessToken::query()->whereKey($id)->delete();
    }

    /** The site's first active Super Admin: owner of tokens made from the platform console. */
    public function superAdmin(): ?User
    {
        return User::role(User::SUPER_ADMIN)->orderBy('id')->first();
    }

    public function scopeLabel(array $abilities): string
    {
        foreach (self::PRESETS as $preset) {
            if (array_values($preset['abilities']) == array_values($abilities)) {
                return $preset['label'];
            }
        }

        return implode(', ', $abilities) ?: 'No access';
    }
}
