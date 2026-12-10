<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\CatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** GET /api/v1/shop/catalog: categories, products, the "popular" row and payment methods. */
class CatalogController extends Controller
{
    public function show(Request $request, CatalogService $catalog): JsonResponse
    {
        return ApiResponse::success(ContentResource::value($catalog->get(), $request->getSchemeAndHttpHost()));
    }
}
