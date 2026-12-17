<?php

namespace App\Services\Website\Shop;

use App\Http\Controllers\FrontEnd\PaymentController;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use App\Services\Payments\Contracts\PaymentGateway;
use App\Services\Payments\PaymentGatewayManager;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\URL;

/**
 * Online orders from the website checkout or the API. Prices are never taken
 * from the client: every line is priced again from the product in the database
 * (with any running discount). Delivery or pickup is only an option and adds
 * nothing to the total.
 */
class OrderService
{
    /** Permission category that switches online orders on and off. */
    public const MODULE = 77;

    public function __construct(private PaymentGatewayManager $gateways) {}

    public function enabled(): bool
    {
        return is_module_active(self::MODULE);
    }

    /** @throws ShopUnavailable when the module is switched off */
    public function ensureEnabled(): void
    {
        if (! $this->enabled()) {
            throw new ShopUnavailable('Online ordering is not available right now. Please call us to order.');
        }
    }

    /**
     * Saves the order and, for an online payment method, starts the payment.
     *
     * @param  array  $data  validated App\Http\Requests\Website\PlaceOrderRequest data
     * @return array{order: array, redirect: ?string}
     *
     * @throws ShopUnavailable
     */
    public function place(array $data, ?string $ip = null, bool $api = false, ?string $returnUrl = null): array
    {
        $this->ensureEnabled();

        return empty($data['cart'])
            ? $this->placeItems($data, $ip, $api, $returnUrl)
            : $this->placeCart($data, $ip, $api, $returnUrl);
    }

    /**
     * Orders what is in a cart, once: a second submit while the first is running is
     * refused, and the cart is gone when the order is placed. When placing fails (e.g.
     * the payment provider is down) the cart is kept, to try again.
     */
    private function placeCart(array $data, ?string $ip, bool $api, ?string $returnUrl): array
    {
        $cart = Cart::query()->where('key', $data['cart'])->first();
        if (! $cart) {
            throw new ShopUnavailable('This cart was not found. It may have expired or been ordered already.', 404);
        }
        // The time limit frees a cart whose order was cut off half way.
        $claimed = Cart::query()->whereKey($cart->id)
            ->where(fn ($q) => $q->whereNull('ordering_at')->orWhere('ordering_at', '<', now()->subMinutes(2)))
            ->update(['ordering_at' => now()]);
        if (! $claimed) {
            throw new ShopUnavailable('This cart is already being ordered.', 409);
        }

        try {
            $data['items'] = $cart->items()->get()->map(fn ($item) => ['id' => 'p'.$item->product_id, 'qty' => $item->quantity])->all();
            if ($data['items'] === []) {
                throw new ShopUnavailable('Your cart is empty.', 422);
            }
            $placed = $this->placeItems($data, $ip, $api, $returnUrl, $cart);
        } catch (\Throwable $e) {
            Cart::query()->whereKey($cart->id)->update(['ordering_at' => null]);

            throw $e;
        }
        $cart->delete();

        return $placed;
    }

    private function placeItems(array $data, ?string $ip, bool $api, ?string $returnUrl, ?Cart $cart = null): array
    {
        $wanted = $this->quantities($data['items']);
        $products = $this->availableProducts(array_keys($wanted));

        $missing = array_values(array_diff(array_keys($wanted), $products->keys()->all()));
        if ($missing) {
            $cart?->items()->whereIn('product_id', $missing)->delete();
            throw new ShopUnavailable(
                'Some items in your cart are no longer available. They have been removed; please check your cart and try again.',
                422,
                ['unavailable' => array_map(fn ($id) => 'p'.$id, $missing)],
            );
        }

        $order = $this->save($wanted, $products, $data, $ip, $returnUrl);

        if (! $api) {
            return [
                'order' => $this->present($order->load('items'), $products),
                'redirect' => $this->startPayment($order),
            ];
        }

        // API clients have no session with this site: they get the provider's page
        // itself, and a key to read the order and retry its payment later.
        $paymentUrl = $this->startPayment($order, framed: false);

        return [
            'order' => $this->present($order->load('items'), $products, api: true),
            'access_key' => $this->accessKey($order),
            'redirect' => $paymentUrl,
            'payment_url' => $paymentUrl,
        ];
    }

    /**
     * A key that proves the caller placed the order: needed to read it and to
     * retry its payment through the API (order numbers alone can be guessed).
     */
    public function accessKey(Order $order): string
    {
        return hash_hmac('sha256', (tenant('id') ?? 'central').'|'.$order->order_number, (string) config('app.key'));
    }

