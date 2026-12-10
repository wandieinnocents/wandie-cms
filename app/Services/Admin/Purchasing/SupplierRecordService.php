<?php

namespace App\Services\Admin\Purchasing;

use App\Models\Supplier;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Suppliers\SupplierService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Suppliers. */
class SupplierRecordService extends AdminRecordService
{
    protected string $key = 'suppliers';

    protected string $model = Supplier::class;

    protected string $permission = 'supplier';

    protected ?int $moduleId = 10;

    protected array $filters = ['status' => 'supplier_status'];

    protected array $search = ['supplier_name', 'supplier_code', 'supplier_email', 'supplier_phone', 'supplier_organization'];

    protected array $sortable = ['id', 'supplier_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(SupplierService::class)->create($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(SupplierService::class)->update($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(SupplierService::class)->delete($record->getKey());
    }
}
