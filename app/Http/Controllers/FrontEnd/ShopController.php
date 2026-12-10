<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quotation;
use App\Services\Payments\PaymentGatewayManager;
use App\Services\Website\FrontendContent;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Website checkout and quote form. Both are sent by the template's app.js as JSON.
 * Prices are never taken from the browser: every line is priced again here from the
 * product in the database (with any running discount). Delivery (site delivery or
 * pickup) is only an option and adds nothing to the total.
 */
class ShopController extends Controller
{
    /** Permission categories that switch online orders and quotation requests on and off. */
    public const ORDERS_MODULE = 77;
    public const QUOTATIONS_MODULE = 78;

    public function placeOrder(Request $request): JsonResponse
    {
        if (! is_module_active(self::ORDERS_MODULE)) {
            return response()->json(['message' => 'Online ordering is not available right now. Please call us to order.'], 503);
        }

        $maxQty = (int) config('shop.max_quantity', 9999);
        $pickup = $request->input('delivery') === 'pickup';

        $data = $request->validate([
            'customer.firstName' => ['required', 'string', 'max:120'],
            'customer.lastName' => ['required', 'string', 'max:120'],
            'customer.phone' => ['required', 'string', 'max:40', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'customer.email' => ['required', 'email', 'max:190'],
            'customer.company' => ['nullable', 'string', 'max:190'],
            'customer.address' => [$pickup ? 'nullable' : 'required', 'string', 'max:500'],
            'customer.city' => [$pickup ? 'nullable' : 'required', 'string', 'max:120'],
            'customer.notes' => ['nullable', 'string', 'max:2000'],
            'delivery' => ['required', 'in:delivery,pickup'],
            'payment' => ['required', 'string', \Illuminate\Validation\Rule::in(array_column(app(FrontendContent::class)->paymentMethods(), 'slug'))],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.id' => ['required', 'string', 'regex:/^p\d+$/'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:'.$maxQty],
        ], [
            'customer.phone.regex' => 'Please enter a valid phone number.',
            'items.required' => 'Your cart is empty.',
        ], [
            'customer.firstName' => 'first name', 'customer.lastName' => 'last name', 'customer.phone' => 'phone number',
            'customer.email' => 'email address', 'customer.address' => 'delivery address', 'customer.city' => 'town or city',
        ]);

        // Merge repeated lines for the same product.
        $wanted = [];
        foreach ($data['items'] as $item) {
            $id = (int) substr($item['id'], 1);
            $wanted[$id] = min($maxQty, ($wanted[$id] ?? 0) + (int) $item['qty']);
        }

        $products = Product::query()
            ->with('unit')
            ->whereIn('id', array_keys($wanted))
            ->where('product_status', 1)
            ->where(fn ($q) => $q->whereNull('product_type')->orWhere('product_type', '!=', 'service'))
            ->whereNotNull('product_selling_price')
            ->get()
            ->keyBy('id');

        $missing = array_values(array_diff(array_keys($wanted), $products->keys()->all()));
        if ($missing) {
            return response()->json([
                'message' => 'Some items in your cart are no longer available. They have been removed; please check your cart and try again.',
                'unavailable' => array_map(fn ($id) => 'p'.$id, $missing),
            ], 422);
        }

        $c = $data['customer'];
        // Site delivery or pickup is only an option: it does not change the order total.
        $deliveryFee = 0;

        $order = DB::transaction(function () use ($wanted, $products, $c, $data, $pickup, $deliveryFee, $request) {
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
                'ip_address' => $request->ip(),
            ]);
            $order->items()->createMany($lines);

            return $order;
        });

        // Online payment: send the customer to the provider's payment page.
        $redirect = null;
        if ($gateway = $this->gateways->find($order->payment_method)) {
            try {
                // The provider's page is shown inside our own payment page (site menu and footer around it).
                $redirect = PaymentController::paymentPage($order, $gateway->startPayment($order));
            } catch (\Throwable $e) {
                Log::error('Starting '.$gateway->name().' payment failed for order '.$order->order_number.': '.$e->getMessage());
                $order->forceFill([
                    'payment_status' => 'failed',
                    'status' => 'cancelled',
                    'admin_notes' => trim($order->admin_notes."\nOnline payment could not be started; the customer was asked to choose another method."),
                ])->save();

                return response()->json([
                    'message' => 'We could not start the '.$gateway->name().' payment right now. Please choose another payment method or try again shortly.',
                ], 502);
            }
        }

        return response()->json([
            'order' => $this->orderForWebsite($order->load('items'), $products),
            'redirect' => $redirect,
        ], 201);
    }

    public function __construct(private PaymentGatewayManager $gateways)
    {
    }

    public function requestQuote(Request $request): JsonResponse
    {
        if (! is_module_active(self::QUOTATIONS_MODULE)) {
            return response()->json(['message' => 'Quotation requests are not available right now. Please call us.'], 503);
        }

        $data = $request->validate([
            'customer.name' => ['required', 'string', 'max:190'],
            'customer.company' => ['nullable', 'string', 'max:190'],
            'customer.phone' => ['required', 'string', 'max:40', 'regex:/^[+0-9 ()\-]{9,18}$/'],
            'customer.email' => ['nullable', 'email', 'max:190'],
            'customer.type' => ['required', 'string', 'max:190'],
            'customer.location' => ['nullable', 'string', 'max:190'],
            'customer.budget' => ['nullable', 'string', 'max:120'],
            'customer.start' => ['nullable', 'date'],
            'customer.notes' => ['required', 'string', 'max:5000'],
        ], [
            'customer.phone.regex' => 'Please enter a valid phone number.',
        ], [
            'customer.name' => 'full name', 'customer.phone' => 'phone number', 'customer.email' => 'email address',
            'customer.type' => 'what you need a quote for', 'customer.notes' => 'project description',
        ]);

        $c = $data['customer'];
        $quotation = Quotation::create([
            'quotation_number' => Quotation::newNumber(),
            'name' => $c['name'],
            'company' => $c['company'] ?? null,
            'phone' => $c['phone'],
            'email' => $c['email'] ?? null,
            'request_type' => $c['type'],
            'location' => $c['location'] ?? null,
            'budget' => $c['budget'] ?? null,
            'preferred_date' => $c['start'] ?? null,
            'details' => $c['notes'],
            'valid_until' => now()->addDays((int) config('shop.quote_validity_days', 14))->toDateString(),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['quote' => [
            'number' => $quotation->quotation_number,
            'date' => $quotation->created_at->toIso8601String(),
            'validUntil' => $quotation->valid_until->toIso8601String(),
            'customer' => [
                'name' => $quotation->name, 'company' => (string) $quotation->company, 'phone' => $quotation->phone,
                'email' => (string) $quotation->email, 'type' => $quotation->request_type, 'location' => (string) $quotation->location,
                'budget' => (string) $quotation->budget, 'start' => optional($quotation->preferred_date)->toDateString() ?? '',
                'notes' => $quotation->details,
            ],
        ]], 201);
    }

    /** The saved order in the shape the website's thank-you page reads. */
    private function orderForWebsite(Order $order, $products): array
    {
        return [
            'number' => $order->order_number,
            'date' => $order->created_at->toIso8601String(),
            'customer' => [
                'firstName' => $order->first_name, 'lastName' => $order->last_name, 'phone' => $order->phone,
                'email' => (string) $order->email, 'company' => (string) $order->company,
                'address' => (string) $order->address, 'city' => (string) $order->city, 'notes' => (string) $order->notes,
            ],
            'delivery' => $order->delivery_method,
            'payment' => $order->payment_method,
            'paymentLabel' => $order->payment_label,
            'paymentStatus' => $order->payment_status,
            'online' => $this->gateways->isOnline($order->payment_method),
            // Lets the customer try the online payment again from the thank-you page.
            'retryUrl' => $this->gateways->isOnline($order->payment_method)
                ? \Illuminate\Support\Facades\URL::signedRoute('payments.retry', $order->order_number)
                : null,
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
