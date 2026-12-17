<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\PlaceOrderRequest;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\CartService;
use App\Services\Website\Shop\OrderService;
use App\Services\Website\Site\FrontendContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Shop orders for a separate front-end (React, mobile):
 *   GET  /api/v1/shop/checkout                    delivery and payment choices for the checkout page
 *   POST /api/v1/shop/orders                      place an order from a cart or items (prices come from the database)
 *   POST /api/v1/shop/orders/track                find an order by its number and email
 *   POST /api/v1/shop/orders/{number}/cancel      cancel it while it is not confirmed or paid (key in the body)
 *   GET  /api/v1/shop/orders/{number}?key=        the order and its payment status
 *   POST /api/v1/shop/orders/{number}/pay         start the online payment again (key in the body)
 *
 * Placing an order returns `access_key` (needed for the two calls above) and, for an
 * online payment method, `payment_url`: send the customer there. With `return_url`
 * (the site's front-end or own domain) the customer comes back to
 * return_url?order=<number>&payment=paid|pending|failed after paying.
 */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function checkout(FrontendContent $content): JsonResponse
    {
        return ApiResponse::success([
            'open' => $this->orders->enabled(),
            'currency' => config('shop.currency', 'UGX'),
            'delivery_methods' => [
                ['slug' => 'delivery', 'name' => 'Delivery', 'fee' => 0, 'needs_address' => true],
                ['slug' => 'pickup', 'name' => 'Pickup', 'fee' => 0, 'needs_address' => false],
            ],
            'payment_methods' => $content->paymentMethods(),
            'max_quantity' => CartService::maxQuantity(),
        ]);
    }

    public function store(PlaceOrderRequest $request): JsonResponse
    {
        $returnUrl = $request->input('return_url');
        if ($returnUrl !== null && (! is_string($returnUrl) || strlen($returnUrl) > 500 || ! $this->orders->allowedReturnUrl($returnUrl))) {
            throw ValidationException::withMessages(['return_url' => 'The return URL must be on this site\'s front-end (frontend_url) or one of its domains.']);
        }

        return ApiResponse::success($this->orders->place($request->validated(), $request->ip(), api: true, returnUrl: $returnUrl), 'Order received.', 201);
    }

    public function show(Request $request, string $number): JsonResponse
    {
        $order = $this->orders->findForCustomer($number, (string) $request->query('key', ''));
        abort_unless($order, 404, 'Order not found.');

        return ApiResponse::success($this->orders->present($order, api: true));
    }

    public function track(Request $request): JsonResponse
    {
        $data = $request->validate(self::trackRules());
        $order = $this->orders->track($data['number'], $data['email']);
        abort_unless($order, 404, 'No order with this number and email.');

        return ApiResponse::success(['order' => $this->orders->present($order, api: true), 'access_key' => $this->orders->accessKey($order)]);
    }

    public static function trackRules(): array
    {
        return ['number' => ['required', 'string', 'max:40'], 'email' => ['required', 'email', 'max:190']];
    }

    public function cancel(Request $request, string $number): JsonResponse
    {
        $order = $this->orders->findForCustomer($number, (string) $request->input('key', ''));
        abort_unless($order, 404, 'Order not found.');

        return ApiResponse::success($this->orders->present($this->orders->cancel($order), api: true), 'Order cancelled.');
    }

    public function pay(Request $request, string $number): JsonResponse
    {
        $order = $this->orders->findForCustomer($number, (string) $request->input('key', ''));
        abort_unless($order, 404, 'Order not found.');

        $url = $this->orders->restartPayment($order);

        return ApiResponse::success(['payment_url' => $url, 'redirect' => $url], 'Payment started.');
    }
}
