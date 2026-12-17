<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Services\Records\RecordDuplicator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * Shared logic for a back-office module in the API (/api/v1/admin/...):
 * signed-in users only, checked against the same permissions as the admin
 * screens ({permission}-list, -show, -create, -edit, -delete).
 *
 * A module service extends this class in app/Services/Admin/<Section>/ and sets
 * the properties below. Saving either uses $this->rules() and fills the model,
 * or (where the admin already has a service with that logic) overrides
 * store()/change()/remove() to call it, so the admin and the API never differ.
 */
abstract class AdminRecordService
{
    /** URL name, e.g. "brands" for /api/v1/admin/brands. Token abilities: "{key}:read", "{key}:write". */
    protected string $key;

    /** @var class-string<Model> */
    protected string $model;

    /** Permission prefix, e.g. "brand" for brand-list, brand-create, ... */
    protected string $permission;

    /** Permission names that differ from the "{prefix}-{action}" pattern: action => permission. */
    protected array $permissions = [];

    /** Permission category (module) that must be switched on, if any. */
    protected ?int $moduleId = null;

    /** Relations included in every response. */
    protected array $with = [];

    /** Extra relations for the single-record response. */
    protected array $detail = [];

    /** ?filter[name]=value => column or "relation.column". */
    protected array $filters = [];

    /** Columns ?search= looks in. */
    protected array $search = [];

    protected array $sort = ['id' => 'desc'];

    protected array $sortable = ['id', 'created_at'];

    /** Attributes never returned. */
    protected array $hidden = [];

    /**
     * Which writes the API offers. Add "toggle" for modules with an is_active
     * switch (PATCH {id}/toggle, checked against the edit permission).
     */
    protected array $actions = ['create', 'edit', 'delete'];

    /**
     * The trash, where the admin has one: action => permission the admin screen uses,
     * for 'trash' (list deleted records), 'restore' and 'force-delete'. Empty: no trash
     * in the API (deleted records are only visible in the database).
     */
    protected array $trash = [];

    /* ----------------------------------------------------------------------
     | Description
     * --------------------------------------------------------------------*/

    public function key(): string
    {
        return $this->key;
    }

    /** @return class-string<Model> */
    public function model(): string
    {
        return $this->model;
    }

    /** Relations in a response: the list's, plus the single-record ones when $detail. */
    public function relations(bool $detail = false): array
    {
        return $detail ? array_merge($this->with, $this->detail) : $this->with;
    }

    public function hidden(): array
    {
        return $this->hidden;
    }

    public function enabled(): bool
    {
        return $this->moduleId === null || is_module_active($this->moduleId);
    }

    public function describe(): array
    {
        return [
            'key' => $this->key,
            'filters' => array_keys($this->filters),
            'search' => $this->search !== [],
            'sortable' => $this->sortable,
            'actions' => array_merge(['list', 'show'], $this->actions, $this->trashable() ? ['restore', 'force-delete'] : [], $this->duplicable() ? ['duplicate'] : []),
            'trash' => $this->trashable(),
        ];
    }

    /** The admin list's copy button config (config/duplicable_records.php), if this module has one. */
    public function duplicable(): ?array
    {
        return app(RecordDuplicator::class)->config($this->duplicateResource());
    }

    /** This module's entry in config/duplicable_records.php. */
    protected function duplicateResource(): string
    {
        return str_replace('-', '_', $this->key);
    }

    public function trashable(): bool
    {
        return $this->trash !== [] && in_array(SoftDeletes::class, class_uses_recursive($this->model), true);
    }

    /* ----------------------------------------------------------------------
     | Access
     * --------------------------------------------------------------------*/

    /**
     * Checks that $user may do $action (list, show, create, edit, delete) here:
     * module on, token ability, and the same permission the admin screen needs.
     */
    public function authorize(User $user, string $action): void
    {
        abort_unless($this->enabled(), 404);

        abort_if($action === 'duplicate' && ! $this->duplicable(), 405, 'This module cannot be duplicated.');
        $trashAction = in_array($action, ['trash', 'restore', 'force-delete'], true);
        $write = ! in_array($action, ['list', 'show', 'trash'], true);
        abort_if($trashAction && ! $this->trashable(), 405, 'This module has no trash in the API.');
        abort_if($write && ! $trashAction && $action !== 'duplicate' && ! in_array($action, $this->actions, true), 405, 'This action is not available in the API.');

        $ability = $write ? 'write' : 'read';
        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || $token->can($this->key.':'.$ability) || $token->can('admin:'.$ability);
        abort_unless($abilityOk, 403, 'This token may not '.$ability.' '.$this->key.'.');

        $permission = match (true) {
            $trashAction => $this->trash[$action],
            $action === 'duplicate' => $this->duplicable()['permission'],
            default => $this->permissions[$action] ?? $this->permission.'-'.($action === 'toggle' ? 'edit' : $action),
        };
        abort_unless(Gate::forUser($user)->allows($permission), 403, 'You do not have permission to '.$action.' '.$this->key.'.');
    }

