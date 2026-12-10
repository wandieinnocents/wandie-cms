<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Api\ApiResponse;
use App\Services\Platform\DomainManager;
use Illuminate\Http\Request;

/** Platform API: a site's custom domains (DNS TXT verification, then live). */
class TenantDomainController extends Controller
{
    public function __construct(private DomainManager $domains) {}

    /** Adds a pending domain and returns the TXT record the client must create. */
    public function store(Request $request, Tenant $tenant)
    {
        $request->validate(['domain' => ['required', 'string', 'max:190']]);
        $token = $this->domains->request($tenant, $request->input('domain'));
        $domain = array_search($token, $tenant->fresh()->pending_domains ?? [], true);

        return ApiResponse::success([
            'domain' => $domain,
            'status' => 'pending',
            'dns_record' => $this->domains->instructions($domain, $token),
        ], 'Domain added. Create the DNS record, then call verify.', 201);
    }

    public function verify(Tenant $tenant, string $domain)
    {
        if (! $this->domains->verify($tenant, $domain)) {
            return ApiResponse::error("The TXT record for {$domain} was not found yet. DNS changes can take up to an hour.", 422, [
                'domain' => ['The verification record was not found.'],
            ]);
        }

        return ApiResponse::success(['domain' => $domain, 'status' => 'live'], "{$domain} verified and attached to the site.");
    }

    public function destroy(Tenant $tenant, string $domain)
    {
        $this->domains->remove($tenant, $domain);

        return ApiResponse::success(null, "{$domain} removed.");
    }
}
