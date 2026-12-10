<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Services\Projects\ProjectTaskCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectTaskCategoryController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectTaskCategoryService $projectTaskCategoryService)
    {
        $this->requirePermissions([
            'project-task-category-list' => ['index'],
            'project-task-category-create' => ['create', 'store'],
            'project-task-category-show' => ['show'],
            'project-task-category-edit' => ['edit', 'update'],
            'project-task-category-delete' => ['destroy'],
        ]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $project_task_categories_data = $this->projectTaskCategoryService->get_all_project_task_categories();
        $project_task_categories = $project_task_categories_data['project_task_categories'] ?? null;
        $users_array = $project_task_categories_data['users_array'] ?? null;
        $data = [
            'project_task_categories' => $project_task_categories,
            'users_array' => $users_array,
        ];

        return view('backend.pages_backend.project_task_categories.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.project_task_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $project_task_category = $this->projectTaskCategoryService->store_project_task_category($request);

        return redirect()->route('project_task_categories.index')->with('messagesave', 'Project task category created successfully.');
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
        $project_task_category_data = $this->projectTaskCategoryService->get_project_task_category_by_id($id);
        $project_task_category = $project_task_category_data['project_task_category'] ?? null;
        $users_array = $project_task_category_data['users_array'] ?? null;
        $data = [
            'project_task_category' => $project_task_category,
            'users_array' => $users_array,
        ];

        return view('backend.pages_backend.project_task_categories.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $project_task_category = $this->projectTaskCategoryService->update_project_task_category($request, $id);

        return redirect()->route('project_task_categories.index')->with('messageupdate', 'Project task category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project_task_category = $this->projectTaskCategoryService->delete_project_task_category($id);

        return redirect()->route('project_task_categories.index')->with('messagedelete', 'Project task category deleted successfully.');
    }
}
