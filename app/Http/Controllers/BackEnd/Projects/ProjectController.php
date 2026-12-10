<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Services\Projects\ProjectService;
use App\Services\Projects\ProjectTaskCategoryService;
use App\Services\Projects\ProjectTaskService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectService $projectService,
        protected ProjectTaskService $projectTaskService,
        protected ProjectTaskCategoryService $projectTaskCategoryService)
    {
        $this->requirePermissions([
            'project-list' => ['index'],
            'project-create' => ['create', 'store'],
            'project-show' => ['show'],
            'project-edit' => ['edit', 'update'],
            'project-delete' => ['destroy'],
        ]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $projects = $this->projectService->get_all_projects();
        $data = [
            'projects' => $projects,
        ];

        return view('backend.pages_backend.projects.index', $data);
    }

    /**
     * Projects where the current user is the manager or a team member.
     */
    public function my_projects()
    {
        $projects = Project::mine(auth()->id())
            ->with('project_category', 'client', 'branch', 'project_manager', 'status')
            ->withSum('paymentDeposits as amount_paid_sum', 'deposit_amount')
            ->get();

        $data = [
            'projects' => $projects,
        ];

        return view('backend.pages_backend.projects.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $project_data = $this->projectService->create_project();

        $data = [
            'project_categories' => $project_data['project_categories'],
            'clients' => $project_data['clients'],
            'users' => $project_data['users'],
            'project_staff_members' => $project_data['project_staff_members'],
            'branches' => $project_data['branches'],
            'company_info' => $project_data['company_info'],
            'statuses' => $project_data['statuses'],
            'now' => $project_data['now'],
        ];

        return view('backend.pages_backend.projects.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $project = $this->projectService->store_project($request);

        return redirect()->route('projects.index')->with('messagesave', 'Project created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $project_data = $this->projectService->get_project_details_by_id($id);

        $data = [
            'project' => $project_data['project'],
            'project_staff_members' => $project_data['project_staff_members'],
            'total_project_expenses_amount' => $project_data['total_project_expenses_amount'],
        ];

        return view('backend.pages_backend.projects.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $data = $this->projectService->get_project_by_id($id);

        return view('backend.pages_backend.projects.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $project = $this->projectService->update_project($request, $id);

        return redirect()->route('projects.index')->with('messageupdate', 'Project updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project = $this->projectService->delete_project($id);

        return redirect()->route('projects.index')->with('messagedelete', 'Project deleted successfully');
    }
}
