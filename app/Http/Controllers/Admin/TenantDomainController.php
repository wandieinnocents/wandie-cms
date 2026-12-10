<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Platform\DomainManager;
use Illuminate\Http\Request;

/** Platform console: add, verify and remove a tenant's custom domains. */
class TenantDomainController extends Controller
{
    public function __construct(private DomainManager $domains) {}

    public function store(Request $request, Tenant $tenant)
    {
        $request->validate(['domain' => ['required', 'string', 'max:190']]);
        $this->domains->request($tenant, $request->input('domain'));

        return back()->with('status', 'Domain added. Ask the client to add the DNS records shown, then press Verify.');
    }

    public function verify(Tenant $tenant, string $domain)
    {
        return $this->domains->verify($tenant, $domain)
            ? back()->with('status', "{$domain} verified and attached to the site.")
            : back()->withErrors(['domain' => "The TXT record for {$domain} was not found yet. DNS changes can take up to an hour."]);
    }

    public function destroy(Tenant $tenant, string $domain)
    {
        $this->domains->remove($tenant, $domain);

        return back()->with('status', "{$domain} removed.");
    }

    /**
     * On-demand TLS check (Caddy "ask"): 200 when a certificate may be issued for
     * ?domain=, 404 otherwise. Public, so it must reveal nothing but yes or no.
     */
    public function tlsAsk(Request $request)
    {
        return $this->domains->isServed((string) $request->query('domain'))
            ? response('ok', 200)
            : response('unknown domain', 404);
    }
}
