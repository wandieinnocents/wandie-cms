<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTenantRequest;
use App\Models\Tenant;
use App\Services\Provisioning\TenantProvisioner;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;
use InvalidArgumentException;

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
            'baseDomain' => $this->context->baseDomain(),
        ]);
    }

    public function create()
    {
        return view('platform.tenants.create', [
            'baseDomain' => $this->context->baseDomain(),
        ]);
    }

    public function store(StoreTenantRequest $request)
    {
        try {
            $result = $this->provisioner->create(
                $request->input('name'),
                $request->input('subdomain'),
                $request->input('admin_email'),
                $request->input('custom_domain'),
                null,
                $request->input('plan'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['subdomain' => $e->getMessage()]);
        }

        // The generated password is shown exactly once.
        return redirect()
            ->route('platform.tenants.show', $result['tenant'])
            ->with('credentials', [
                'email' => $result['admin_email'],
                'password' => $result['admin_password'],
            ]);
    }

    public function show(Tenant $tenant)
    {
        $tenant->load('domains');

        return view('platform.tenants.show', [
            'tenant' => $tenant,
            'baseDomain' => $this->context->baseDomain(),
            'isLegacy' => $tenant->getInternal('create_database') === false,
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
