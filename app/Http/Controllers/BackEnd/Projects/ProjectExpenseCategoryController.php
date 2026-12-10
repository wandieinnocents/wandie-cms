<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Projects\ProjectExpenseCategoryService;

class ProjectExpenseCategoryController extends Controller
{
    public function __construct(protected ProjectExpenseCategoryService $projectExpenseCategoryService){

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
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
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.pages_backend.project_expense_categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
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
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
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
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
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
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $project_expense_category = $this->projectExpenseCategoryService->delete_project_expense_category($id);
        return redirect()->route('project_expense_categories.index')->with('messagedelete', 'Project expense category deleted successfully.');
    }
}
