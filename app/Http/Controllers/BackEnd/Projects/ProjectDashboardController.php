<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Services\Admin\Projects\ProjectDashboardService;

/** Projects > Analytics dashboard. Figures come from ProjectDashboardService (shared with the API). */
class ProjectDashboardController extends Controller
{
    use RequiresPermissions;

    public function __construct(private ProjectDashboardService $dashboard)
    {
        $this->requirePermissions([
            'projects-dashboard' => ['projects_dashboard'],
        ]);
    }

    public function projects_dashboard()
    {
        return view('backend.pages_backend.projects.dashboard.index', $this->dashboard->data());
    }
}
