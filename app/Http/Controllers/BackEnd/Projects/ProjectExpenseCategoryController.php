<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Services\Projects\ProjectExpenseCategoryService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectExpenseCategoryController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectExpenseCategoryService $projectExpenseCategoryService)
    {
        $this->requirePermissions([
            'project-expense-category-list' => ['index'],
            'project-expense-category-create' => ['create', 'store'],
            'project-expense-category-show' => ['show'],
            'project-expense-category-edit' => ['edit', 'update'],
            'project-expense-category-delete' => ['destroy'],
        ]);

    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $project_expense_categories_data = $this->projectExpenseCategoryService->get_all_project_expense_categories();
        $project_expense_categories = $project_expense_categories_data['project_expense_categories'] ?? null;
        $users_array = $project_expense_categories_data['users_array'] ?? null;
        $data = [
            'project_expense_categories' => $project_expense_categories,
            'users_array' => $users_array,
        ];

        return view('backend.pages_backend.project_expense_categories.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.project_expense_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $project_expense_category = $this->projectExpenseCategoryService->store_project_expense_category($request);

        return redirect()->route('project_expense_categories.index')->with('messagesave', 'Project expense category created successfully.');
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
        $project_expense_category_data = $this->projectExpenseCategoryService->get_project_expense_category_by_id($id);
        $project_expense_category = $project_expense_category_data['project_expense_category'] ?? null;
        $users_array = $project_expense_category_data['users_array'] ?? null;
        $data = [
            'project_expense_category' => $project_expense_category,
            'users_array' => $users_array,
        ];

        return view('backend.pages_backend.project_expense_categories.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $project_expense_category = $this->projectExpenseCategoryService->update_project_expense_category($request, $id);

        return redirect()->route('project_expense_categories.index')->with('messageupdate', 'Project expense category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project_expense_category = $this->projectExpenseCategoryService->delete_project_expense_category($id);

        return redirect()->route('project_expense_categories.index')->with('messagedelete', 'Project expense category deleted successfully.');
    }
}
