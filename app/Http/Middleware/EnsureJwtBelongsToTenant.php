<?php

namespace App\Http\Middleware;

use App\Services\Api\ApiResponse;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * LEGACY JWT endpoints only.
 *
 * JWTs are signed with one global JWT_SECRET and carry only the user id, so a
 * token issued by tenant A would otherwise authenticate user #N in tenant B.
 * User::getJWTCustomClaims() stamps a `tenant` claim; this rejects mismatches.
 */
class EnsureJwtBelongsToTenant
{
    public function __construct(private TenantContext $context) {}

    public function handle(Request $request, Closure $next)
    {
        if (! $request->bearerToken()) {
            return $next($request);
        }

        try {
            $claim = JWTAuth::parseToken()->getPayload()->get('tenant');
        } catch (\Throwable $e) {
            // Invalid/expired tokens are handled by the auth:api guard itself.
            return $next($request);
        }

        if ($claim !== $this->context->id()) {
            return ApiResponse::error('Token does not belong to this site.', 401);
        }

        return $next($request);
    }
}
