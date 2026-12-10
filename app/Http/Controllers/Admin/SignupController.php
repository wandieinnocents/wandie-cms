<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Platform\SignupService;
use App\Services\Tenancy\TenantContext;
use Illuminate\Http\Request;

/**
 * Self-service sign-up on the central domain (roadmap phase 4.2). Switched on
 * with SIGNUP_ENABLED=true. The site is created by a queued job (ProvisionTenant)
 * and the sign-in details are emailed, so a queue worker and mail must be set up.
 * The logic is in SignupService (shared with POST /api/platform/v1/signup).
 */
class SignupController extends Controller
{
    public function create(TenantContext $context)
    {
        abort_unless(config('platform.signup.enabled'), 404);

        return view('platform.signup.create', ['baseDomain' => $context->baseDomain()]);
    }

    public function store(Request $request, SignupService $signup)
    {
        abort_unless($signup->enabled(), 404);

        // Filled only by bots: pretend it worked.
        if ($request->filled('website')) {
            return redirect()->route('platform.signup.done');
        }

        $result = $signup->start($request->all(), $request->ip());

        return redirect()->route('platform.signup.done')->with('signup_email', $result['email']);
    }

    public function done()
    {
        abort_unless(config('platform.signup.enabled'), 404);

        return view('platform.signup.done', ['email' => session('signup_email')]);
    }

    /** Live check for the form: is this subdomain free? */
    public function check(Request $request, SignupService $signup)
    {
        abort_unless($signup->enabled(), 404);

        return response()->json($signup->check((string) $request->query('subdomain')));
    }
}
