<?php

namespace App\Services\Admin\Inventory;

use App\Models\Unit;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Units\UnitService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Units of measure. */
class UnitRecordService extends AdminRecordService
{
    protected string $key = 'units';

    protected string $model = Unit::class;

    protected string $permission = 'unit';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'unit-inactive', 'restore' => 'unit-restore', 'force-delete' => 'unit-permanently-delete'];

    protected ?int $moduleId = 10;

    protected array $filters = ['status' => 'unit_status'];

    protected array $search = ['unit_name'];

    protected array $sortable = ['id', 'unit_name', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(UnitService::class)->create_unit($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(UnitService::class)->edit_unit($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(UnitService::class)->delete_unit($record->getKey());
    }
}
