<?php

namespace App\Services\Website\Content;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Models\User;
use App\Services\Modules\WebsiteModules;
use App\Services\Platform\PlanLimits;
use App\Services\Uploads\UploadService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/**
 * Shared logic for a website content module: what visitors may see, listing
 * (filter, search, sort, paginate), finding one record, and creating, updating
 * and trashing records with the same validation as the admin.
 *
 * A module service extends this class and sets the properties below. The API
 * controllers (App\Http\Controllers\Api\V1\<Section>) only call these methods
 * and return the result, so another front-end can use the same services.
 */
abstract class ContentService
{
    /**
     * Which records a list or show returns (?status=):
     *   public    what visitors see (default, no token needed)
     *   all       every record that is not in the trash, drafts included
     *   inactive  switched-off records only
     *   trashed   records in the trash
     * Anything but "public" needs a token (see authorizeManage()).
     */
    public const STATUSES = ['public', 'all', 'inactive', 'trashed'];

    /** URL name, e.g. "blogs" for /api/v1/blogs. Also the token ability "{key}:write". */
    protected string $key;

    /** @var class-string<Model> */
    protected string $model;

    /** Key in config/website_modules.php; a switched-off module is a 404. */
    protected string $module;

    /** Column that identifies a record in URLs besides the id (null: id only). */
    protected ?string $slug = null;

    /** Relations included in every response (keep the column lists tight). */
    protected array $with = [];

    /** Extra relations for the single-record response. */
    protected array $detail = [];

    /** ?filter[name]=value => a column, or "relation.column". Override filter() for anything else. */
    protected array $filters = [];

    /** Columns ?search= looks in. */
    protected array $search = [];

    /** Default order [column => direction]. */
    protected array $sort = ['sort_order' => 'asc', 'id' => 'asc'];

    /** Columns ?sort=column or ?sort=-column may use. */
    protected array $sortable = ['sort_order', 'id'];

    /** Attributes never sent to visitors. */
    protected array $hidden = [];

    /** Form Request (App\Http\Requests\Cms) shared with the admin. Null: read-only in the API. */
    protected ?string $request = null;

    /** File fields, saved under uploads/.../website/<folder>. */
    protected array $uploads = [];

    protected string $folder = '';

    /** Checkbox fields stored as true/false. */
    protected array $booleans = ['is_active'];

    /** Validated fields the API does not save (managed in the admin only). */
    protected array $ignore = [];

    public function __construct(
        protected WebsiteModules $modules,
        protected UploadService $uploader,
    ) {}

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

    public function module(): string
    {
        return $this->module;
    }

    public function label(): string
    {
        return (string) config('website_modules.modules.'.$this->module.'.label', $this->key);
    }

    /** Whether the module is switched on for this site (and included in its plan). */
    public function enabled(): bool
    {
        $id = config('website_modules.modules.'.$this->module.'.id');

        return $id !== null && $this->modules->isActive((int) $id);
    }

    public function writable(): bool
    {
        return $this->request !== null;
    }

    public function formRequest(): ?string
    {
        return $this->request;
    }

