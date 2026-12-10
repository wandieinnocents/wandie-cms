<?php

namespace App\Http\Middleware;

use App\Services\Platform\PlatformAudit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Writes successful changes made in the platform console or API to the platform
 * activity log. Reads (GET/HEAD) are not logged. Usage: platform.audit:console|api
 */
class RecordPlatformAction
{
    public function __construct(private PlatformAudit $audit) {}

    public function handle(Request $request, Closure $next, string $via = 'console'): Response
    {
        $response = $next($request);

        if (! $request->isMethodSafe() && $response->getStatusCode() < 400 && ! $this->failedValidation($request)) {
            $this->audit->recordRequest($request, $via);
        }

        return $response;
    }

    /**
     * The console answers a failed form with a redirect and errors flashed in this
     * request (older flashed errors from the previous request do not count).
     */
    private function failedValidation(Request $request): bool
    {
        return $request->hasSession()
            && in_array('errors', (array) $request->session()->get('_flash.new', []), true);
    }
}
