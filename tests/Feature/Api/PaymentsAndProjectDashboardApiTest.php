<?php

namespace Tests\Feature\Api;

use App\Models\CustomerPayment;
use App\Models\DiscountCategory;
use App\Models\PermissionCategory;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TenancyTestCase;

/** Flutterwave payments, the projects analytics dashboard and the discount category switch in the API. */
class PaymentsAndProjectDashboardApiTest extends TenancyTestCase
{
    /** Fakes Flutterwave: starting a payment, and confirming it as paid for $amount UGX. */
    private function fakeFlutterwave(float $amount = 50000, string $status = 'successful'): void
    {
        Http::fake(function (HttpRequest $request) use ($amount, $status) {
            $url = $request->url();
            if (str_ends_with($url, '/v3/payments')) {
                return Http::response(['status' => 'success', 'data' => ['link' => 'https://checkout.flutterwave.com/v3/hosted/pay/test']]);
            }
            if (str_contains($url, '/verify')) {
                parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
                $reference = $query['tx_ref'] ?? CustomerPayment::latest('id')->value('transaction_reference');

                return Http::response(['status' => 'success', 'data' => [
                    'id' => 987654, 'status' => $status, 'tx_ref' => $reference, 'amount' => $amount, 'currency' => 'UGX',
                ]]);
            }

            return Http::response([], 404);
        });
    }

    public function test_an_admin_starts_a_payment_and_it_is_confirmed_on_return(): void
    {
        $this->fakeFlutterwave();
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['payments:read', 'payments:write']);
        $id = null;

