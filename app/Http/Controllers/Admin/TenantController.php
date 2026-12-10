<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Models\PlatformAuditLog;
use App\Models\PlatformSignup;
use App\Models\Tenant;
use App\Services\Platform\DomainManager;
use App\Services\Platform\PlanLimits;
use App\Services\Platform\TenantBackups;
use App\Services\Platform\TenantManager;
use App\Services\Provisioning\TenantProvisioner;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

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
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('platform.tenants.index', [
            'tenants' => $tenants,
            // Sign-ups whose background set-up failed or whose email did not go out.
            'troubledSignups' => PlatformSignup::whereIn('status', ['failed', 'email_failed'])->latest()->take(10)->get(),
            'baseDomain' => $this->context->baseDomain(),
        ]);
    }

    public function create()
    {
        return view('platform.tenants.create', [
            'baseDomain' => $this->context->baseDomain(),
            'plans' => config('plans.plans'),
            'defaultPlan' => config('plans.default'),
        ]);
    }

    public function store(StoreTenantRequest $request, TenantManager $manager)
    {
        try {
            $result = $manager->provision($request->validated());
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        }

        $domainNote = match (true) {
            $result['domain'] !== null => 'The custom domain is waiting for DNS verification (see Domains).',
            $result['domain_error'] !== null => 'The custom domain was not added: '.$result['domain_error'],
            default => null,
        };

        // The generated password is shown exactly once (and emailed when asked).
        return redirect()
            ->route('platform.tenants.show', $result['tenant'])
            ->with('status', $domainNote)
            ->with('credentials', [
                'email' => $result['admin_email'],
                'password' => $result['admin_password'],
                'emailed' => $result['emailed'],
            ]);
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
        ]);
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
