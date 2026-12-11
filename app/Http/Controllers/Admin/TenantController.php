<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Models\PlatformAuditLog;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Api\ApiAccessService;
use App\Services\Platform\DomainManager;
use App\Services\Platform\PlanLimits;
use App\Services\Platform\SignupService;
use App\Services\Platform\TenantBackups;
use App\Services\Provisioning\TenantProvisioner;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;

/**
 * Platform console: list, provision, suspend and delete tenants.
 */
class TenantController extends Controller
{
    public function __construct(
        private TenantProvisioner $provisioner,
        private TenantContext $context
    ) {}

    public function index(Request $request)
    {
        $tenants = Tenant::query()
            ->with('domains')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('id', 'like', $term));
            })
            ->when(in_array($request->query('status'), [Tenant::STATUS_ACTIVE, Tenant::STATUS_SUSPENDED], true), fn ($query) => $query->where('status', $request->query('status')))
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('platform.tenants.index', [
            'tenants' => $tenants,
            // Sign-ups whose background set-up failed or whose email did not go out.
            'troubledSignups' => PlatformSignup::whereIn('status', ['failed', 'email_failed'])->latest()->take(10)->get(),
            'counts' => [
                'all' => Tenant::count(),
                Tenant::STATUS_ACTIVE => Tenant::where('status', Tenant::STATUS_ACTIVE)->count(),
                Tenant::STATUS_SUSPENDED => Tenant::where('status', Tenant::STATUS_SUSPENDED)->count(),
            ],
            'baseDomain' => $this->context->baseDomain(),
        ]);
    }

    public function create()
    {
        return view('platform.tenants.create', [
            'baseDomain' => $this->context->baseDomain(),
        ]);
    }

    /**
     * Records the request; nothing is created until a platform admin approves it on
     * the Sign-up requests page (every new site is approved, to keep spam off).
     */
    public function store(StoreTenantRequest $request, SignupService $signups)
    {
        $signup = $signups->requestByAdmin($request->validated(), $request->user('platform'), PlatformSignup::SOURCE_CONSOLE, $request->ip());

        return redirect()
            ->route('platform.signups.index', ['status' => PlatformSignup::AWAITING_APPROVAL])
            ->with('status', "The request for {$signup->name} is waiting for approval. The site is created once it is approved.");
    }

    public function show(Tenant $tenant)
    {
        $tenant->load('domains');

        $domains = app(DomainManager::class);

        return view('platform.tenants.show', [
            'tenant' => $tenant,
            'baseDomain' => $this->context->baseDomain(),
            'isLegacy' => $tenant->getInternal('create_database') === false,
            'plans' => config('plans.plans'),
            'pending' => collect($tenant->pending_domains ?? [])->map(fn ($token, $domain) => $domains->instructions($domain, $token)),
            'backups' => app(TenantBackups::class)->list($tenant),
            'limits' => app(PlanLimits::class),
            'activity' => PlatformAuditLog::where('tenant_id', $tenant->getTenantKey())->orderByDesc('id')->take(15)->get(),
            'apiConnection' => app(ApiAccessService::class)->connection($tenant),
            'apiTokens' => $this->apiTokens($tenant),
        ]);
    }

    /** The site's API tokens; an empty list when its database cannot be reached. */
    private function apiTokens(Tenant $tenant)
    {
        try {
            return $tenant->run(fn () => app(ApiAccessService::class)->tokens());
        } catch (\Throwable $e) {
            report($e);

            return collect();
        }
    }

    public function suspend(Tenant $tenant)
    {
        $this->provisioner->suspend($tenant);

        return back()->with('status', "Tenant {$tenant->name} suspended.");
    }

    public function activate(Tenant $tenant)
    {
        $this->provisioner->activate($tenant);

        return back()->with('status', "Tenant {$tenant->name} activated.");
    }

    public function destroy(Request $request, Tenant $tenant)
    {
        $request->validate([
            'confirm_id' => ['required', 'in:'.$tenant->getTenantKey()],
        ], [
            'confirm_id.in' => 'Type the tenant id exactly to confirm deletion.',
        ]);

        $name = $tenant->name;
        $this->provisioner->delete($tenant);

        return redirect()->route('platform.tenants.index')->with('status', "Tenant {$name} deleted.");
    }
}
