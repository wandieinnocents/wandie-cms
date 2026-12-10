<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\PlaceOrderRequest;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Shop orders for a separate front-end (React, mobile):
 *   POST /api/v1/shop/orders                      place an order (prices come from the database)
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

    public function pay(Request $request, string $number): JsonResponse
    {
        $order = $this->orders->findForCustomer($number, (string) $request->input('key', ''));
        abort_unless($order, 404, 'Order not found.');

        $url = $this->orders->restartPayment($order);

        return ApiResponse::success(['payment_url' => $url, 'redirect' => $url], 'Payment started.');
    }
}
