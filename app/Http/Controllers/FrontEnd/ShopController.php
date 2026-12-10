<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\PlaceOrderRequest;
use App\Http\Requests\Website\QuotationRequest;
use App\Services\Website\Shop\OrderService;
use App\Services\Website\Shop\QuotationService;
use Illuminate\Http\JsonResponse;

/**
 * Website checkout and quote form, both sent by the template's app.js as JSON.
 * The work is done by App\Services\Website\Shop (shared with the API).
 */
class ShopController extends Controller
{
    public function placeOrder(PlaceOrderRequest $request, OrderService $orders): JsonResponse
    {
        return response()->json($orders->place($request->validated(), $request->ip()), 201);
    }

    public function requestQuote(QuotationRequest $request, QuotationService $quotations): JsonResponse
    {
        return response()->json(['quote' => $quotations->request($request->validated(), $request->ip())], 201);
    }
}
