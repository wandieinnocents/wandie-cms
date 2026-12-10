<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminRegistry;
use App\Services\Api\ApiResponse;
use Illuminate\Http\JsonResponse;

/** GET /api/v1/admin/modules: the back-office modules this user may list. */
class ModuleController extends Controller
{
    public function index(): JsonResponse
    {
        $user = request()->user();

        return ApiResponse::success(collect(AdminRegistry::all())
            ->filter(fn ($service) => $service->enabled() && rescue(fn () => $service->authorize($user, 'list') ?? true, false, false))
            ->map->describe()
            ->values());
    }
}
