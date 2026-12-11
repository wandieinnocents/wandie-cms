<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Controller;
use App\Services\Admin\Projects\ProjectDashboardService;
use App\Services\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * GET /api/v1/admin/projects/dashboard: the Projects analytics dashboard (overview,
 * finance, distributions, 12-month trends, managers, staff and short project lists).
 * Permission "projects-dashboard"; token ability "projects:read", "reports:read" or "admin:read".
 */
class ProjectDashboardController extends Controller
{
    public function __invoke(Request $request, ProjectDashboardService $dashboard): JsonResponse
    {
        $dashboard->authorize($request->user());

        return ApiResponse::success($dashboard->summary());
    }
}
