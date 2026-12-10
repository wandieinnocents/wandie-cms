<?php

namespace Tests\Feature\Api;

use App\Models\DiscountCategory;
use App\Models\Faq;
use App\Models\Order;
use App\Models\PermissionCategory;
use App\Models\SeoMeta;
use App\Models\Status;
use App\Models\WebsiteSetting;
use App\Services\Website\Shop\OrderService;
use Illuminate\Support\Str;
use Tests\TenancyTestCase;

/** The back-office screens and shop calls that were added to the API. */
class BackOfficeConversionApiTest extends TenancyTestCase
{
    public function test_a_customer_reads_their_order_with_its_access_key(): void
    {
        $number = 'API-'.strtoupper(uniqid());
        [$id, $key] = $this->inTenant('alpha', function () use ($number) {
            $order = Order::forceCreate([
                'order_number' => $number, 'first_name' => 'Api', 'last_name' => 'Customer', 'phone' => '0700000000',
                'delivery_method' => 'pickup', 'payment_method' => 'cash', 'subtotal' => 1000, 'total' => 1000,
            ]);

            return [$order->id, app(OrderService::class)->accessKey($order)];
        });

        try {
            $this->api()->getJson($this->url('alpha', "api/v1/shop/orders/$number?key=$key"))
                ->assertOk()->assertJsonPath('data.number', $number);
            $this->api()->getJson($this->url('alpha', "api/v1/shop/orders/$number?key=wrong"))->assertNotFound();
            $this->api()->getJson($this->url('beta', "api/v1/shop/orders/$number?key=$key"))->assertNotFound();

            // Cash orders are not paid online.
            $this->api()->postJson($this->url('alpha', "api/v1/shop/orders/$number/pay"), ['key' => $key])->assertStatus(422);
            $this->api()->postJson($this->url('alpha', "api/v1/shop/orders/$number/pay"), ['key' => 'wrong'])->assertNotFound();
        } finally {
            $this->inTenant('alpha', fn () => Order::withTrashed()->whereKey($id)->forceDelete());
        }
    }

    public function test_a_record_goes_through_duplicate_trash_restore_and_permanent_delete(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $base = 'api/v1/admin/discount-categories';
        $name = 'Discount '.uniqid();
        $ids = [];

        try {
            $id = $ids[] = $this->api($token)->postJson($this->url('alpha', $base), ['name' => $name, 'is_active' => true])
                ->assertCreated()->assertJsonPath('data.slug', Str::slug($name))->json('data.id');

            $this->api($token)->patchJson($this->url('alpha', "$base/$id"), ['sort_order' => 3])
                ->assertOk()->assertJsonPath('data.name', $name)->assertJsonPath('data.sort_order', 3);

            $copy = $ids[] = $this->api($token)->postJson($this->url('alpha', "$base/$id/duplicate"))->assertCreated()->json('data.id');
            $this->assertNotEquals($id, $copy);

            $this->api($token)->deleteJson($this->url('alpha', "$base/$id"))->assertOk();
            $trashed = $this->api($token)->getJson($this->url('alpha', "$base?status=trashed"))->assertOk()->json('data');
            $this->assertContains($id, array_column($trashed, 'id'));

            $this->api($token)->patchJson($this->url('alpha', "$base/$id/restore"))->assertOk()->assertJsonPath('data.id', $id);
            $this->api($token)->deleteJson($this->url('alpha', "$base/$id/force-delete"))->assertNotFound(); // not in the trash

            $this->api($token)->deleteJson($this->url('alpha', "$base/$id"))->assertOk();
            $this->api($token)->deleteJson($this->url('alpha', "$base/$id/force-delete"))->assertOk();
            $this->assertFalse($this->inTenant('alpha', fn () => DiscountCategory::withTrashed()->whereKey($id)->exists()));
        } finally {
            $this->inTenant('alpha', fn () => DiscountCategory::withTrashed()->whereIn('id', $ids)->forceDelete());
        }
    }

