<?php

namespace App\Http\Controllers\BackEnd\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\Admin\Dashboard\DashboardService;
use Illuminate\Http\Request;

/** Admin dashboard: the data comes from DashboardService (shared with the API). */
class DashboardController extends Controller
{
    public function index(Request $request, DashboardService $dashboard)
    {
        return view('backend.pages_backend.dashboard2.index', $dashboard->build($request->user()));
    }
}
