<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /** Public landing page of the central domain. */
    public function landing()
    {
        if (Auth::guard('platform')->check()) {
            return redirect()->route('platform.tenants.index');
        }

        return view('platform.landing');
    }

    public function index()
    {
        return redirect()->route('platform.tenants.index');
    }
}
