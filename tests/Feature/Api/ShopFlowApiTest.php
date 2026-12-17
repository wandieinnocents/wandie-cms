<?php

namespace Tests\Feature\Api;

use App\Models\Cart;
use App\Models\Order;
use App\Models\PaymentMethod;
use App\Models\PermissionCategory;
use App\Models\Product;
use App\Services\Api\Docs\ApiDocs;
use App\Services\Api\Docs\ApiResponseExamples;
use App\Services\Website\Shop\OrderService;
use App\Services\Website\Shop\ShopProducts;
use Illuminate\Support\Facades\DB;
use Tests\TenancyTestCase;

/** The online shop for a separate front-end: products, cart, checkout, order, tracking. */
class ShopFlowApiTest extends TenancyTestCase
{
    private array $products = [];

    private array $modules = [];

    private ?int $addedMethod = null;

    private string $word;

    protected function setUp(): void
    {
        parent::setUp();
        $this->word = 'Flow'.uniqid();

        $this->inTenant('alpha', function () {
            $ids = [OrderService::MODULE, ShopProducts::MODULE];
            $this->modules = PermissionCategory::whereIn('id', $ids)->pluck('is_module_active', 'id')->all();
            PermissionCategory::whereIn('id', $ids)->update(['is_module_active' => 1]);
            if (! PaymentMethod::where('slug', 'cash')->exists()) {
                $this->addedMethod = DB::table('payment_methods')->insertGetId(['name' => 'Cash', 'slug' => 'cash', 'is_active' => 1, 'created_by' => 1, 'updated_by' => 1]);
            }
            // Cheap, dear but discounted to 500, a service, and a switched-off product.
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            foreach ([
                'cheap' => ['product_selling_price' => 1000, 'product_stock_quantity' => 5],
                'sale' => ['product_selling_price' => 2000, 'product_stock_quantity' => 0, 'discount_type' => 'percent', 'discount_value' => 75],
                'service' => ['product_selling_price' => 10, 'product_type' => 'service'],
                'off' => ['product_selling_price' => 10, 'product_status' => 0],
            ] as $name => $values) {
                $this->products[$name] = DB::table('products')->insertGetId($values + [
                    'product_name' => "$this->word $name", 'product_type' => 'product', 'product_status' => 1, 'product_cost_price' => 777,
                    'supplier_id' => 1, 'brand_id' => 1, 'unit_id' => 1, 'parent_product_category_id' => 1, 'product_category_id' => 1,
                    'created_by' => 1, 'updated_by' => 1, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        });
    }

    protected function tearDown(): void
    {
        $this->inTenant('alpha', function () {
            Order::withTrashed()->where('email', $this->word.'@example.com')->get()->each(function (Order $order) {
                $order->items()->delete();
                $order->forceDelete();
            });
            Cart::query()->delete();
            Product::withTrashed()->whereIn('id', $this->products)->forceDelete();
            foreach ($this->modules as $id => $active) {
                PermissionCategory::whereKey($id)->update(['is_module_active' => $active]);
            }
            if ($this->addedMethod) {
                DB::table('payment_methods')->where('id', $this->addedMethod)->delete();
            }
        });
        parent::tearDown();
    }

    private function shop(string $path): string
    {
        return $this->url('alpha', 'api/v1/shop/'.$path);
    }

    private function reference(string $name): string
    {
        return 'p'.$this->products[$name];
    }

    private function orderBody(array $more): array
    {
        return $more + [
            'customer' => ['firstName' => 'Jane', 'lastName' => 'Doe', 'phone' => '+256700000000', 'email' => $this->word.'@example.com'],
            'delivery' => 'pickup', 'payment' => 'cash',
        ];
    }

    public function test_products_are_listed_filtered_and_sorted_by_the_price_the_customer_pays(): void
    {
        $ids = fn (string $query) => array_column($this->api()->getJson($this->shop("products?search={$this->word}&$query"))->assertOk()->json('data'), 'id');
        [$cheap, $sale] = [$this->reference('cheap'), $this->reference('sale')];

        $this->assertSame([$cheap, $sale], $ids('sort=name'), 'services and switched-off products are not sold');
        $this->assertSame([$sale, $cheap], $ids('sort=price'));
        $this->assertSame([$cheap, $sale], $ids('sort=-price'));
        $this->assertSame([$sale], $ids('filter[max_price]=999'));
        $this->assertSame([$cheap], $ids('filter[min_price]=501'));
        $this->assertSame([$sale], $ids('filter[on_sale]=1'));
        $this->assertSame([$cheap], $ids('filter[in_stock]=1'));
        $this->assertSame([], $ids('filter[category]=no-such-category'));
        $this->api()->getJson($this->shop('products?sort=cost'))->assertStatus(422);

        $product = $this->api()->getJson($this->shop("products/$sale"))->assertOk()
            ->assertJsonPath('data.price', 500)->assertJsonPath('data.old_price', 2000)->assertJsonPath('data.in_stock', false);
        $this->assertNotEmpty($product->json('data.discount'));
        $this->assertArrayNotHasKey('product_cost_price', $product->json('data'));
        $this->api()->getJson($this->shop('products/'.$this->reference('service')))->assertNotFound();
        $categories = $this->api()->getJson($this->shop('categories'))->assertOk()->json('data');
        $this->assertSame(
            array_column($this->api()->getJson($this->shop('catalog'))->json('data.categories'), 'image', 'slug'),
            array_column($categories, 'image', 'slug'),
        );
        $this->api()->getJson($this->shop('brands'))->assertOk();
    }

    public function test_a_cart_is_filled_changed_ordered_tracked_and_cancelled(): void
    {
        [$cheap, $sale] = [$this->reference('cheap'), $this->reference('sale')];

        $key = $this->api()->postJson($this->shop('cart'), ['items' => [['id' => $cheap, 'qty' => 1]]])->assertCreated()->json('data.key');
        $this->api()->postJson($this->shop("cart/$key/items"), ['id' => $cheap, 'qty' => 2])->assertOk()->assertJsonPath('data.items.0.qty', 3);
        $this->api()->postJson($this->shop("cart/$key/items"), ['id' => $sale, 'qty' => 4])->assertOk()->assertJsonPath('data.totals.total', 5000);
        $this->api()->patchJson($this->shop("cart/$key/items/$cheap"), ['qty' => 1])->assertOk()->assertJsonPath('data.totals.total', 3000);
        $this->api()->postJson($this->shop("cart/$key/items"), ['id' => $this->reference('service'), 'qty' => 1])->assertStatus(422);
        $this->api()->deleteJson($this->shop("cart/$key/items/$sale"))->assertOk()->assertJsonPath('data.count', 1);
        $this->api()->deleteJson($this->shop("cart/$key/items/$sale"))->assertNotFound();
        $this->api()->postJson($this->shop("cart/$key/items"), ['id' => $sale, 'qty' => 2])->assertOk();
        // Another site does not know this cart.
        $this->assertNull($this->inTenant('beta', fn () => Cart::where('key', $key)->first()));

        $this->api()->getJson($this->shop('checkout'))->assertOk()->assertJsonPath('data.open', true);
        $placed = $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $key]))->assertCreated()
            ->assertJsonPath('data.order.totals.total', 2000)->assertJsonPath('data.order.status', 'pending')->assertJsonPath('data.payment_url', null);
        $number = $placed->json('data.order.number');
        $access = $placed->json('data.access_key');

        // The cart is gone, so a second click cannot order it again.
        $this->api()->getJson($this->shop("cart/$key"))->assertNotFound();
        $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $key]))->assertNotFound();

        $this->api()->getJson($this->shop("orders/$number?key=$access"))->assertOk()->assertJsonPath('data.statusLabel', 'Pending');
        $this->api()->postJson($this->shop('orders/track'), ['number' => $number, 'email' => 'other@example.com'])->assertNotFound();
        $this->api()->postJson($this->shop('orders/track'), ['number' => $number, 'email' => strtoupper($this->word).'@example.com'])
            ->assertOk()->assertJsonPath('data.access_key', $access);

        $this->api()->postJson($this->shop("orders/$number/cancel"), ['key' => 'wrong'])->assertNotFound();
        $this->api()->postJson($this->shop("orders/$number/cancel"), ['key' => $access])->assertOk()->assertJsonPath('data.status', 'cancelled');
        $this->api()->postJson($this->shop("orders/$number/cancel"), ['key' => $access])->assertStatus(409);
    }

    public function test_a_cart_is_kept_when_ordering_fails_and_ordered_only_once(): void
    {
        $cheap = $this->reference('cheap');
        $sale = $this->reference('sale');
        $key = $this->api()->postJson($this->shop('cart'), ['items' => [['id' => $cheap, 'qty' => 1], ['id' => $sale, 'qty' => 1]]])->json('data.key');

        $this->inTenant('alpha', fn () => Cart::where('key', $key)->update(['ordering_at' => now()]));
        $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $key]))->assertStatus(409);
        $this->inTenant('alpha', fn () => Cart::where('key', $key)->update(['ordering_at' => null]));

        // A product stops being sold: the cart marks it, ordering names it and takes it out.
        $this->inTenant('alpha', fn () => DB::table('products')->where('id', $this->products['sale'])->update(['product_status' => 0]));
        $this->api()->getJson($this->shop("cart/$key"))->assertOk()->assertJsonPath('data.ready', false)->assertJsonPath('data.totals.total', 1000);
        $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $key]))->assertStatus(422)->assertJsonPath('errors.unavailable', [$sale]);
        $this->api()->getJson($this->shop("cart/$key"))->assertOk()->assertJsonPath('data.ready', true);
        $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $key]))->assertCreated();
    }

    public function test_orders_without_a_cart_still_work_and_need_items(): void
    {
        $this->api()->postJson($this->shop('orders'), $this->orderBody(['items' => [['id' => $this->reference('cheap'), 'qty' => 2]]]))
            ->assertCreated()->assertJsonPath('data.order.totals.total', 2000);
        $this->api()->postJson($this->shop('orders'), $this->orderBody([]))->assertStatus(422)->assertJsonPath('errors.items.0', 'Your cart is empty.');
    }

    public function test_a_paid_or_confirmed_order_is_not_cancelled_by_the_customer(): void
    {
        $placed = $this->api()->postJson($this->shop('orders'), $this->orderBody(['items' => [['id' => $this->reference('cheap'), 'qty' => 1]]]))->json('data');
        $number = $placed['order']['number'];

        foreach ([['payment_status' => 'paid'], ['payment_status' => 'pending'], ['payment_status' => 'unpaid', 'status' => 'confirmed']] as $state) {
            $this->inTenant('alpha', fn () => Order::where('order_number', $number)->update($state));
            $this->api()->postJson($this->shop("orders/$number/cancel"), ['key' => $placed['access_key']])->assertStatus(409);
        }
    }

    public function test_the_cart_needs_the_orders_module(): void
    {
        $this->inTenant('alpha', fn () => PermissionCategory::whereKey(OrderService::MODULE)->update(['is_module_active' => 0]));

        $this->api()->postJson($this->shop('cart'))->assertStatus(503);
        $this->api()->getJson($this->shop('checkout'))->assertOk()->assertJsonPath('data.open', false);
    }

    /** The handwritten examples in the docs have the keys the API really answers. */
    public function test_the_documented_cart_and_order_examples_match(): void
    {
        $cart = $this->api()->postJson($this->shop('cart'), ['items' => [['id' => $this->reference('cheap'), 'qty' => 1]]])->json('data');
        $order = $this->api()->postJson($this->shop('orders'), $this->orderBody(['cart' => $cart['key']]))->json('data');

        $example = fn (string $page, string $id) => $this->inTenant('alpha', function () use ($page, $id) {
            $page = app(ApiDocs::class)->page($page);

            return app(ApiResponseExamples::class)->success(collect($page['endpoints'])->firstWhere('id', $id), $page, $this->url('alpha', 'api/v1'))['body']['data'];
        });
        $cartExample = $example('cart', 'create-a-cart');
        $orderExample = $example('checkout-and-orders', 'place-an-order');

        $this->assertSame(array_keys($cart), array_keys($cartExample));
        $this->assertSame(array_keys($cart['items'][0]), array_keys($cartExample['items'][0]));
        $this->assertEqualsCanonicalizing(array_keys($order), array_keys($orderExample));
        $this->assertSame(array_keys($order['order']), array_keys($orderExample['order']));
        $this->assertSame(array_keys($order['order']['items'][0]), array_keys($orderExample['order']['items'][0]));
    }
}
