<?php

namespace App\Services\Admin\Purchasing;

use App\Models\Purchase;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Purchases\PurchaseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Purchases from suppliers, with payments. */
class PurchaseRecordService extends AdminRecordService
{
    protected string $key = 'purchases';

    protected string $model = Purchase::class;

    protected string $permission = 'purchase';

    protected ?int $moduleId = 10;

    protected array $with = ['supplier:id,supplier_name', 'branch:id,branch_name'];

    protected array $detail = ['purchase_installments'];

    protected array $filters = ['supplier' => 'supplier_id', 'branch' => 'branch_id', 'payment_status' => 'payment_status', 'status' => 'purchase_status'];

    protected array $search = ['purchase_reference', 'notes'];

    protected array $sortable = ['id', 'purchase_date', 'purchase_final_total', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(PurchaseService::class)->create_purchase($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(PurchaseService::class)->update_purchase($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(PurchaseService::class)->delete_purchase($record->getKey());
    }
}
