<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        // A tenant's Super Admin may do everything in their own site. Returning null
        // (not false) lets everyone else fall through to their real permissions.
        // Platform admins (CentralUser, "platform" guard) have no roles and are unaffected.
        Gate::before(function ($user, string $ability) {
            return $user instanceof User && $user->isSuperAdmin() ? true : null;
        });
    }
}
