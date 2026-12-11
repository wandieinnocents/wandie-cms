<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Platform\PlatformDashboardService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /** Public landing page of the central domain (signed-in platform admins go to the console). */
    public function landing()
    {
        if (Auth::guard('platform')->check()) {
            return redirect()->route('platform.dashboard');
        }

        return view('platform.landing', [
            'plans' => config('plans.plans'),
            'signupEnabled' => (bool) config('platform.signup.enabled'),
        ]);
    }

    /** Platform console home: figures, charts and lists across every client site. */
    public function index(PlatformDashboardService $dashboard)
    {
        return view('platform.dashboard', $dashboard->build());
    }
}
