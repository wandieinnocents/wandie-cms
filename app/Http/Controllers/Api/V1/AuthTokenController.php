<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use App\Services\Admin\AdminRegistry;
use App\Services\Api\ApiResponse;
use App\Services\Website\Content\ContentRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Sanctum personal access tokens for the current tenant.
 * Tokens live in the tenant's own database, so they only work on that tenant.
 *
 * A token can be limited to some abilities (default "*": everything the user's
 * permissions allow) and can expire. See abilities() for the names.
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
            'abilities.*' => ['string', Rule::in(self::abilities())],
            'expires_in_days' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return ApiResponse::error('The provided credentials are incorrect.', 422, [
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $abilities = array_values(array_unique($data['abilities'] ?? ['*']));
        $expiresAt = isset($data['expires_in_days']) ? now()->addDays((int) $data['expires_in_days']) : null;
        $token = $user->createToken($data['device_name'], $abilities, $expiresAt);

        return ApiResponse::success([
            'token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'abilities' => $abilities,
            'expires_at' => $expiresAt?->toIso8601String(),
            'user' => (new UserResource($user->load('roles')))->resolve($request),
        ], 'Token created.', 201);
    }

    public function destroy(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return ApiResponse::success(null, 'Token revoked.');
    }

    public function me(Request $request)
    {
        $user = $request->user();

        return ApiResponse::success((new UserResource($user->load('roles')))->resolve($request) + [
            'abilities' => $user->currentAccessToken()->abilities ?? [],
        ]);
    }

    /** The signed-in user's tokens (never the secret part). */
    public function index(Request $request)
    {
        $current = $request->user()->currentAccessToken()?->id;

        $tokens = $request->user()->tokens()->latest('id')->get()->map(fn ($token) => [
            'id' => $token->id,
            'name' => $token->name,
            'abilities' => $token->abilities,
            'last_used_at' => optional($token->last_used_at)->toIso8601String(),
            'expires_at' => optional($token->expires_at)->toIso8601String(),
            'created_at' => optional($token->created_at)->toIso8601String(),
            'is_current' => $token->id === $current,
        ]);

        return ApiResponse::success($tokens);
    }

    /** Revokes one of the signed-in user's tokens (e.g. a lost device). */
    public function revoke(Request $request, int $id)
    {
        $deleted = $request->user()->tokens()->whereKey($id)->delete();
        abort_unless($deleted, 404);

        return ApiResponse::success(null, 'Token revoked.');
    }

    /**
     * Every ability a token may be given:
     *   *                         everything the user's permissions allow
     *   content:read|write        all website content (read = drafts and trash)
     *   {module}:read|write       one content module, e.g. blogs:write
     *   admin:read|write          the whole back office (/api/v1/admin)
     *   {admin module}:read|write one back-office module, e.g. products:read
     *   settings:read|write       website settings, contact details, footer, ... and hero sections
     *   reports:read              stock reports
     */
    public static function abilities(): array
    {
        $names = ['*', 'content:read', 'content:write', 'admin:read', 'admin:write', 'settings:read', 'settings:write', 'reports:read'];
        $keys = array_merge(array_keys(ContentRegistry::all()), array_keys(AdminRegistry::all()));
        foreach (array_unique($keys) as $key) {
            $names[] = $key.':read';
            $names[] = $key.':write';
        }

        return array_values(array_unique($names));
    }
}
