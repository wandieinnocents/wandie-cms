<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Platform\PlanLimits;

/** The plans a site can be on (config/plans.php). */
class PlanController extends Controller
{
    public function index(PlanLimits $limits)
    {
        $plans = collect($limits->plans())->map(fn (array $plan, string $key) => [
            'key' => $key,
            'label' => $plan['label'] ?? ucfirst($key),
            'users' => $plan['users'] ?? null,
            'storage_mb' => $plan['storage_mb'] ?? null,
            'custom_domains' => $plan['custom_domains'] ?? null,
            'api_write' => (bool) ($plan['api_write'] ?? true),
            'modules' => $plan['modules'] ?? '*',
            'is_default' => $key === config('plans.default'),
        ])->values();

        return ApiResponse::success($plans);
    }
}
