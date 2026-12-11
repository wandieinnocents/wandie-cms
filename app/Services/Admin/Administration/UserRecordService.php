<?php

namespace App\Services\Admin\Administration;

use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Platform\PlanLimits;
use App\Services\Uploads\UploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

/**
 * Users of the back office. Shared by the admin Users screen and /api/v1/admin/users.
 * Secrets (password, pin, security answer) are never returned. Adding a user counts
 * against the plan's user limit. Only a Super Admin may give or edit the Super Admin
 * role, and the last Super Admin and your own account cannot be deleted.
 */
class UserRecordService extends AdminRecordService
{
    public const SUPER_ADMIN = 'Super Admin';

    protected string $key = 'users';

    protected string $model = User::class;

    protected string $permission = 'user';

    protected array $with = ['roles:id,name'];

    protected array $filters = ['position' => 'staff_position_id'];

    protected array $search = ['first_name', 'last_name', 'email', 'username', 'phone'];

    protected array $sortable = ['id', 'first_name', 'last_login_at', 'created_at'];

    protected array $hidden = ['password', 'pin', 'security_question_id', 'security_answer', 'remember_token'];

    public function rules(?Model $record): array
    {
        $id = $record?->getKey();

        return [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'staff_position_id' => ['nullable', 'integer', Rule::exists('staff_positions', 'id')],
            // Blank on update keeps the current pin / password.
            'pin' => [$record ? 'nullable' : 'required', 'string', 'max:15', Rule::unique('users', 'pin')->ignore($id)],
            'password' => [$record ? 'nullable' : 'required', 'string', 'min:8', 'same:confirm-password'],
            'confirm-password' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', Rule::exists('roles', 'name')],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Please enter the first name',
            'username.required' => 'Please enter the user name',
            'username.unique' => 'This username is already used by another user on this site.',
            'pin.required' => 'Please enter the user pin',
            'pin.unique' => 'This PIN is already used by another user on this site.',
            'email.required' => 'Please enter user email',
            'email.unique' => 'A user with this email already exists on this site (including removed users).',
            'roles.required' => 'You forgot to assign roles to the user',
        ];
    }

    public function store(Request $request, User $user): Model
    {
        $data = $this->validated($request, null, $user);
        app(PlanLimits::class)->assertCanAddUser();

        $record = new User;
        $record->forceFill($this->attributes($data) + ['created_by' => $user->id, 'updated_by' => $user->id])->save();
        $record->syncRoles($data['roles']);

        return $record;
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        abort_if($record->hasRole(self::SUPER_ADMIN) && ! $user->isSuperAdmin(), 403, 'Only a Super Admin can edit a Super Admin.');
        $data = $this->validated($request, $record, $user);

        $record->forceFill($this->attributes($data) + ['updated_by' => $user->id])->save();
        $record->syncRoles($data['roles']);

        return $record;
    }

    public function remove(Model $record, User $user): void
    {
        abort_if($record->is($user), 409, 'You cannot delete your own account.');
        if ($record->hasRole(self::SUPER_ADMIN)) {
            abort_unless($user->isSuperAdmin(), 403, 'Only a Super Admin can delete a Super Admin.');
            abort_if(User::role(self::SUPER_ADMIN)->count() <= 1, 409, 'This is the last Super Admin; add another one first.');
        }

        // Their API tokens go too, so restoring the account never revives an old token.
        $record->tokens()->delete();
        $record->delete();
    }

    /** The API sends the stored values for fields it leaves out; secrets are never among them. */
    public function fillMissing(Model $record, Request $request): void
    {
        parent::fillMissing($record, $request);
        $request->offsetUnset('photo'); // the stored path is not an upload
        if (! $request->has('roles')) {
            $request->merge(['roles' => $record->getRoleNames()->all()]);
        }
    }

    private function validated(Request $request, ?Model $record, User $user): array
    {
        // The admin form sends one role as a string.
        if (is_string($request->input('roles'))) {
            $request->merge(['roles' => [$request->input('roles')]]);
        }
        // The admin form sends no file (it is not multipart): only an uploaded photo counts.
        $input = $request->hasFile('photo') ? $request->all() : $request->except('photo');
        $data = Validator::make($input, $this->rules($record), $this->messages())->validate();
        if ($request->hasFile('photo')) {
            $data = app(UploadService::class)->apply($request, $data, ['photo'], 'users', $record?->getAttributes() ?? []);
        }

        if (in_array(self::SUPER_ADMIN, $data['roles'], true) && ! $user->isSuperAdmin()) {
            throw ValidationException::withMessages(['roles' => 'Only a Super Admin can give the Super Admin role.']);
        }

        return $data;
    }

    private function attributes(array $data): array
    {
        $attributes = collect($data)->only(['first_name', 'last_name', 'username', 'email', 'phone', 'staff_position_id', 'pin', 'photo'])->all();
        if (empty($attributes['pin'])) {
            unset($attributes['pin']);
        }
        if (! empty($data['password'])) {
            $attributes['password'] = Hash::make($data['password']);
        }

        return $attributes;
    }
}
