<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\Dashboard\DashboardService;
use App\Services\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /api/v1/admin/dashboard: the admin dashboard's cards, charts and lists, built
 * only from the modules this user can reach. `route` / `url` values are the admin
 * screens' addresses. Any token of a signed-in user may read it.
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardService $dashboard): JsonResponse
    {
        return ApiResponse::success($dashboard->build($request->user()));
    }
}
