<?php

namespace App\Services\Admin\Inventory;

use App\Models\Brand;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Brands\BrandService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Brands (Inventory > Brands). */
class BrandRecordService extends AdminRecordService
{
    protected string $key = 'brands';

    protected string $model = Brand::class;

    protected string $permission = 'brand';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'brands-inactive', 'restore' => 'restore-inactive-brand', 'force-delete' => 'brand-delete'];

    protected ?int $moduleId = 10;

    protected array $filters = ['status' => 'brand_status'];

    protected array $search = ['brand_name', 'brand_code'];

    protected array $sortable = ['id', 'brand_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(BrandService::class)->create_brand($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(BrandService::class)->edit_brand($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(BrandService::class)->delete_brand($record->getKey());
    }
}
