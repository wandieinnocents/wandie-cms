<?php

namespace App\Http\Middleware;

use App\Services\Modules\WebsiteModules;
use Closure;
use Illuminate\Http\Request;

/**
 * Blocks direct URLs to a deactivated website module.
 *
 * Usage: module.active:services       (admin pages, 403 for everyone, Super Admin included)
 *        module.active:events,public  (public pages, 404, no bypass)
 */
class EnsureModuleActive
{
    public function handle(Request $request, Closure $next, string $key, ?string $audience = null)
    {
        $moduleId = (int) config("website_modules.modules.$key.id");
        $isActive = app(WebsiteModules::class)->isActive($moduleId);

        if ($audience === 'public') {
            abort_unless($isActive, 404);

            return $next($request);
        }

        abort_unless($isActive, 403);

        return $next($request);
    }
}
