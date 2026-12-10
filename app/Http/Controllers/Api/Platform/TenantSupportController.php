<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Api\ApiResponse;
use App\Services\Platform\TenantManager;
use Illuminate\Http\Request;

/** Platform API: webhook secret and test delivery, password reset of a site user. */
class TenantSupportController extends Controller
{
    public function __construct(private TenantManager $manager) {}

    public function rotateSecret(Tenant $tenant)
    {
        return ApiResponse::success(['webhook_secret' => $this->manager->rotateWebhookSecret($tenant)],
            'New webhook secret created. Update it in the front-end.');
    }

    public function testWebhook(Tenant $tenant)
    {
        $this->manager->testWebhook($tenant);

        return ApiResponse::success(null, 'Test webhook delivered.');
    }

    /**
     * Gives a site user (default: the first Super Admin) a new password. Their
     * API tokens are revoked. The password is returned unless send_email=true.
     */
    public function resetPassword(Request $request, Tenant $tenant)
    {
        $data = $request->validate(['email' => ['nullable', 'email'], 'send_email' => ['nullable', 'boolean']]);
        $credentials = $this->manager->resetPassword($tenant, $data['email'] ?? null, $request->boolean('send_email'));

        return ApiResponse::success([
            'email' => $credentials['email'],
            'password' => $credentials['emailed'] ? null : $credentials['password'],
            'emailed' => $credentials['emailed'],
        ], $credentials['emailed'] ? "A new password was emailed to {$credentials['email']}." : 'Password reset.');
    }
}
