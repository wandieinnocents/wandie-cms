<?php

namespace App\Services\Projects;

use App\Models\ProjectExpenseCategory;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ProjectExpense;
use App\Models\ProjectPaymentDeposits;


class ProjectPaymentDepositService
{
    public function get_all_project_payment_deposits()
    {
        $project_payment_deposits = ProjectPaymentDeposit::orderBy('id', 'desc')->get();
        $users_array =  User::select('id', 'first_name', 'last_name')->get();

        $data = [
            'project_payment_deposits' => $project_payment_deposits,
            'users_array' => $users_array,
        ];
        
        return $data;
    }


    public function store_project_payment_deposit(Request $request)
    {
            $project_payment_deposit = new ProjectPaymentDeposits();
            $project_payment_deposit->project_id = $request->project_id;
            $project_payment_deposit->payment_method = $request->payment_method;
            $project_payment_deposit->reference_code = $request->reference_code;
            $project_payment_deposit->deposit_amount = $request->deposit_amount;
            $project_payment_deposit->payment_date = $request->payment_date;
            $project_payment_deposit->received_by = $request->received_by;
            $project_payment_deposit->created_by = Auth::user()->id;
            $project_payment_deposit->save();

             // generate reference code
             $project_payment_deposit_unique_id = $project_payment_deposit->id;
             $project_payment_deposit_code = ProjectPaymentDeposits::find($project_payment_deposit_unique_id);
             $project_payment_deposit_code->reference_code = 'PPDREF-'.$project_payment_deposit_unique_id;
             $project_payment_deposit_code->save();
    
             
            return $project_payment_deposit;
            
    }


    public function get_project_payment_deposit_by_id($id)
    {
        $project_payment_deposit = ProjectPaymentDeposits::findOrFail($id);
        $data = [
            'project_payment_deposit' => $project_payment_deposit,
        ];
        return $data;
    }

    public function update_project_payment_deposit(Request $request, $id)
    {
        $project_payment_deposit = ProjectPaymentDeposits::findOrFail($id);
        $project_payment_deposit->project_id = $request->project_id;
        $project_payment_deposit->payment_method = $request->payment_method;
        $project_payment_deposit->reference_code = $project_payment_deposit->reference_code;
        $project_payment_deposit->deposit_amount = $request->deposit_amount;
        $project_payment_deposit->payment_date = $request->payment_date;
        $project_payment_deposit->received_by = $request->received_by;
        $project_payment_deposit->updated_by = Auth::user()->id;
        $project_payment_deposit->save();
            
        return $project_payment_deposit;

    }

    public function delete_project_payment_deposit($id)
    {
        $project_payment_deposit = ProjectPaymentDeposits::findOrFail($id);
        $project_payment_deposit->delete();
        return $project_payment_deposit;
    }
  



}