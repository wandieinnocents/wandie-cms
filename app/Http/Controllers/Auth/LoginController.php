<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        // Someone already signed in is sent to the admin dashboard instead of the login form.
        $this->middleware('guest')->except('logout');
    }

    public function authenticated(Request $request, $user)
    {
        $request->session()->regenerate();

        if ($user->hasRole('Super Admin') || $user->hasRole('Admin') || $user->hasRole('manager')) {
            return redirect('/admin/dashboard');
        }

        if ($user->hasRole('buyer')) {
            return redirect('/relocate_apartments');
        }

        return redirect('/');
    }
}