        try {
            $response = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/payments'), [
                'name' => 'Jane Doe', 'email' => 'jane@example.com', 'phone' => '0772000000', 'amount' => 50000,
                'return_url' => $this->url('alpha', 'payments/done'),
            ])->assertCreated()
                ->assertJsonPath('data.payment_url', 'https://checkout.flutterwave.com/v3/hosted/pay/test')
                ->assertJsonPath('data.payment.status', 'pending')
                ->assertJsonPath('data.payment.currency', 'UGX');
            $id = $response->json('data.payment.id');
            $reference = $response->json('data.payment.reference');

            $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/payments?filter[status]=pending'))
                ->assertOk()->assertJsonFragment(['reference' => $reference]);

            // Flutterwave brings the payer back: confirmed with Flutterwave, then on to return_url.
            $this->api()->get($this->url('alpha', "admin/rave/callback?status=successful&tx_ref=$reference&transaction_id=987654"))
                ->assertRedirect($this->url('alpha', 'payments/done').'?reference='.$reference.'&payment=paid');

            $this->api($token)->getJson($this->url('alpha', "api/v1/admin/payments/$id"))
                ->assertOk()->assertJsonPath('data.status', 'paid')->assertJsonPath('data.transaction_id', '987654');

            // A paid payment never goes back, whatever the callback says.
            $this->api()->get($this->url('alpha', "admin/rave/callback?status=cancelled&tx_ref=$reference"));
            $this->assertSame('paid', $this->inTenant('alpha', fn () => CustomerPayment::find($id)->payment_status));

            // Writes are not offered.
            $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/payments/$id"), ['amount' => 1])->assertStatus(405);
        } finally {
            $this->inTenant('alpha', fn () => CustomerPayment::query()->whereKey($id)->delete());
        }
    }

    public function test_a_short_payment_is_not_marked_paid(): void
    {
        $this->fakeFlutterwave(amount: 100);
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'));
        $id = null;

        try {
            $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/payments'), [
                'name' => 'Jane Doe', 'email' => 'jane@example.com', 'amount' => 50000,
            ])->assertCreated()->json('data.payment.id');

            $this->api($token)->postJson($this->url('alpha', "api/v1/admin/payments/$id/verify"))
                ->assertOk()->assertJsonPath('data.status', 'pending');
        } finally {
            $this->inTenant('alpha', fn () => CustomerPayment::query()->whereKey($id)->delete());
        }
    }

    public function test_payments_check_role_token_and_input(): void
    {
        $this->fakeFlutterwave();
        $staff = $this->tenantUser('alpha', null, ['projects-dashboard']);
        $this->api($this->token('alpha', $staff))->getJson($this->url('alpha', 'api/v1/admin/payments'))->assertForbidden();

        $admin = $this->tenantUser('alpha', 'Super Admin');
        $this->api($this->token('alpha', $admin, ['payments:read']))
            ->postJson($this->url('alpha', 'api/v1/admin/payments'), ['name' => 'X', 'email' => 'x@example.com', 'amount' => 10])->assertForbidden();

        $token = $this->token('alpha', $admin, ['admin:read', 'admin:write']);
        $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/payments'), ['name' => 'X'])
            ->assertUnprocessable()->assertJsonValidationErrors(['email', 'amount']);
        $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/payments'), [
            'name' => 'X', 'email' => 'x@example.com', 'amount' => 10, 'return_url' => 'https://evil.example.org/x',
        ])->assertUnprocessable()->assertJsonValidationErrors(['return_url']);
        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/payments?filter[status]=nonsense'))->assertUnprocessable();
    }

    public function test_the_admin_payment_form_still_redirects_to_flutterwave(): void
    {
        $this->fakeFlutterwave();
        $admin = $this->tenantUser('alpha', 'Super Admin');

        try {
            $this->actingAs($admin)->post($this->url('alpha', 'admin/payments'), [
                'name' => 'Web Payer', 'email' => 'web@example.com', 'amount' => 2000, 'phone' => '0700000000',
            ])->assertRedirect('https://checkout.flutterwave.com/v3/hosted/pay/test');
        } finally {
            $this->inTenant('alpha', fn () => CustomerPayment::where('customer_email', 'web@example.com')->delete());
        }
    }

    public function test_the_projects_dashboard_is_served_as_json_and_on_the_admin_screen(): void
    {
        $admin = $this->tenantUser('alpha', 'Super Admin');
        $was = $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->value('is_module_active'));

        try {
            $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => 0]));
            $this->api($this->token('alpha', $admin, ['projects:read']))->getJson($this->url('alpha', 'api/v1/admin/projects/dashboard'))->assertNotFound();
            $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => 1]));

            $this->api($this->token('alpha', $admin, ['projects:read']))->getJson($this->url('alpha', 'api/v1/admin/projects/dashboard'))
                ->assertOk()
                ->assertJsonStructure(['data' => [
                    'overview' => ['total_projects', 'completed', 'in_progress', 'overdue', 'on_time_completion_rate'],
                    'tasks' => ['total', 'completed', 'overdue', 'by_priority'],
                    'finance' => ['project_value', 'revenue', 'costs', 'net_profit', 'profit_margin'],
                    'distribution' => ['status', 'priority', 'category', 'branch', 'client'],
                    'trends' => ['projects', 'finance'],
                    'project_managers', 'staff' => ['top_paid', 'budgets'],
                    'lists' => ['top_performing', 'recent', 'upcoming_deadlines', 'high_risk', 'over_budget'],
                ]])
                ->assertJsonCount(12, 'data.trends.projects');

            $this->api($this->token('alpha', $admin, ['blogs:read']))->getJson($this->url('alpha', 'api/v1/admin/projects/dashboard'))->assertForbidden();
            $this->api($this->token('alpha', $this->tenantUser('alpha')))->getJson($this->url('alpha', 'api/v1/admin/projects/dashboard'))->assertForbidden();

            $this->actingAs($admin)->get($this->url('alpha', 'admin/projects/analytics/dashboard'))->assertOk();
        } finally {
            $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => $was]));
        }
    }

    public function test_a_discount_category_is_switched_on_and_off(): void
    {
        $id = $this->inTenant('alpha', fn () => DiscountCategory::forceCreate([
            'name' => 'Toggle '.uniqid(), 'slug' => 'toggle-'.Str::lower(Str::random(8)), 'is_active' => true, 'sort_order' => 0,
        ])->id);
        $path = "api/v1/admin/discount-categories/$id/toggle";

        try {
            $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['discount-categories:write']);
            $this->api($token)->patchJson($this->url('alpha', $path))->assertOk()->assertJsonPath('data.is_active', false);
            $this->api($token)->patchJson($this->url('alpha', $path))->assertOk()->assertJsonPath('data.is_active', true);

            $reader = $this->token('alpha', $this->tenantUser('alpha', null, ['discount-category-list']), ['admin:write']);
            $this->api($reader)->patchJson($this->url('alpha', $path))->assertForbidden();

            // GET /admin/modules lists the switch among the module's actions.
            $modules = $this->api($this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']))
                ->getJson($this->url('alpha', 'api/v1/admin/modules'))->assertOk()->json('data');
            $this->assertContains('toggle', collect($modules)->firstWhere('key', 'discount-categories')['actions'] ?? []);
            $this->assertNotContains('toggle', collect($modules)->firstWhere('key', 'brands')['actions'] ?? ['toggle']);
        } finally {
            $this->inTenant('alpha', fn () => DiscountCategory::withTrashed()->whereKey($id)->forceDelete());
        }
    }
}
