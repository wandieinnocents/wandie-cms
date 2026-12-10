<?php

namespace App\Services\Admin\Administration;

use App\Models\User;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Roles and their permissions. Shared by the admin Roles screen and /api/v1/admin/roles.
 * `permission` is a list of permission ids (or names). Only a Super Admin may give
 * the platform-level permissions (category 12) or change the Super Admin role; a
 * role still given to users cannot be deleted.
 */
class RoleRecordService extends AdminRecordService
{
    /** Permission category that only a Super Admin may hand out. */
    public const SUPER_ADMIN_CATEGORY = 12;

    protected string $key = 'roles';

    protected string $model = Role::class;

    protected string $permission = 'role';

    protected array $detail = ['permissions:id,name'];

    protected array $search = ['name'];

    protected array $sortable = ['id', 'name'];

    public function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($record?->getKey())],
            'permission' => ['required', 'array', 'min:1'],
            'permission.*' => ['required'],
        ];
    }

    public function store(Request $request, User $user): Model
    {
        $data = $this->validated($request, null);
        $permissions = $this->allowedPermissions($data['permission'], $user);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->forceFill(['created_by' => $user->id])->save();
        $role->syncPermissions($permissions);

        return $role;
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        abort_if($record->name === UserRecordService::SUPER_ADMIN && ! $user->isSuperAdmin(), 403, 'Only a Super Admin can change the Super Admin role.');
        $data = $this->validated($request, $record);
        $permissions = $this->allowedPermissions($data['permission'], $user);

        $record->forceFill(['name' => $data['name'], 'updated_by' => $user->id])->save();
        $record->syncPermissions($permissions);

        return $record;
    }

    public function remove(Model $record, User $user): void
    {
        abort_if($record->name === UserRecordService::SUPER_ADMIN, 409, 'The Super Admin role cannot be deleted.');
        abort_if(User::role($record->name)->exists(), 409, 'This role is still given to users. Change their roles first.');

        $record->delete();
    }

    public function fillMissing(Model $record, Request $request): void
    {
        $request->merge(array_diff_key([
            'name' => $record->name,
            'permission' => $record->permissions()->pluck('id')->all(),
        ], $request->all()));
    }

    /** Ids, or names, of existing web permissions; without the Super Admin ones unless $user is one. */
    public function allowedPermissions(array $given, User $user): array
    {
        $query = Permission::where('guard_name', 'web')
            ->where(fn ($q) => $q->whereIn('id', array_filter($given, 'is_numeric'))->orWhereIn('name', $given));
        if (! $user->isSuperAdmin()) {
            $query->where(fn ($q) => $q->whereNull('permission_category_id')->orWhere('permission_category_id', '!=', self::SUPER_ADMIN_CATEGORY));
        }
        $ids = $query->pluck('id')->all();

        if ($ids === []) {
            throw ValidationException::withMessages(['permission' => 'Choose at least one permission you are allowed to give.']);
        }

        return $ids;
    }

    private function validated(Request $request, ?Model $record): array
    {
        return Validator::make($request->all(), $this->rules($record), [
            'name.required' => 'Please enter the role name',
            'permission.required' => 'Enter the associated permissions',
        ])->validate();
    }
}