    /** The order with that number, if $key is its access key. */
    public function findForCustomer(string $number, string $key): ?Order
    {
        $order = Order::with('items')->where('order_number', $number)->first();

        return $order && hash_equals($this->accessKey($order), $key) ? $order : null;
    }

    /** The order with that number, if it was placed with $email (a customer who lost the access key). */
    public function track(string $number, string $email): ?Order
    {
        $order = Order::with('items')->where('order_number', trim($number))->first();

        return $order && $order->email && mb_strtolower($order->email) === mb_strtolower(trim($email)) ? $order : null;
    }

    /**
     * The customer cancels an order the shop has not confirmed and that is not paid.
     * Refused while an online payment is open: it could still go through.
     *
     * @throws ShopUnavailable
     */
    public function cancel(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);
            $reason = match (true) {
                $order->status === 'cancelled' => 'This order is already cancelled.',
                $order->payment_status === PaymentGateway::PAID => 'This order is already paid. Please contact us to cancel it.',
                $order->payment_status === PaymentGateway::PENDING => 'A payment for this order is still open. Please contact us to cancel it.',
                $order->status !== 'pending' => 'This order is already being prepared. Please contact us to cancel it.',
                default => null,
            };
            if ($reason) {
                throw new ShopUnavailable($reason, 409);
            }

            $order->forceFill([
                'status' => 'cancelled',
                'admin_notes' => trim($order->admin_notes."\nCancelled by the customer."),
            ])->save();

