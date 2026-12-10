<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Http\Resources\Platform\TenantResource;
use App\Models\Tenant;
use App\Services\Api\ApiResponse;
use App\Services\Platform\TenantManager;
use App\Services\Platform\TenantUsage;
use App\Services\Provisioning\TenantProvisioner;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Platform API: list, provision, change, suspend and delete client sites.
 * Same logic as the platform console (App\Services\Platform\TenantManager).
 */
class TenantController extends Controller
{
    public function __construct(
        private TenantManager $manager,
        private TenantProvisioner $provisioner,
    ) {}

    /** ?search= (id or name), ?filter[status]=active|suspended, ?filter[plan]=, ?per_page (max 100). */
    public function index(Request $request)
    {
        $filter = (array) $request->query('filter', []);

        $page = Tenant::query()
            ->with('domains')
            ->when($request->filled('search'), function ($query) use ($request) {
                $term = '%'.addcslashes((string) $request->query('search'), '%_\\').'%';
                $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('id', 'like', $term));
            })
            ->when(is_string($filter['status'] ?? null) && $filter['status'] !== '', fn ($q) => $q->where('status', $filter['status']))
            ->when(is_string($filter['plan'] ?? null) && $filter['plan'] !== '', fn ($q) => $q->where('plan', $filter['plan']))
            ->latest()
            ->paginate(max(1, min(100, $request->integer('per_page', 25))));

        return ApiResponse::success(TenantResource::collection($page));
    }

    /**
     * Creates the site, its database and its Super Admin. The admin password is
     * returned once, here (and emailed with send_credentials=true).
     */
    public function store(Request $request)
    {
        $data = $request->validate(TenantManager::provisionRules(), TenantManager::provisionMessages());
        $result = $this->manager->provision($data);

        return ApiResponse::success([
            'tenant' => (new TenantResource($result['tenant']->fresh('domains')))->withDetail()->resolve($request),
            'admin' => [
                'email' => $result['admin_email'],
                'password' => $result['admin_password'],
                'login_url' => $result['tenant']->url('/login'),
                'emailed' => $result['emailed'],
            ],
            'custom_domain' => $result['domain'],
            'custom_domain_error' => $result['domain_error'],
        ], 'Site created.', 201);
    }

    public function show(Request $request, Tenant $tenant)
    {
        return ApiResponse::success((new TenantResource($tenant->load('domains')))->withDetail()->resolve($request));
    }

    /** Name, plan, contact email, front-end URL, webhook URL. Fields left out keep their value. */
    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate(TenantManager::settingsRules(partial: true));
        $this->manager->updateSettings($tenant, $data);

        return ApiResponse::success((new TenantResource($tenant->fresh('domains')))->withDetail()->resolve($request), 'Updated.');
    }

    public function suspend(Request $request, Tenant $tenant)
    {
        $this->provisioner->suspend($tenant);

        return ApiResponse::success((new TenantResource($tenant))->resolve($request), 'Site suspended.');
    }

    public function activate(Request $request, Tenant $tenant)
    {
        $this->provisioner->activate($tenant);

        return ApiResponse::success((new TenantResource($tenant))->resolve($request), 'Site activated.');
    }

    /** Collects fresh usage figures now (normally hourly, tenants:usage). */
    public function usage(Tenant $tenant, TenantUsage $usage)
    {
        return ApiResponse::success($usage->collect($tenant), 'Usage collected.');
    }

    /**
     * Deletes the site. A provisioned site's database is dropped; an imported
     * legacy site is only detached. Send confirm_id = the site id.
     */
    public function destroy(Request $request, Tenant $tenant)
    {
        $request->validate([
            'confirm_id' => ['required', Rule::in([$tenant->getTenantKey()])],
        ], [
            'confirm_id.in' => 'Send the site id as confirm_id to confirm deletion.',
        ]);

        $this->provisioner->delete($tenant);

        return ApiResponse::success(null, 'Site deleted.');
    }
}
