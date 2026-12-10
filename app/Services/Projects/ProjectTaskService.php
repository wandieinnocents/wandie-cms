<?php

namespace App\Services\Projects;

use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectTaskCategory;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProjectTaskService
{
    public function get_all_project_tasks()
    {
        $project_tasks = ProjectTask::all();
        return $project_tasks;
    }

    public function create_project_task()
    {
        $project_task_categories = ProjectTaskCategory::all();

        $data = [
            'project_task_categories' => $project_task_categories,
        ];

        return $data;
    }

    public function get_project_by_id($id)
    {
        $project = Project::findOrFail($id);
        return $project;
    }

    private function validated_task_fields(Request $request, $taskId = null)
    {
        $allowedUserIds = User::excludingSuperAdmin()->pluck('id')->toArray();

        return $request->validate([
            'project_id' => 'required|exists:projects,id',
            'project_task_category_id' => 'required|exists:project_task_categories,id',
            'project_task_name' => 'required|string',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|array',
            'assigned_to.*' => [Rule::in($allowedUserIds)],
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'status_id' => 'nullable|exists:statuses,id',
            'priority' => 'required|integer|min:1|max:4',
        ]);
    }

    private function fill_task_fields(ProjectTask $project_task, Request $request)
    {
        $project_task->project_id = $request->project_id;
        $project_task->project_task_name = $request->project_task_name;
        $project_task->project_task_category_id = $request->project_task_category_id;
        $project_task->description = $request->description;
        $project_task->start_date = $request->start_date;
        $project_task->due_date = $request->due_date;
        $project_task->status_id = $request->status_id ?: Status::task()->where('is_default', true)->value('id');
        $project_task->priority = $request->priority;
    }

    public function store_project_task(Request $request)
    {
        $this->validated_task_fields($request);

        $project_task = new ProjectTask();
        $this->fill_task_fields($project_task, $request);
        $project_task->created_by = Auth::user()->id;
        $project_task->save();

        $project_task->assignees()->sync($request->input('assigned_to', []));

        return $project_task;
    }

    public function show_project_task($id)
    {
        $project_tasks = ProjectTask::all();
        return $project_tasks;
    }

    public function edit_project_task($id)
    {
        $project_tasks = ProjectTask::all();
        return $project_tasks;
    }

    public function update_project_task(Request $request, $id)
    {
        $this->validated_task_fields($request, $id);

        $project_task = ProjectTask::findOrFail($id);
        $this->fill_task_fields($project_task, $request);
        $project_task->updated_by = Auth::user()->id;

        if ($project_task->taskStatus && $project_task->taskStatus->is_terminal && empty($project_task->completed_at)) {
            $project_task->completed_at = now();
        }

        $project_task->save();

        $project_task->assignees()->sync($request->input('assigned_to', []));

        return $project_task;
    }

    public function destroy_project_task($id)
    {
        $project_task = ProjectTask::findOrFail($id);
        $project_task->delete();
        return $project_task;
    }
}
