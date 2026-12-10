<?php 

namespace App\Services\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\ProjectCategory;
use App\Models\Client;
use App\Models\User;
use App\Models\Branch;
use Carbon\Carbon;
use App\Services\Projects\ProjectService;
use App\Models\Project;
use App\Models\ProjectTaskCategory;
use App\Models\ProjectTask;
use App\Models\ProjectExpenseCategory;
use App\Models\ProjectExpense;
use App\Models\PaymentMethod;
use App\Models\ProjectPaymentDeposits;
use App\Models\ProjectStaffPaymentBudget;


class ProjectStaffPaymentBudgetService
{
   
public function store_project_staff_payment_budget(Request $request)
{
    //validations for the project staff payment budget allocation
    $validatedData = $request->validate([
        'project_id' => ['required', 'exists:projects,id'],
        //staff_id is unique for the given project_id
        'staff_id' => [
            'required',
            'exists:users,id',
            'unique:project_staff_payment_budgets,staff_id,NULL,id,project_id,' . $request->project_id
        ],
        'allocated_amount' => ['required', 'numeric', 'min:0'],
    ], 

    //validation messages
    [
        'project_id.required' => 'The project field is required.',
        'project_id.exists' => 'The selected project does not exist.',
        'staff_id.required' => 'The staff member field is required.',
        'staff_id.exists' => 'The selected staff member does not exist.',
        'staff_id.unique' => 'This staff member already has a payment budget allocation for this project.',
        'allocated_amount.required' => 'The allocated amount is required.',
        'allocated_amount.numeric' => 'The allocated amount must be a number.',
        'allocated_amount.min' => 'The allocated amount must be at least 0.',
    ]);

    //store the project staff payment budget allocation
    $project_staff_payment_budget = new ProjectStaffPaymentBudget();
    $project_staff_payment_budget->project_id = $validatedData['project_id'];
    $project_staff_payment_budget->staff_id = $validatedData['staff_id'];
    $project_staff_payment_budget->allocated_amount = $validatedData['allocated_amount'];
    $project_staff_payment_budget->created_by = Auth::user()->id;
    $project_staff_payment_budget->save();

    return $project_staff_payment_budget;
}

public function update_project_staff_payment_budget_allocation(Request $request)
{
    //validations for the project staff payment budget allocation
    $validatedData = $request->validate([
        'project_id' => ['required', 'exists:projects,id'],
        'staff_id' => ['required', 'exists:users,id'],
        'allocated_amount' => ['required', 'numeric', 'min:0'],
    ]);


    //update the project staff payment budget allocation
    $project_staff_payment_budget = ProjectStaffPaymentBudget::find($request->id);
    // dd($project_staff_payment_budget);
    $project_staff_payment_budget->project_id = $request->project_id;
    $project_staff_payment_budget->staff_id = $request->staff_id;
    $project_staff_payment_budget->allocated_amount = $request->allocated_amount;
    $project_staff_payment_budget->created_by = $request->created_by;
    $project_staff_payment_budget->updated_by = Auth::user()->id;
    $project_staff_payment_budget->save();

    return $project_staff_payment_budget;
}


public function delete_project_staff_payment_budget_allocation($id)
{
    $project_staff_payment_budget = ProjectStaffPaymentBudget::find($id);
    $project_staff_payment_budget->delete();
    return $project_staff_payment_budget;
}


}

?>