    public function filterNames(): array
    {
        return array_keys($this->filters);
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

    /** The permission prefix from config/website_modules.php, e.g. "blog" for blog-create. */
    public function permission(): ?string
    {
        return config('website_modules.modules.'.$this->module.'.permission');
    }

    /** What the module offers, for /api/v1/modules. */
    public function describe(): array
    {
        return [
            'key' => $this->key,
            'label' => $this->label(),
            'filters' => $this->filterNames(),
            'search' => $this->search !== [],
            'sortable' => $this->sortable,
            'writable' => $this->writable(),
            'duplicable' => $this->writable() && $this->duplicateRoute() !== null,
        ];
    }

    /** The admin screen's copy route for this content type, if it has one. */
    public function duplicateRoute(): ?string
    {
        $route = str_replace('.index', '.duplicate', (string) config('website_modules.modules.'.$this->module.'.route'));

        return $route !== '' && Route::has($route) ? $route : null;
    }

    /* ----------------------------------------------------------------------
     | Reading (visitors)
     * --------------------------------------------------------------------*/

    /** Active records visitors may see. */
    public function query(): Builder
    {
        $query = ($this->model)::query()->where('is_active', true);
        $this->publicScope($query);

        return $query;
    }

    /**
     * One page of public records.
     *
     * @param  array  $options  page, per_page (max 100), search, filter[name], sort, status (STATUSES)
     */
    public function paginate(array $options = []): LengthAwarePaginator
    {
        $this->ensureEnabled();
        $query = $this->scoped((string) ($options['status'] ?? 'public'))->with($this->with);

        foreach ((array) ($options['filter'] ?? []) as $name => $value) {
            if (array_key_exists($name, $this->filters) && $value !== null && $value !== '' && ! is_array($value)) {
                $this->filter($query, $name, (string) $value);
            }
        }

        $this->applySearch($query, trim((string) ($options['search'] ?? '')));
        $this->applySort($query, (string) ($options['sort'] ?? ''));

        $perPage = max(1, min(100, (int) ($options['per_page'] ?? 20)));

        return $query->paginate($perPage, ['*'], 'page', max(1, (int) ($options['page'] ?? 1)));
    }

    /** One record by slug or id, with its detail relations ($status: see STATUSES). */
    public function find(string $key, string $status = 'public'): ?Model
    {
        $this->ensureEnabled();
        $query = $this->scoped($status)->with(array_merge($this->with, $this->detail));

        if ($this->slug) {
            $record = (clone $query)->where($this->slug, $key)->first();
            if ($record) {
                return $record;
            }
        }

        return ctype_digit($key) ? $query->find($key) : null;
    }

    /* ----------------------------------------------------------------------
     | Writing (signed-in users with a token)
     * --------------------------------------------------------------------*/

    /**
     * Checks that $user may $action (create, edit, delete) records of this module
     * through the API: module on, plan allows writes, token ability, permission.
     */
    public function authorizeWrite(User $user, string $action): void
    {
        $this->authorizeManage($user, $action);
    }

    /**
     * Checks that $user may $action records of this module through the API.
     *   list, trash             drafts and inactive (list) or trashed records:
     *                           ability "{key}:read" or "content:read" (or a write
     *                           ability), permission "{perm}-list", or for the trash
     *                           "{perm}-restore" or "{perm}-force-delete"
     *   create, edit, delete,   ability "{key}:write" or "content:write", permission
     *   restore, force-delete   "{perm}-{action}" (duplicate: "{perm}-create"), the module
     *   duplicate               must be writable and the plan must allow API writes
     */
    public function authorizeManage(User $user, string $action): void
    {
        $this->ensureEnabled();

        $write = ! in_array($action, ['list', 'trash'], true);
        if ($write) {
            abort_unless($this->writable(), 405, 'This content type is read-only in the API.');
            abort_unless(app(PlanLimits::class)->allowsApiWrites(), 403, 'Changing content through the API is not included in this plan.');
        }

        $abilities = [$this->key.':write', 'content:write'];
        if (! $write) {
            $abilities = array_merge($abilities, [$this->key.':read', 'content:read']);
        }
        $token = $user->currentAccessToken();
        $abilityOk = ! $token || ! method_exists($token, 'can')
            || collect($abilities)->contains(fn ($ability) => $token->can($ability));
        abort_unless($abilityOk, 403, 'This token may not '.($write ? 'change' : 'read unpublished').' '.$this->key.'.');

        $permission = $this->permission();
        $action = $action === 'duplicate' ? 'create' : $action;
        // The trash is open to whoever may restore or permanently delete (as in the admin).
        $needed = $action === 'trash' ? [$permission.'-restore', $permission.'-force-delete'] : [$permission.'-'.$action];
        abort_unless($permission && Gate::forUser($user)->any($needed), 403, 'You do not have permission to '.str_replace('-', ' ', $action).' '.$this->key.'.');
    }

    /** Any record (active or not) by id, for changes. */
    public function findForWrite(string|int $id): Model
    {
        return ($this->model)::findOrFail($id);
    }

    /**
     * For partial updates: copies the record's current values into the request
     * for every field the client left out, so validation sees a complete record.
     */
    public function fillMissing(Model $record, Request $request): void
    {
        $current = collect($record->only($record->getFillable()))
            ->except($this->uploads)
            ->map(fn ($value) => $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value)
            ->all();

        $request->merge(array_diff_key($current, $request->all()));
    }

    /** Creates a record from a validated Form Request. */
    public function create(Request $form, User $user): Model
    {
        $record = new ($this->model)();
        $this->save($record, $form, $user);

        return $this->fresh($record);
    }

    /** Updates a record from a validated Form Request. */
    public function update(Model $record, Request $form, User $user): Model
    {
        $this->save($record, $form, $user);

        return $this->fresh($record);
    }

    /** Moves a record to the trash. */
    public function delete(Model $record, User $user): void
    {
        $record->updated_by = $user->id;
        $record->save();
        $record->delete();
    }

    /** Takes a record out of the trash. */
    public function restore(string|int $id, User $user): Model
    {
        abort_unless($this->softDeletes(), 404);
        $record = ($this->model)::onlyTrashed()->findOrFail($id);
        $record->restore();
        $record->updated_by = $user->id;
        $record->save();

        return $this->fresh($record);
    }

    /**
     * Deletes a trashed record for good, with its uploaded files. Refused (409)
     * while other records still point to it.
     */
    public function forceDelete(string|int $id): void
    {
        abort_unless($this->softDeletes(), 404);
        $record = ($this->model)::onlyTrashed()->findOrFail($id);
        $files = array_map(fn ($field) => $record->{$field}, $this->uploads);

        try {
            $record->forceDelete();
        } catch (QueryException $e) {
            abort(409, 'This record is still linked to other records and cannot be permanently deleted.');
        }

        array_map(fn ($file) => $this->uploader->delete(is_string($file) ? $file : null), $files);
    }

    /**
     * Copies a record exactly as the admin's "duplicate" button does (the copy gets
     * its own slug and files, and is usually inactive or a draft): the admin
     * controller's own duplicate action is run and the copy is returned.
     */
    public function duplicate(string|int $id): Model
    {
        $route = $this->duplicateRoute();
        abort_unless($route !== null, 405, 'This content type cannot be duplicated.');

        [$controller, $method] = explode('@', Route::getRoutes()->getByName($route)->getActionName());
        $capture = ManagesCmsRecords::class.'::capture';

        app()->instance($capture, true);
        try {
            $copy = app($controller)->{$method}($id);
        } finally {
            app()->forgetInstance($capture);
        }
        abort_unless($copy instanceof Model, 500, 'The record could not be duplicated.');

        return $this->fresh($copy);
    }

    /** Switches a record on or off (is_active). */
    public function toggle(Model $record, User $user): Model
    {
        $record->is_active = ! $record->is_active;
        $record->updated_by = $user->id;
        $record->save();

        return $this->fresh($record);
    }

    /* ----------------------------------------------------------------------
     | Hooks for module services
     * --------------------------------------------------------------------*/

    /** Extra conditions for what visitors may see (is_active is always applied). */
    protected function publicScope(Builder $query): void {}

    /** Applies ?filter[$name]=$value. Override for filters that are not a column. */
    protected function filter(Builder $query, string $name, string $value): void
    {
        $target = $this->filters[$name];
        $value = in_array(strtolower($value), ['true', 'false'], true) ? (int) (strtolower($value) === 'true') : $value;

        if (str_contains($target, '.')) {
            [$relation, $column] = explode('.', $target, 2);
            $query->whereHas($relation, fn (Builder $q) => $q->where($column, $value));
        } else {
            $query->where($target, $value);
        }
    }

    /** Turns validated input into the attributes to save. */
    protected function attributes(Request $form, Model $record): array
    {
        $data = $form->validated();

        foreach ($this->booleans as $field) {
            if ($form->exists($field)) {
                $data[$field] = $form->boolean($field);
            }
        }
        if (array_key_exists('sort_order', $data)) {
            $data['sort_order'] = $data['sort_order'] ?? 0;
        }
        foreach ($this->ignore as $field) {
            unset($data[$field]);
        }

        return $this->uploader->apply($form, $data, $this->uploads, 'website/'.$this->folder, $record->getAttributes());
    }

    /* ----------------------------------------------------------------------
     | Internals
     * --------------------------------------------------------------------*/

    protected function ensureEnabled(): void
    {
        abort_unless($this->enabled(), 404);
    }

    /** The base query for a ?status= value (STATUSES). */
    protected function scoped(string $status): Builder
    {
        abort_unless(in_array($status, self::STATUSES, true), 422, 'Unknown status. Use one of: '.implode(', ', self::STATUSES).'.');

        return match ($status) {
            'public' => $this->query(),
            'all' => ($this->model)::query(),
            'inactive' => ($this->model)::query()->where('is_active', false),
            'trashed' => $this->softDeletes() ? ($this->model)::onlyTrashed() : ($this->model)::query()->whereRaw('1 = 0'),
        };
    }

    protected function softDeletes(): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive($this->model), true);
    }

    protected function save(Model $record, Request $form, User $user): void
    {
        $data = $this->attributes($form, $record);

        if (! $record->exists) {
            $record->created_by = $user->id;
        }
        $record->fill($data);
        $record->updated_by = $user->id;
        $record->save();
    }

    protected function fresh(Model $record): Model
    {
        return $record->fresh($this->with);
    }

    protected function applySearch(Builder $query, string $term): void
    {
        if ($term === '' || $this->search === []) {
            return;
        }

        $like = '%'.addcslashes($term, '%_\\').'%';
        $query->where(function (Builder $inner) use ($like) {
            foreach ($this->search as $column) {
                $inner->orWhere($column, 'like', $like);
            }
        });
    }

    protected function applySort(Builder $query, string $sort): void
    {
        $column = ltrim($sort, '-');
        if ($column !== '' && in_array($column, $this->sortable, true)) {
            $query->orderBy($column, str_starts_with($sort, '-') ? 'desc' : 'asc')->orderBy('id');

            return;
        }

        foreach ($this->sort as $column => $direction) {
            $query->orderBy($column, $direction);
        }
    }

    /** Within the record's start and end dates (sliders, banners). */
    protected function scopeRunning(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }
}
