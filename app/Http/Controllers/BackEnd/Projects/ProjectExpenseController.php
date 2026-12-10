<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Projects\ProjectExpenseService;
use App\Models\Project;
use App\Models\ProjectExpense;
use App\Models\ProjectExpenseCategory;
use App\Models\User;

class ProjectExpenseController extends Controller
{
    public function __construct(protected ProjectExpenseService $projectExpenseService)
    {
    }

    /**
     * Project-scoped expenses page (reached via a button from the Project Details page).
     */
    public function index(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        $all_projects = Project::all();
        $project_expense_categories = ProjectExpenseCategory::all();
        $all_project_expenses = ProjectExpense::where('project_id', $project->id)->with('project_expense_category')->get();
        $total_project_expenses_amount = ProjectExpense::where('project_id', $project->id)->sum('expense_amount');
        $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');
        $now = now()->toDateString();

        return view('backend.pages_backend.projects.expenses', compact(
            'project', 'all_projects', 'project_expense_categories', 'all_project_expenses',
            'total_project_expenses_amount', 'users_array', 'now'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->projectExpenseService->store_project_expense($request);
        return redirect()->route('project_expenses.index', ['project_id' => $request->project_id])->with('messagesave', 'Project expense added successfully');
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
        //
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
        $project_expense = $this->projectExpenseService->update_project_expense($request, $id);
        return redirect()->route('project_expenses.index', ['project_id' => $project_expense->project_id])->with('messageupdate', 'Project expense updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $project_expense = $this->projectExpenseService->delete_project_expense($id);
        return redirect()->route('project_expenses.index', ['project_id' => $project_expense->project_id])->with('messagedelete', 'Project expense deleted successfully');
    }
}
