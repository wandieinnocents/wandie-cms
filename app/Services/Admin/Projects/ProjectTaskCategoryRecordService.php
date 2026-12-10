<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectTaskCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectTaskCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Project task categories. */
class ProjectTaskCategoryRecordService extends AdminRecordService
{
    protected string $key = 'project-task-categories';

    protected string $model = ProjectTaskCategory::class;

    protected string $permission = 'project-task-category';

    protected ?int $moduleId = 17;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['project_task_category_name'];

    protected array $sortable = ['id', 'project_task_category_name'];

    public function store(Request $request, User $user): Model
    {
        return app(ProjectTaskCategoryService::class)->store_project_task_category($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProjectTaskCategoryService::class)->update_project_task_category($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectTaskCategoryService::class)->delete_project_task_category($record->getKey());
    }
}