    /* ----------------------------------------------------------------------
     | Reading
     * --------------------------------------------------------------------*/

    public function query(): Builder
    {
        return ($this->model)::query();
    }

    /** @param  array  $options  page, per_page (max 100), search, filter[name], sort, status=trashed */
    public function paginate(array $options = []): LengthAwarePaginator
    {
        $query = $this->query()->with($this->with);
        if (($options['status'] ?? null) === 'trashed') {
            abort_unless($this->trashable(), 405, 'This module has no trash in the API.');
            $query->onlyTrashed();
        }

        foreach ((array) ($options['filter'] ?? []) as $name => $value) {
            if (array_key_exists($name, $this->filters) && $value !== null && $value !== '' && ! is_array($value)) {
                $this->filter($query, $name, (string) $value);
            }
        }

        $term = trim((string) ($options['search'] ?? ''));
        if ($term !== '' && $this->search) {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(function (Builder $inner) use ($like) {
                foreach ($this->search as $column) {
                    $inner->orWhere($column, 'like', $like);
                }
            });
        }

        $sort = (string) ($options['sort'] ?? '');
        $column = ltrim($sort, '-');
        if ($column !== '' && in_array($column, $this->sortable, true)) {
            $query->orderBy($column, str_starts_with($sort, '-') ? 'desc' : 'asc');
        } else {
            foreach ($this->sort as $column => $direction) {
                $query->orderBy($column, $direction);
            }
        }

        $perPage = max(1, min(100, (int) ($options['per_page'] ?? 20)));

        return $query->paginate($perPage, ['*'], 'page', max(1, (int) ($options['page'] ?? 1)));
    }

    public function find(string|int $id): Model
    {
        return $this->query()->with(array_merge($this->with, $this->detail))->findOrFail($id);
    }

    /* ----------------------------------------------------------------------
     | Writing
     * --------------------------------------------------------------------*/

    /**
     * For partial updates: fields the client leaves out keep their current value,
     * so services that save every field do not blank them.
     */
    public function fillMissing(Model $record, Request $request): void
    {
        $current = collect($record->only($record->getFillable() ?: array_keys($record->getAttributes())))
            ->except(array_merge(['id', 'created_at', 'updated_at', 'deleted_at', 'password'], $this->hidden))
            ->filter(fn ($value) => ! is_array($value) && ! is_object($value) || $value instanceof \DateTimeInterface)
            ->map(fn ($value) => $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value)
            ->all();

        $request->merge(array_diff_key($current, $request->all()));
    }

    public function store(Request $request, User $user): Model
    {
        $record = new ($this->model)();
        // Only validated fields reach the model, so fillable lists do not apply.
        $record->forceFill($this->validate($request, null));
        $record->created_by = $user->id;
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $record->forceFill($this->validate($request, $record));
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }

    public function remove(Model $record, User $user): void
    {
        $record->delete();
    }

    /** Switches is_active on or off, as the admin list's switch does. */
    public function toggle(Model $record, User $user): Model
    {
        $record->is_active = ! $record->is_active;
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }

    /** Copies a record as the admin list's copy button does (new name, code, slug and files). */
    public function duplicate(string|int $id): Model
    {
        return app(RecordDuplicator::class)->duplicate($this->duplicateResource(), (int) $id);
    }

    /** Takes a deleted record out of the trash. */
    public function restore(string|int $id, User $user): Model
    {
        $record = ($this->model)::onlyTrashed()->findOrFail($id);
        $record->restore();

        return $record;
    }

    /** Deletes a trashed record for good. Refused (409) while other records use it. */
    public function forceDelete(string|int $id, User $user): void
    {
        $record = ($this->model)::onlyTrashed()->findOrFail($id);

        try {
            $record->forceDelete();
        } catch (QueryException $e) {
            abort(409, 'This record is still linked to other records and cannot be permanently deleted.');
        }

        $this->purged($record);
    }

    /** Returns the record as it is now, with the list relations. */
    public function refresh(Model $record): Model
    {
        return $this->find($record->getKey());
    }

    /* ----------------------------------------------------------------------
     | Hooks
     * --------------------------------------------------------------------*/

    /** After a permanent delete: remove the record's files, if it has any. */
    protected function purged(Model $record): void {}

    /** Validation rules for the generic store()/change(). */
    protected function rules(?Model $record): array
    {
        return [];
    }

    protected function validate(Request $request, ?Model $record): array
    {
        return $request->validate($this->rules($record));
    }

    protected function filter(Builder $query, string $name, string $value): void
    {
        $target = $this->filters[$name];

        if (str_contains($target, '.')) {
            [$relation, $column] = explode('.', $target, 2);
            $query->whereHas($relation, fn (Builder $q) => $q->where($column, $value));
        } else {
            $query->where($target, $value);
        }
    }
}
