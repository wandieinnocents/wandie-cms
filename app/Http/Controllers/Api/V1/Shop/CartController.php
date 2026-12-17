<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Models\Cart;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\CartService;
use App\Services\Website\Shop\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The shopping cart (no token; the cart's key is enough). Every call answers the whole cart.
 *   POST   /api/v1/shop/cart                         new cart, with items if sent
 *   GET    /api/v1/shop/cart/{cart}                  the cart with today's prices
 *   POST   /api/v1/shop/cart/{cart}/items            add a product
 *   PATCH  /api/v1/shop/cart/{cart}/items/{product}  set its quantity
 *   DELETE /api/v1/shop/cart/{cart}/items/{product}  take it out
 *   DELETE /api/v1/shop/cart/{cart}                  empty the cart
 */
class CartController extends Controller
{
    public function __construct(private CartService $carts, private OrderService $orders)
    {
        $this->middleware(function ($request, $next) {
            $this->orders->ensureEnabled();

            return $next($request);
        });
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['items' => ['nullable', 'array', 'max:100']] + CartService::itemRules('items.*.'));

        return $this->answer($request, $this->carts->create($data['items'] ?? []), 'Cart created.', 201);
    }

    public function show(Request $request, string $cart): JsonResponse
    {
        return $this->answer($request, $this->carts->find($cart));
    }

    public function add(Request $request, string $cart): JsonResponse
    {
        $data = $request->validate(CartService::itemRules());
        $found = $this->carts->find($cart);
        $this->carts->add($found, $data['id'], (int) $data['qty']);

        return $this->answer($request, $found, 'Added to the cart.');
    }

    public function update(Request $request, string $cart, string $product): JsonResponse
    {
        $data = $request->validate(['qty' => CartService::itemRules()['qty']]);
        $found = $this->carts->find($cart);
        $this->carts->change($found, $product, (int) $data['qty']);

        return $this->answer($request, $found, 'Cart updated.');
    }

    public function remove(Request $request, string $cart, string $product): JsonResponse
    {
        $found = $this->carts->find($cart);
        $this->carts->remove($found, $product);

        return $this->answer($request, $found, 'Removed from the cart.');
    }

    public function clear(Request $request, string $cart): JsonResponse
    {
        $found = $this->carts->find($cart);
        $this->carts->clear($found);

        return $this->answer($request, $found, 'Cart emptied.');
    }

    private function answer(Request $request, Cart $cart, string $message = 'OK', int $status = 200): JsonResponse
    {
        return ApiResponse::success(ContentResource::value($this->carts->present($cart->refresh()), $request->getSchemeAndHttpHost()), $message, $status);
    }
}
