<?php

namespace App\Services\Website\Shop;

use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Carts for a separate front-end. A cart is known by its key, which the front-end
 * keeps (e.g. in localStorage). Prices are read from the products every time, so a
 * cart never shows an old price. OrderService turns a cart into an order.
 */
class CartService
{
    /** Carts nobody touched for this long are deleted. */
    public const KEEP_DAYS = 30;

    public function __construct(private ShopProducts $products) {}

    /** Validation of one line. $prefix: "items.*." when there is a list. */
    public static function itemRules(string $prefix = ''): array
    {
        return [
            $prefix.'id' => ['required', 'string', 'regex:/^p\d{1,18}$/'],
            $prefix.'qty' => ['required', 'integer', 'min:1', 'max:'.self::maxQuantity()],
        ];
    }

    public static function maxQuantity(): int
    {
        return (int) config('shop.max_quantity', 9999);
    }

    /** @param  list<array{id: string, qty: int}>  $items */
    public function create(array $items = []): Cart
    {
        // Housekeeping here, a few at a time, instead of another scheduled command.
        Cart::query()->where('updated_at', '<', now()->subDays(self::KEEP_DAYS))->limit(100)->delete();

        return DB::transaction(function () use ($items) {
            $cart = Cart::create(['key' => Str::random(40)]);
            foreach ($items as $i => $item) {
                $this->put($cart, $item['id'], (int) $item['qty'], add: true, field: "items.$i.id");
            }

            return $cart;
        });
    }

    public function find(string $key): Cart
    {
        $cart = Cart::query()->where('key', $key)->first();
        abort_unless($cart, 404, 'This cart was not found. It may have expired or been ordered already.');

        return $cart;
    }

    /** Adds to what is in the cart already. */
    public function add(Cart $cart, string $product, int $quantity): void
    {
        DB::transaction(fn () => $this->put($cart, $product, $quantity, add: true));
    }

    /** Sets the quantity of a product that is in the cart. */
    public function change(Cart $cart, string $product, int $quantity): void
    {
        abort_unless($cart->items()->where('product_id', ShopProducts::id($product))->exists(), 404, 'This product is not in the cart.');
        DB::transaction(fn () => $this->put($cart, $product, $quantity, add: false));
    }

    public function remove(Cart $cart, string $product): void
    {
        $deleted = $cart->items()->where('product_id', ShopProducts::id($product))->delete();
        abort_unless($deleted, 404, 'This product is not in the cart.');
        $cart->touch();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
        $cart->touch();
    }

    /** The cart with today's prices. Lines that can no longer be bought are kept, marked, and not counted. */
    public function present(Cart $cart): array
    {
        $items = $cart->items()->get();
        $products = $this->products->byIds($items->pluck('product_id')->all());

        $lines = $items->map(function ($item) use ($products) {
            $product = $products->get($item->product_id);
            $price = $product?->effective_price;
            $full = (int) $product?->product_selling_price;

            return [
                'id' => 'p'.$item->product_id,
                'name' => $product?->product_name,
                'unit' => $product?->unit?->unit_name,
                'image' => $product ? ShopProducts::image($product) : null,
                'price' => $price,
                'old_price' => $product && $full > $price ? $full : null,
                'qty' => $item->quantity,
                'total' => $product ? $price * $item->quantity : 0,
                'available' => $product !== null,
                'in_stock' => $product !== null && ShopProducts::stock($product) >= $item->quantity,
            ];
        });
        $subtotal = (int) $lines->sum('total');

        return [
            'key' => $cart->key,
            'items' => $lines->all(),
            'count' => (int) $lines->where('available', true)->sum('qty'),
            'currency' => config('shop.currency', 'UGX'),
            'totals' => ['subtotal' => $subtotal, 'delivery' => 0, 'total' => $subtotal],
            'ready' => $lines->isNotEmpty() && $lines->every('available'),
            'expires_at' => $cart->updated_at->copy()->addDays(self::KEEP_DAYS)->toIso8601String(),
        ];
    }

    private function put(Cart $cart, string $reference, int $quantity, bool $add, string $field = 'id'): void
    {
        $id = ShopProducts::id($reference);
        if (! $id || $this->products->byIds([$id])->isEmpty()) {
            throw ValidationException::withMessages([$field => 'This product is not available.']);
        }

        // One change at a time per cart, so two quick clicks both count.
        Cart::query()->whereKey($cart->id)->lockForUpdate()->firstOrFail();
        $item = $cart->items()->firstOrNew(['product_id' => $id]);
        $item->quantity = min(self::maxQuantity(), $quantity + ($add ? (int) $item->quantity : 0));
        $item->save();
        $cart->touch();
    }
}