            return $order->load('items');
        });
    }

    /**
     * Starts a new online payment for an unpaid order and returns the provider's
     * payment page.
     *
     * @throws ShopUnavailable when the order is paid, cancelled or cannot be paid online
     */
    public function restartPayment(Order $order): string
    {
        $provider = $this->gateways->find($order->payment_method);
        if (! $provider) {
            throw new ShopUnavailable('This order is not paid online.', 422);
        }
        if ($order->payment_status === PaymentGateway::PAID) {
            throw new ShopUnavailable('This order is already paid.', 409);
        }
        if ($order->status === 'cancelled' || ! $this->gateways->availableAtCheckout($order->payment_method)) {
            throw new ShopUnavailable('This order can no longer be paid online. Please contact us.', 410);
        }

        try {
            return $provider->startPayment($order);
        } catch (\Throwable $e) {
            Log::error('Retrying '.$provider->name().' payment failed for order '.$order->order_number.': '.$e->getMessage());

            throw new ShopUnavailable('We could not start the '.$provider->name().' payment right now. Please try again shortly.', 502);
        }
    }

    /**
     * Whether $url may receive the customer after payment: only the site's own
     * front-end (frontend_url) or its own domains, so it is not an open redirect.
     */
    public function allowedReturnUrl(string $url): bool
    {
        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        $scheme = parse_url($url, PHP_URL_SCHEME);
        if ($host === '' || ! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        $tenant = tenant();
        $allowed = [];
        if ($tenant?->frontend_url) {
            $allowed[] = strtolower((string) parse_url($tenant->frontend_url, PHP_URL_HOST));
        }
        foreach ($tenant?->domains ?? [] as $domain) {
            $allowed[] = str_contains($domain->domain, '.')
                ? strtolower($domain->domain)
                : strtolower($domain->domain.'.'.(config('tenancy.central_domains')[0] ?? 'localhost'));
        }

        return in_array($host, array_filter($allowed), true);
    }

    /** Where the customer goes after the provider's page: the order's return_url, or the website's thank-you page. */
    public function afterPaymentUrl(?Order $order, string $status): string
    {
        if ($order?->return_url) {
            $glue = str_contains($order->return_url, '?') ? '&' : '?';

            return $order->return_url.$glue.http_build_query(['order' => $order->order_number, 'payment' => $status]);
        }

        return route('thank-you', array_filter(['payment' => $status, 'order' => $order?->order_number]));
    }

    /** Merges repeated lines for the same product: [product id => quantity]. */
    private function quantities(array $items): array
    {
        $maxQty = (int) config('shop.max_quantity', 9999);
        $wanted = [];
        foreach ($items as $item) {
            $id = (int) substr($item['id'], 1);
            $wanted[$id] = min($maxQty, ($wanted[$id] ?? 0) + (int) $item['qty']);
        }

        return $wanted;
    }

    /** Products that can be ordered online, keyed by id. */
    private function availableProducts(array $ids): Collection
    {
        return Product::query()
            ->with('unit')
            ->whereIn('id', $ids)
            ->sellableOnline()
            ->get()
            ->keyBy('id');
    }

    private function save(array $wanted, Collection $products, array $data, ?string $ip, ?string $returnUrl = null): Order
    {
        $c = $data['customer'];
        $pickup = $data['delivery'] === 'pickup';
        $deliveryFee = 0; // delivery or pickup does not change the total

        return DB::transaction(function () use ($wanted, $products, $c, $data, $pickup, $deliveryFee, $ip, $returnUrl) {
            $lines = [];
            $subtotal = 0;
            foreach ($wanted as $id => $qty) {
                $product = $products[$id];
                $unitPrice = $product->effective_price;
                $lineTotal = $unitPrice * $qty;
                $subtotal += $lineTotal;
                $lines[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->product_name,
                    'product_code' => $product->product_code,
                    'unit' => $product->unit->unit_name ?? null,
                    'unit_price' => $unitPrice,
                    'original_price' => (int) $product->product_selling_price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $order = Order::create([
                'order_number' => Order::newNumber(),
                'first_name' => $c['firstName'],
                'last_name' => $c['lastName'],
                'phone' => $c['phone'],
                'email' => $c['email'],
                'company' => $c['company'] ?? null,
                'delivery_method' => $data['delivery'],
                'address' => $pickup ? null : $c['address'],
                'city' => $pickup ? null : $c['city'],
                'notes' => $c['notes'] ?? null,
                'payment_method' => $data['payment'],
                'payment_status' => 'unpaid',
                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $subtotal + $deliveryFee,
                'status' => 'pending',
                'ip_address' => $ip,
                'return_url' => $returnUrl,
            ]);
            $order->items()->createMany($lines);

            return $order;
        });
    }

    /**
     * For an online payment method: the page that shows the provider's payment
     * form. Null for cash, bank transfer and other offline methods.
     *
     * @throws ShopUnavailable when the provider cannot start the payment
     */
    private function startPayment(Order $order, bool $framed = true): ?string
    {
        $gateway = $this->gateways->find($order->payment_method);
        if (! $gateway) {
            return null;
        }

        try {
            $providerUrl = $gateway->startPayment($order);

            return $framed ? PaymentController::paymentPage($order, $providerUrl) : $providerUrl;
        } catch (\Throwable $e) {
            Log::error('Starting '.$gateway->name().' payment failed for order '.$order->order_number.': '.$e->getMessage());
            $order->forceFill([
                'payment_status' => 'failed',
                'status' => 'cancelled',
                'admin_notes' => trim($order->admin_notes."\nOnline payment could not be started; the customer was asked to choose another method."),
            ])->save();

            throw new ShopUnavailable('We could not start the '.$gateway->name().' payment right now. Please choose another payment method or try again shortly.', 502);
        }
    }

    /** The saved order in the shape the website's thank-you page reads. */
    public function present(Order $order, ?Collection $products = null, bool $api = false): array
    {
        $products ??= Product::whereIn('id', $order->items->pluck('product_id'))->get()->keyBy('id');
        $online = $this->gateways->isOnline($order->payment_method);

        return [
            'number' => $order->order_number,
            'date' => $order->created_at->toIso8601String(),
            'status' => $order->status ?? 'pending',
            'statusLabel' => Order::STATUSES[$order->status ?? 'pending'] ?? ucfirst((string) $order->status),
            'customer' => [
                'firstName' => $order->first_name, 'lastName' => $order->last_name, 'phone' => $order->phone,
                'email' => (string) $order->email, 'company' => (string) $order->company,
                'address' => (string) $order->address, 'city' => (string) $order->city, 'notes' => (string) $order->notes,
            ],
            'delivery' => $order->delivery_method,
            'payment' => $order->payment_method,
            'paymentLabel' => $order->payment_label,
            'paymentStatus' => $order->payment_status,
            'online' => $online,
            // Lets the customer try the online payment again from the thank-you page.
            // API clients retry with POST /api/v1/shop/orders/{number}/pay and the access key instead.
            'retryUrl' => $online && ! $api ? URL::signedRoute('payments.retry', $order->order_number) : null,
            'items' => $order->items->map(function ($item) use ($products) {
                $image = optional($products[$item->product_id] ?? null)->product_image;
                $image = $image ? json_decode($image, true) : null;

                return [
                    'id' => 'p'.$item->product_id,
                    'name' => $item->product_name,
                    'unit' => (string) $item->unit,
                    'price' => (int) $item->unit_price,
                    'qty' => (int) $item->quantity,
                    'total' => (int) $item->line_total,
                    'image' => is_string($image) ? $image : null,
                ];
            })->all(),
            'totals' => [
                'subtotal' => (int) $order->subtotal,
                'delivery' => (int) $order->delivery_fee,
                'total' => (int) $order->total,
            ],
        ];
    }
}
