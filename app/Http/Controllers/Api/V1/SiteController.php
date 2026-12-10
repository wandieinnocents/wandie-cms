<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\SiteResource;
use App\Services\Api\ApiResponse;
use App\Services\Tenancy\TenantContext;
use App\Services\Website\WebsiteSettingsService;

/**
 * GET /api/v1/site - public details of the current tenant's website.
 */
class SiteController extends Controller
{
    public function show(TenantContext $context, WebsiteSettingsService $settings)
    {
        $tenant = $context->current();

        return ApiResponse::success(new SiteResource([
            'tenant_id' => $tenant->getTenantKey(),
            'tenant_name' => $tenant->name,
            'profile' => $settings->profile(),
            'seo' => $settings->group('seo'),
        ]));
    }
}
