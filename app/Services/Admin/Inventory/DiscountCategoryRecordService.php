<?php

namespace App\Services\Admin\Inventory;

use App\Models\DiscountCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Products > Discount categories. Shared by the admin screen and /api/v1/admin/discount-categories. */
class DiscountCategoryRecordService extends AdminRecordService
{
    protected string $key = 'discount-categories';

    protected string $model = DiscountCategory::class;

    protected string $permission = 'discount-category';

    /** Trash permissions, as on the admin screen. */
    protected array $trash = ['trash' => 'discount-category-restore', 'restore' => 'discount-category-restore', 'force-delete' => 'discount-category-force-delete'];

    protected ?int $moduleId = 10;

    /** PATCH {id}/toggle: the list's on/off switch. */
    protected array $actions = ['create', 'edit', 'delete', 'toggle'];

    protected array $filters = ['active' => 'is_active'];

    protected array $search = ['name', 'slug'];

    protected array $sort = ['sort_order' => 'asc', 'name' => 'asc'];

    protected array $sortable = ['id', 'name', 'sort_order', 'created_at'];

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:discount_categories,slug'.($record ? ','.$record->getKey() : '')],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function validate(Request $request, ?Model $record): array
    {
        $request->merge(['slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name')))]);
        $data = parent::validate($request, $record);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }

    /** Still used by product discounts: cannot be deleted. */
    public function inUse(Model $record): bool
    {
        return $record->products()->exists();
    }

    public function remove(Model $record, User $user): void
    {
        abort_if($this->inUse($record), 409, 'This category is still used by product discounts.');

        $record->updated_by = $user->id;
        $record->save();
        $record->delete();
    }
}
