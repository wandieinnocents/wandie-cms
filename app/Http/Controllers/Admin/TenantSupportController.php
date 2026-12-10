<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Platform\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Platform console support tools: reset a site admin's password, sign in as the site admin. */
class TenantSupportController extends Controller
{
    public function resetPassword(Request $request, Tenant $tenant, TenantManager $manager)
    {
        $request->validate(['email' => ['nullable', 'email'], 'send_email' => ['nullable', 'boolean']]);

        try {
            $credentials = $manager->resetPassword($tenant, $request->input('email'), $request->boolean('send_email'));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        if ($credentials['emailed']) {
            return back()->with('status', "A new password was emailed to {$credentials['email']}.");
        }

        return back()->with('credentials', ['email' => $credentials['email'], 'password' => $credentials['password'], 'reset' => true]);
    }

    /**
     * Opens the tenant's admin signed in as its first Super Admin (support).
     * Uses a one-time token that expires after 60 seconds (stancl UserImpersonation).
     */
    public function impersonate(Tenant $tenant)
    {
        abort_unless($tenant->isActive(), 403, 'Activate the site first.');

        $userId = $tenant->run(fn () => User::role('Super Admin')->orderBy('id')->value('id'));
        if (! $userId) {
            return back()->withErrors(['impersonate' => 'This site has no Super Admin to sign in as.']);
        }

        $token = tenancy()->impersonate($tenant, (string) $userId, '/admin/dashboard', 'web');

        return redirect()->away((string) $tenant->url('/impersonate/'.$token->token));
    }
}
