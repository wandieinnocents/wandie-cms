<?php

namespace App\Http\Controllers\Api\V1\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\Website\QuotationRequest;
use App\Services\Api\ApiResponse;
use App\Services\Website\Shop\QuotationService;
use Illuminate\Http\JsonResponse;

/** POST /api/v1/shop/quotations: request a quotation. */
class QuotationController extends Controller
{
    public function store(QuotationRequest $request, QuotationService $quotations): JsonResponse
    {
        return ApiResponse::success(['quote' => $quotations->request($request->validated(), $request->ip())], 'Quotation request received.', 201);
    }
}
