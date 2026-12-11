<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Api\ApiAccessService;
use Illuminate\Http\Request;

/**
 * API tokens of one client site, from the platform console: create one for the
 * site's Super Admin (to hand to the client's developer) or revoke one.
 */
class TenantApiAccessController extends Controller
{
    public function __construct(private ApiAccessService $access) {}

    public function store(Request $request, Tenant $tenant)
    {
        $data = $request->validate(ApiAccessService::rules());

        $result = $tenant->run(function () use ($data) {
            $owner = $this->access->superAdmin();

            return $owner ? ['token' => $this->access->create($owner, $data), 'owner' => $owner->email] : null;
        });

        if (! $result) {
            return back()->withErrors(['token' => 'This site has no Super Admin to own the token.']);
        }

        return redirect()->to(route('platform.tenants.show', $tenant).'#api-access')
            ->with('new_token', ['name' => $data['name'], 'token' => $result['token'], 'owner' => $result['owner']]);
    }

    public function destroy(Tenant $tenant, int $token)
    {
        $revoked = $tenant->run(fn () => $this->access->revoke($token));
        abort_unless($revoked, 404);

        return redirect()->to(route('platform.tenants.show', $tenant).'#api-access')->with('status', 'Token revoked.');
    }
}