    public function test_trash_needs_its_own_permission(): void
    {
        $user = $this->tenantUser('alpha', null, ['discount-category-list', 'discount-category-delete']);
        $token = $this->token('alpha', $user, ['admin:read', 'admin:write']);

        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/discount-categories'))->assertOk();
        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/discount-categories?status=trashed'))->assertForbidden();
    }

    public function test_project_statuses_keep_one_name_per_type(): void
    {
        $this->withProjectsModule();
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write']);
        $name = 'Waiting '.uniqid();

        try {
            $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/project-statuses'), ['type' => 'task', 'name' => $name])
                ->assertCreated()->assertJsonPath('data.type', 'task')->json('data.id');

            $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/project-statuses'), ['type' => 'task', 'name' => $name])
                ->assertStatus(422)->assertJsonValidationErrors('name', 'errors');

            $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/project-statuses/$id"), ['color' => '#123456'])
                ->assertOk()->assertJsonPath('data.name', $name)->assertJsonPath('data.color', '#123456');

            $this->api($token)->deleteJson($this->url('alpha', "api/v1/admin/project-statuses/$id"))->assertOk();
        } finally {
            $this->inTenant('alpha', fn () => Status::where('name', $name)->delete());
        }
    }

    public function test_seo_details_are_linked_to_one_page_and_defaults_saved(): void
    {
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read', 'admin:write', 'settings:write']);
        $faqId = $this->inTenant('alpha', fn () => Faq::forceCreate(['question' => 'Seo test?', 'answer' => 'Yes'])->id);
        $before = $this->inTenant('alpha', fn () => WebsiteSetting::group('seo'));

        try {
            $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/seo'), ['target' => 'faq:999999', 'meta_title' => 'x'])
                ->assertStatus(422)->assertJsonValidationErrors('target', 'errors');

            $id = $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/seo'), ['target' => "faq:$faqId", 'meta_title' => 'FAQ title', 'robots' => 'index-follow'])
                ->assertCreated()->assertJsonPath('data.meta_title', 'FAQ title')->json('data.id');

            $this->api($token)->postJson($this->url('alpha', 'api/v1/admin/seo'), ['target' => "faq:$faqId"])->assertStatus(422);

            $this->api($token)->patchJson($this->url('alpha', "api/v1/admin/seo/$id"), ['meta_description' => 'About the FAQ'])
                ->assertOk()->assertJsonPath('data.meta_title', 'FAQ title')->assertJsonPath('data.meta_description', 'About the FAQ');

            $this->api($token)->postJson($this->url('alpha', "api/v1/admin/seo/$id/duplicate"))->assertStatus(405);

            $this->api($token)->patchJson($this->url('alpha', 'api/v1/admin/settings/seo'), ['default_meta_title' => 'Alpha defaults'])
                ->assertOk()->assertJsonPath('data.default_meta_title', 'Alpha defaults');
        } finally {
            $this->inTenant('alpha', function () use ($faqId, $before) {
                SeoMeta::withTrashed()->where('seoable_id', $faqId)->where('seoable_type', Faq::class)->forceDelete();
                Faq::withTrashed()->whereKey($faqId)->forceDelete();
                WebsiteSetting::saveGroup('seo', $before + ['default_meta_title' => null]);
            });
        }
    }

    public function test_the_new_back_office_lists_answer(): void
    {
        $this->withProjectsModule();
        $token = $this->token('alpha', $this->tenantUser('alpha', 'Super Admin'), ['admin:read']);

        foreach (['product-discounts', 'project-staff-payment-budgets', 'project-staff-payments'] as $key) {
            $this->api($token)->getJson($this->url('alpha', "api/v1/admin/$key"))->assertOk();
        }
        $this->api($token)->getJson($this->url('alpha', 'api/v1/admin/product-discounts?filter[status]=running'))->assertOk();
    }

    /** Project Management (module 17) is off on a new site: switch it on for this test. */
    private function withProjectsModule(): void
    {
        $was = $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->value('is_module_active'));
        $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => 1]));
        $this->beforeApplicationDestroyed(fn () => $this->inTenant('alpha', fn () => PermissionCategory::whereKey(17)->update(['is_module_active' => $was])));
    }
}
