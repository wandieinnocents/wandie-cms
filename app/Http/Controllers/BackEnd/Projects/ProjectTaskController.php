<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectTaskCategory;
use App\Models\Status;
use App\Models\User;
use App\Services\Admin\Projects\ProjectTaskRecordService;
use App\Services\Projects\ProjectTaskService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectTaskController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectTaskService $projectTaskService)
    {
        $this->requirePermissions([
            'project-task-list' => ['index'],
            'project-task-create' => ['create', 'store'],
            'project-task-show' => ['show'],
            'project-task-edit' => ['edit', 'update', 'update_status'],
            'project-task-delete' => ['destroy'],
        ]);

    }

    /**
     * Project Tasks board - all tasks across all projects by default, grouped into
     * columns by status (like a Kanban board). Filterable by project, assignee, status
     * and due date (today/yesterday/custom date/date range).
     */
    public function index(Request $request)
    {
        $task_statuses = Status::task()->orderBy('sort_order')->get();

        $tasksQuery = ProjectTask::with('project', 'project_task_category', 'taskStatus', 'assignees');

        if ($request->filled('project_id')) {
            $tasksQuery->where('project_id', $request->project_id);
        }

        if ($request->filled('assigned_to')) {
            $assignedTo = $request->assigned_to;
            $tasksQuery->whereHas('assignees', function ($q) use ($assignedTo) {
                $q->where('users.id', $assignedTo);
            });
        }

        if ($request->filled('status_id')) {
            $tasksQuery->where('status_id', $request->status_id);
        }

        $this->applyDateFilter($tasksQuery, $request);

        $tasks = $tasksQuery->orderBy('due_date')->get();

        $tasks_by_status = $tasks->groupBy('status_id');

        $all_projects = Project::orderBy('project_name')->get();
        $project_task_categories = ProjectTaskCategory::all();
        $users = User::excludingSuperAdmin()->get();
        $selected_project_id = $request->integer('project_id') ?: null;
        $now = now()->toDateString();

        // Preserve the current filter set across add/edit/move/delete redirects.
        $current_query = $request->only(['project_id', 'assigned_to', 'status_id', 'dates', 'custom_date', 'start_date', 'end_date']);
        $current_query = array_filter($current_query, fn ($v) => $v !== null && $v !== '');
        $redirect_query = http_build_query($current_query);

        return view('backend.pages_backend.project_tasks.index', compact(
            'task_statuses', 'tasks_by_status', 'all_projects', 'project_task_categories',
            'users', 'selected_project_id', 'now', 'redirect_query'
        ) + ['filters' => $request->only(['project_id', 'assigned_to', 'status_id', 'dates', 'custom_date', 'start_date', 'end_date'])]);
    }

    private function applyDateFilter($query, Request $request)
    {
        switch ($request->input('dates')) {
            case 'today':
                $query->whereDate('due_date', Carbon::today());
                break;
            case 'yesterday':
                $query->whereDate('due_date', Carbon::yesterday());
                break;
            case 'custom_date':
                if ($request->filled('custom_date')) {
                    $query->whereDate('due_date', $request->custom_date);
                }
                break;
            case 'custom_date_range':
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $query->whereBetween('due_date', [$request->start_date, $request->end_date]);
                }
                break;
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $project_task = $this->projectTaskService->store_project_task($request);

        return $this->redirectToBoard($request)->with('messagesave', 'Project task created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $project_task = $this->projectTaskService->update_project_task($request, $id);

        return $this->redirectToBoard($request)->with('messageupdate', 'Project task updated successfully.');
    }

    /**
     * Quick status change (the board's "Move to" dropdown) - status only, no other fields required.
     */
    public function update_status(Request $request, $id, ProjectTaskRecordService $tasks)
    {
        $tasks->moveTo(ProjectTask::findOrFail($id), $request->all(), $request->user());

        return $this->redirectToBoard($request)->with('messageupdate', 'Task moved successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id)
    {
        $project_task = $this->projectTaskService->destroy_project_task($id);

        return $this->redirectToBoard($request)->with('messagedelete', 'Project task deleted successfully.');
    }

    private function redirectToBoard(Request $request)
    {
        $query = $request->input('redirect_query', '');

        return redirect(route('project_tasks.index').($query ? '?'.$query : ''));
    }
}
