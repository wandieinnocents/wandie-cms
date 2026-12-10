<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Projects\ProjectStaffPaymentBudgetService;
use App\Models\Project;
use App\Models\ProjectStaffPaymentBudget;
use App\Models\User;

class ProjectStaffPaymentBudgetController extends Controller
{

    public function __construct(protected ProjectStaffPaymentBudgetService $projectStaffPaymentBudgetService){

    }

    /**
     * Project-scoped staff payment budgets page (reached via a button from the Project Details page).
     */
    public function index(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        $all_projects = Project::all();
        $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');
        $project_staff_payment_budget_allocations = ProjectStaffPaymentBudget::where('project_id', $project->id)->with('staff_member', 'project')->get();

        return view('backend.pages_backend.projects.staff_payment_budgets', compact(
            'project', 'all_projects', 'users_array', 'project_staff_payment_budget_allocations'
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
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->store_project_staff_payment_budget($request);
        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messagesave', 'Project staff payment budget created successfully');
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
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->update_project_staff_payment_budget_allocation($request, $id);
        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messageupdate', 'Project staff payment budget updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->delete_project_staff_payment_budget_allocation($id);
        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messagedelete', 'Project staff payment budget deleted successfully');
    }
}
