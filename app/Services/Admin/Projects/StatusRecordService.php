<?php

namespace App\Services\Admin\Projects;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\Status;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Project and task statuses (Projects > Statuses). Shared by the admin screen and
 * /api/v1/admin/project-statuses. One default per type; a status in use cannot be deleted.
 */
class StatusRecordService extends AdminRecordService
{
    protected string $key = 'project-statuses';

    protected string $model = Status::class;

    protected string $permission = 'project-status';

    protected array $permissions = ['list' => 'project-status-manage', 'show' => 'project-status-manage', 'create' => 'project-status-manage', 'edit' => 'project-status-manage', 'delete' => 'project-status-manage'];

    protected ?int $moduleId = 17;

    protected array $filters = ['type' => 'type'];

    protected array $search = ['name'];

    protected array $sort = ['type' => 'asc', 'sort_order' => 'asc'];

    protected array $sortable = ['id', 'name', 'type', 'sort_order'];

    public function store(Request $request, User $user): Model
    {
        $request->validate([
            'type' => 'required|in:project,task',
            'name' => 'required|string',
            'color' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_default' => 'nullable|boolean',
            'is_terminal' => 'nullable|boolean',
        ]);

        $slug = Str::slug($request->input('name'));
        if (Status::where('type', $request->input('type'))->where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['name' => 'A status with this name already exists for this type.']);
        }

        if ($request->boolean('is_default')) {
            Status::where('type', $request->input('type'))->update(['is_default' => false]);
        }

        $status = new Status;
        $status->type = $request->input('type');
        $status->slug = $slug;
        $status->created_by = $user->id;

        return $this->fill($status, $request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $request->validate([
            'name' => 'required|string',
            'color' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_default' => 'nullable|boolean',
            'is_terminal' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_default')) {
            Status::where('type', $record->type)->where('id', '!=', $record->id)->update(['is_default' => false]);
        }
        $record->updated_by = $user->id;

        return $this->fill($record, $request);
    }

    public function inUse(Model $record): bool
    {
        return $record->type === 'project'
            ? Project::where('status_id', $record->id)->exists()
            : ProjectTask::where('status_id', $record->id)->exists();
    }

    public function remove(Model $record, User $user): void
    {
        abort_if($this->inUse($record), 409, 'This status is in use and cannot be deleted.');
        $record->delete();
    }

    private function fill(Status $status, Request $request): Status
    {
        $status->name = $request->input('name');
        $status->color = $request->input('color');
        $status->sort_order = $request->input('sort_order') ?? 0;
        $status->is_default = $request->boolean('is_default');
        $status->is_terminal = $request->boolean('is_terminal');
        $status->save();

        return $status;
    }

    /** Duplicating uses the admin screen's "statuses" entry in config/duplicable_records.php. */
    protected function duplicateResource(): string
    {
        return 'statuses';
    }
}
