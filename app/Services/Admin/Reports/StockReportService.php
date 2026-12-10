<?php

namespace App\Services\Admin\Reports;

use App\Models\User;
use App\Services\Products\ProductService;
use App\Services\Stock\ProductExpiryService;
use App\Services\Stock\StockByBranchService;
use App\Services\Stock\StockMovementService;
use App\Services\Stock\StockSheetService;
use App\Services\Stock\StockValuationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Stock reports for the API (/api/v1/admin/reports/stock/{report}), built by the
 * same services as the Stores screens. Filters are the screens' query fields:
 * parent_category_id, category_id, brand_id, branch_id, product_id, date_from,
 * date_to, movement_type.
 */
class StockReportService
{
    /** Stores module: the reports are part of it. */
    public const MODULE = 19;

    /** report => [permission(s), label] */
    public const REPORTS = [
        'sheet' => ['view-stock-sheets', 'Stock sheet'],
        'movements' => ['view-stock-movements', 'Stock movements'],
        'valuation' => ['view-stock-valuation', 'Stock valuation'],
        'by-branch' => ['view-stock-by-branch', 'Stock by branch'],
        'expiry' => ['view-stock-sheets|view-out-of-stock-products', 'Product expiry'],
        'running-low' => ['view-running-out-of-stock-products', 'Running out of stock'],
        'out-of-stock' => ['view-out-of-stock-products', 'Out of stock'],
    ];

    public function available(User $user): array
    {
        if (! is_module_active(self::MODULE)) {
            return [];
        }

        return collect(self::REPORTS)
            ->filter(fn ($report) => $this->allowed($user, $report[0]))
            ->map(fn ($report, $key) => ['key' => $key, 'label' => $report[1]])
            ->values()
            ->all();
    }

    public function authorize(User $user, string $report): void
    {
        abort_unless(isset(self::REPORTS[$report]) && is_module_active(self::MODULE), 404);

        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can('reports:read') || $token->can('admin:read');
        abort_unless($abilityOk, 403, 'This token may not read reports.');
        abort_unless($this->allowed($user, self::REPORTS[$report][0]), 403, 'You do not have permission to view this report.');
    }

    public function run(string $report, Request $request): mixed
    {
        return match ($report) {
            'sheet' => app(StockSheetService::class)->getStockSheetData($request),
            'movements' => app(StockMovementService::class)->getStockMovements($request),
            'valuation' => app(StockValuationService::class)->calculateValuation($request),
            'by-branch' => $this->byBranch($request),
            'expiry' => app(ProductExpiryService::class)->getExpiringProducts($request),
            'running-low' => app(ProductService::class)->running_out_of_stock(),
            'out-of-stock' => app(ProductService::class)->out_of_stock(),
        };
    }

    private function byBranch(Request $request): array
    {
        $service = app(StockByBranchService::class);
        $rows = $service->getStockByBranch($request);

        return ['rows' => $rows, 'totals' => $service->getBranchTotals($rows)];
    }

    /** "a|b" means either permission. */
    private function allowed(User $user, string $permissions): bool
    {
        return Gate::forUser($user)->any(explode('|', $permissions));
    }
}
