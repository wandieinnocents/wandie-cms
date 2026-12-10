<?php

namespace App\Http\Controllers\Api\V1\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Admin\Reports\StockReportService;
use App\Services\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 *   GET /api/v1/admin/reports/stock            the stock reports this user may see
 *   GET /api/v1/admin/reports/stock/{report}   one report (filters as query fields)
 */
class StockReportController extends Controller
{
    public function __construct(private StockReportService $reports) {}

    public function index(Request $request): JsonResponse
    {
        return ApiResponse::success($this->reports->available($request->user()));
    }

    public function show(Request $request, string $report): JsonResponse
    {
        $this->reports->authorize($request->user(), $report);
        $data = json_decode(json_encode($this->reports->run($report, $request)), true);

        return ApiResponse::success(ContentResource::value($data, $request->getSchemeAndHttpHost()));
    }
}
