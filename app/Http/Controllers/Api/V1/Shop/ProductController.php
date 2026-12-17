<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\ShopProducts;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * What a shop shows before the cart (no token):
 *   GET /api/v1/shop/products            list, with search, filters, sort and paging
 *   GET /api/v1/shop/products/{product}  one product with its gallery and related products
 *   GET /api/v1/shop/categories          categories that have products
 *   GET /api/v1/shop/brands              brands that have products
 */
class ProductController extends Controller
{
    public function __construct(private ShopProducts $products) {}

    public function index(Request $request): JsonResponse
    {
        $page = $this->products->paginate($request->validate(ShopProducts::rules()));

        return ApiResponse::success($this->urls($request, $this->products->presentAll($page->items())), meta: ['pagination' => [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
        ]]);
    }

    public function show(Request $request, string $product): JsonResponse
    {
        $found = $this->products->find($product);
        abort_unless($found, 404, 'Product not found.');

        return ApiResponse::success($this->urls($request, $found));
    }

    public function categories(Request $request): JsonResponse
    {
        return ApiResponse::success($this->urls($request, $this->products->categories()));
    }

    public function brands(Request $request): JsonResponse
    {
        return ApiResponse::success($this->urls($request, $this->products->brands()));
    }

    private function urls(Request $request, array $data): array
    {
        return ContentResource::value($data, $request->getSchemeAndHttpHost());
    }
}
