<?php

namespace App\Services\Admin\Inventory;

use App\Models\ProductStockReconciliation;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Stock\ProductStockReconciliationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Stock counts and adjustments. */
class StockReconciliationRecordService extends AdminRecordService
{
    protected string $key = 'stock-reconciliations';

    protected string $model = ProductStockReconciliation::class;

    protected string $permission = 'stock-reconciliation';

    protected ?int $moduleId = 19;

    protected array $permissions = ['list' => 'view-product-stock-reconciliations', 'show' => 'view-product-stock-reconciliation-details', 'create' => 'stock-reconciliation-create', 'delete' => 'delete-product-stock-reconciliation'];

    protected array $with = ['product:id,product_name,product_code', 'branch:id,branch_name'];

    protected array $filters = ['product' => 'product_id', 'branch' => 'branch_id', 'type' => 'adjustment_type'];

    protected array $sortable = ['id', 'reconciliation_date', 'created_at'];

    protected array $actions = ['create', 'delete'];

    public function store(Request $request, User $user): Model
    {
        return app(ProductStockReconciliationService::class)->create_reconciliation($request);
    }

    public function remove(Model $record, User $user): void
    {
        app(ProductStockReconciliationService::class)->delete_product_reconciliation($record->getKey());
    }
}
