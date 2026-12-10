<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectStaffPaymentBudget;
use App\Models\User;
use App\Services\Projects\ProjectStaffPaymentBudgetService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectStaffPaymentBudgetController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectStaffPaymentBudgetService $projectStaffPaymentBudgetService)
    {
        $this->requirePermissions([
            'project-staff-payment-budget-list' => ['index'],
            'project-staff-payment-budget-create' => ['create', 'store'],
            'project-staff-payment-budget-show' => ['show'],
            'project-staff-payment-budget-edit' => ['edit', 'update'],
            'project-staff-payment-budget-delete' => ['destroy'],
        ]);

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
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->store_project_staff_payment_budget($request);

        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messagesave', 'Project staff payment budget created successfully');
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
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->update_project_staff_payment_budget_allocation($request, $id);

        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messageupdate', 'Project staff payment budget updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project_staff_payment_budget = $this->projectStaffPaymentBudgetService->delete_project_staff_payment_budget_allocation($id);

        return redirect()->route('project_staff_payment_budgets.index', ['project_id' => $project_staff_payment_budget->project_id])->with('messagedelete', 'Project staff payment budget deleted successfully');
    }
}
