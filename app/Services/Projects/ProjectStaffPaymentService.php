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
use App\Models\ProjectStaffPayment;

class ProjectStaffPaymentService
{
   
public function store_project_staff_payment(Request $request)
{
   

    $project_staff_payment = new ProjectStaffPayment();
    $project_staff_payment->project_id = $request->project_id;
    $project_staff_payment->staff_id = $request->staff_id;
    $project_staff_payment->amount_paid = $request->amount_paid;
    $project_staff_payment->payment_date = $request->payment_date;
    $project_staff_payment->notes = $request->notes;
    $project_staff_payment->created_by = Auth::user()->id;
    $project_staff_payment->save();

    return $project_staff_payment;
}

public function update_project_staff_payment(Request $request)
{
    $project_staff_payment = ProjectStaffPayment::find($request->id);
    $project_staff_payment->amount_paid = $request->amount_paid;
    $project_staff_payment->payment_date = $request->payment_date;
    $project_staff_payment->notes = $request->notes;
    $project_staff_payment->save();

    return $project_staff_payment;
}

public function delete_project_staff_payment($id)
{
    $project_staff_payment = ProjectStaffPayment::find($id);
    $project_staff_payment->delete();
    return $project_staff_payment;
}

}

?>