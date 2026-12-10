<?php

namespace App\Http\Controllers\Api\V1\Admin\Inventory;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\Admin\Inventory\ProductRecordService;
use App\Services\Api\ApiResponse;
use App\Services\Products\ProductCsvImportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Products CSV, as on the Products screen (needs product-create):
 *   GET  /api/v1/admin/products/export   every product as CSV (the import template)
 *   POST /api/v1/admin/products/import   csv_file: creates or updates products and variants
 */
class ProductCsvController extends Controller
{
    public function __construct(private ProductRecordService $products, private ProductCsvImportService $csv) {}

    public function export(Request $request): StreamedResponse|JsonResponse
    {
        $this->products->authorize($request->user(), 'create');
        abort_if(Product::count() === 0, 404, 'No products to export yet.');

        return response()->streamDownload(function () {
            $this->csv->exportCsvContents(fopen('php://output', 'w'));
        }, 'products_export_'.now()->format('Y-m-d_His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request): JsonResponse
    {
        $this->products->authorize($request->user(), 'create');
        $request->validate(['csv_file' => ['required', 'file', 'max:10240']]);

        if (! in_array(strtolower($request->file('csv_file')->getClientOriginalExtension()), ['csv', 'txt'], true)) {
            throw ValidationException::withMessages(['csv_file' => 'Please upload a .csv file.']);
        }

        try {
            $result = $this->csv->import($request->file('csv_file'));
        } catch (\Throwable $e) {
            Log::error('Product CSV import error: '.$e->getMessage());
            abort(422, 'The import failed: '.$e->getMessage());
        }

        return ApiResponse::success([
            'created' => $result['created'],
            'updated' => $result['updated'] ?? 0,
            'variants_created' => $result['variants'],
            'variants_updated' => $result['variants_updated'] ?? 0,
            'notes' => array_values($result['errors'] ?? []),
        ], 'Import finished.');
    }
}
