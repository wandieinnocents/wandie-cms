<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsurePlatformAbility;
use App\Models\CentralUser;
use App\Services\Api\ApiResponse;
use App\Services\Platform\PlatformAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Sanctum tokens for platform admins (central database). They only work on the
 * platform API: the tenant API's guard accepts tenant users only.
 * Issuing a token is written to the platform activity log.
 */
class AuthTokenController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
            'abilities' => ['nullable', 'array'],
            'abilities.*' => ['string', Rule::in(array_merge(['*'], EnsurePlatformAbility::ABILITIES))],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $user = CentralUser::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->is_active) {
            return ApiResponse::error('The provided credentials are incorrect.', 422, [
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $abilities = $data['abilities'] ?? ['*'];
        $expiresAt = isset($data['expires_in_days']) ? now()->addDays((int) $data['expires_in_days']) : null;
        $token = $user->createToken($data['device_name'], $abilities, $expiresAt);
        app(PlatformAudit::class)->record('auth.token.store', null, ['token_id' => $token->accessToken->getKey(), 'device_name' => $data['device_name']], $user, 'api', $request->ip());

        return ApiResponse::success([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'abilities' => $abilities,
            'expires_at' => $expiresAt?->toIso8601String(),
            'user' => $this->user($user),
        ], 'Token created.', 201);
    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::success(null, 'Token revoked.');
    }

    /** GET /auth/tokens: this admin's tokens (never the secret), newest first. */
    public function index(Request $request)
    {
        $current = $request->user()->currentAccessToken()?->getKey();

        return ApiResponse::success($request->user()->tokens()->orderByDesc('id')->get()->map(fn ($token) => [
            'id' => $token->id,
            'name' => $token->name,
            'abilities' => $token->abilities,
            'last_used_at' => $token->last_used_at?->toIso8601String(),
            'expires_at' => $token->expires_at?->toIso8601String(),
            'created_at' => $token->created_at?->toIso8601String(),
            'current' => $token->id === $current,
        ])->values());
    }

    /** DELETE /auth/tokens/{id}: revoke one of this admin's tokens, e.g. a leaked one. */
    public function revoke(Request $request, string $id)
    {
        $token = $request->user()->tokens()->whereKey($id)->first();
        abort_unless($token, 404, 'Token not found.');
        $token->delete();

        return ApiResponse::success(null, 'Token revoked.');
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return ApiResponse::success($this->user($user) + [
            'abilities' => $user->currentAccessToken()->abilities ?? [],
        ]);
    }

    private function user(CentralUser $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'is_active' => $user->is_active,
        ];
    }
}
