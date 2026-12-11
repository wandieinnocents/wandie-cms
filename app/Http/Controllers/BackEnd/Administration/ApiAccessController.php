<?php

namespace App\Http\Controllers\BackEnd\Administration;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiAccessService;
use Illuminate\Http\Request;

/**
 * The client's "API access" page (Administration): how to connect a separate
 * front-end, and the site's API tokens. Super Admins only; a token is
 * owned by whoever creates it and is shown once.
 */
class ApiAccessController extends Controller
{
    public function __construct(private ApiAccessService $access)
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()?->isSuperAdmin(), 403);

            return $next($request);
        });
    }

    public function index()
    {
        return view('backend.pages_backend.api_access.index', [
            'connection' => $this->access->connection(tenant()),
            'tokens' => $this->access->tokens(),
            'presets' => ApiAccessService::PRESETS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(ApiAccessService::rules());
        $token = $this->access->create($request->user(), $data);

        return redirect()->route('api_access.index')
            ->with('new_token', ['name' => $data['name'], 'token' => $token]);
    }

    public function destroy(int $token)
    {
        abort_unless($this->access->revoke($token), 404);

        return redirect()->route('api_access.index')->with('success', 'Token revoked. Apps using it can no longer connect.');
    }
}
