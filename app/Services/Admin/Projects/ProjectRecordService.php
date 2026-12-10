<?php

namespace App\Services\Admin\Projects;

use App\Models\Project;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Client projects (Projects module). ?filter[mine]=1 lists the projects the user manages or works on. */
class ProjectRecordService extends AdminRecordService
{
    protected string $key = 'projects';

    protected string $model = Project::class;

    protected string $permission = 'project';

    protected ?int $moduleId = 17;

    protected array $with = ['project_category:id,name', 'client:id,first_name,last_name,organization', 'branch:id,branch_name', 'status'];

    protected array $detail = ['tasks', 'paymentDeposits'];

    protected array $filters = ['category' => 'project_category_id', 'client' => 'client_id', 'branch' => 'branch_id', 'status' => 'status_id', 'priority' => 'priority', 'completed' => 'completed', 'mine' => 'mine'];

    protected array $search = ['project_name', 'project_code', 'description'];

    protected array $sortable = ['id', 'project_name', 'start_date', 'end_date', 'created_at'];

    public function store(Request $request, User $user): Model
    {
        return app(ProjectService::class)->store_project($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProjectService::class)->update_project($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectService::class)->delete_project($record->getKey());
    }

    protected function filter(Builder $query, string $name, string $value): void
    {
        if ($name !== 'mine') {
            parent::filter($query, $name, $value);

            return;
        }
        if (filter_var($value, FILTER_VALIDATE_BOOLEAN)) {
            $query->mine(auth()->id());
        }
    }
}
