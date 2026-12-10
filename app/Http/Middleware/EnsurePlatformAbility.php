<?php

namespace App\Http\Middleware;

use App\Models\CentralUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Platform API: the signed-in platform admin must still be active, and the
 * token must carry the ability for this area.
 *
 *   ->middleware('platform.ability:tenants,read')    tenants:read, tenants:write or *
 *   ->middleware('platform.ability:tenants,write')   tenants:write or *
 *
 * Areas: tenants, geography. A write ability includes read.
 */
class EnsurePlatformAbility
{
    public const ABILITIES = ['tenants:read', 'tenants:write', 'geography:read', 'geography:write', 'audit:read'];

    public function handle(Request $request, Closure $next, string $area, string $level = 'read'): Response
    {
        $user = $request->user('platform-api');
        abort_unless($user instanceof CentralUser, 401);
        abort_unless($user->is_active, 403, 'This platform account is disabled.');

        $token = $user->currentAccessToken();
        $allowed = $token->can($area.':write') || ($level === 'read' && $token->can($area.':read'));
        abort_unless($allowed, 403, 'This token may not '.$level.' '.$area.'.');

        return $next($request);
    }
}
