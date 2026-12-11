<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Security headers for API responses. A response to a request that carried a token
 * may hold private data (drafts, orders, users), so it must never be stored by a
 * browser or a shared cache.
 */
class ApiSecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        if ($request->bearerToken()) {
            $response->headers->set('Cache-Control', 'no-store, private');
        }

        return $response;
    }
}
