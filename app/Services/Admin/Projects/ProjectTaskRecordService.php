<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectTask;
use App\Models\Status;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectTaskService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

/** Project tasks. */
class ProjectTaskRecordService extends AdminRecordService
{
    protected string $key = 'project-tasks';

    protected string $model = ProjectTask::class;

    protected string $permission = 'project-task';

    protected ?int $moduleId = 17;

    protected array $with = ['project:id,project_name', 'project_task_category:id,project_task_category_name'];

    protected array $detail = ['assignees'];

    protected array $filters = ['project' => 'project_id', 'category' => 'project_task_category_id', 'status' => 'status_id', 'priority' => 'priority'];

    protected array $search = ['project_task_name', 'description'];

    protected array $sortable = ['id', 'start_date', 'due_date', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ProjectTaskService::class)->store_project_task($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProjectTaskService::class)->update_project_task($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectTaskService::class)->destroy_project_task($record->getKey());
    }

    /**
     * Moves a task to another status (the task board). A terminal status marks the
     * task completed the first time.
     *
     * @throws ValidationException
     */
    public function moveTo(Model $task, array $input, User $user): Model
    {
        $data = Validator::make($input, ['status_id' => 'required|exists:statuses,id'])->validate();

        $task->status_id = $data['status_id'];
        $task->updated_by = $user->id;

        $status = Status::find($data['status_id']);
        if ($status && $status->is_terminal && empty($task->completed_at)) {
            $task->completed_at = now();
        }
        $task->save();

        return $task;
    }
}
