<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\Platform\TenantManager;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Platform console: a tenant's details, plan, front-end URL and webhook. */
class TenantSettingsController extends Controller
{
    public function __construct(private TenantManager $manager) {}

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate(TenantManager::settingsRules());
        // The console form always sends every field; a blank one clears the value.
        $data += array_fill_keys(['plan', 'contact_email', 'frontend_url', 'webhook_url'], null);

        $this->manager->updateSettings($tenant, $data);

        return back()->with('status', 'Site settings saved.');
    }

    public function rotateSecret(Tenant $tenant)
    {
        $this->manager->rotateWebhookSecret($tenant);

        return back()->with('status', 'New webhook secret created. Update it in the front-end.');
    }

    public function testWebhook(Tenant $tenant)
    {
        try {
            $this->manager->testWebhook($tenant);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', 'Test webhook delivered.');
    }
}
