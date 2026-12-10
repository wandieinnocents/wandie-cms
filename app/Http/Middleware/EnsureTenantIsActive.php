<?php

namespace App\Http\Middleware;

use App\Services\Api\ApiResponse;
use App\Services\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;

/**
 * Blocks every request to a suspended tenant. Must run after the
 * tenancy initialisation middleware.
 */
class EnsureTenantIsActive
{
    public function __construct(private TenantContext $context) {}

    public function handle(Request $request, Closure $next)
    {
        $tenant = $this->context->current();

        if ($tenant && ! $tenant->isActive()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return ApiResponse::error('This site is currently suspended.', 403);
            }

            abort(403, 'This site is currently suspended.');
        }

        return $next($request);
    }
}
