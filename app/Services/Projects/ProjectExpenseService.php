<?php

namespace App\Services\Projects;

use App\Models\ProjectExpenseCategory;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\ProjectExpense;



class ProjectExpenseService
{
    public function get_all_project_expenses()
    {
        $project_expenses = ProjectExpense::orderBy('id', 'desc')->get();
        $users_array =  User::select('id', 'first_name', 'last_name')->get();
        return [
            'project_expenses' => $project_expenses,
            'users_array' => $users_array,
        ];
    }

    public function store_project_expense(Request $request)
    {
       
        $project_expense = new ProjectExpense();
        $project_expense->project_id = $request->project_id;
        $project_expense->project_expense_category_id = $request->project_expense_category_id;
        $project_expense->project_expense_name = $request->project_expense_name;
        $project_expense->expense_amount = $request->expense_amount;
        $project_expense->expense_date = $request->expense_date;
        $project_expense->description = $request->description;
        $project_expense->created_by = Auth::user()->id;
        $project_expense->save();
        return $project_expense;
    }

    public function get_project_expense_by_id($id)
    {
        $project_expense = ProjectExpense::findOrFail($id);
        $users_array =  User::select('id', 'first_name', 'last_name')->get();
        return [
            'project_expense' => $project_expense,
            'users_array' => $users_array,
        ];
    }

    public function update_project_expense(Request $request, $id)
    {
        
        $project_expense = ProjectExpense::findOrFail($id);
        $project_expense->project_expense_category_id = $request->project_expense_category_id;
        $project_expense->project_expense_name = $request->project_expense_name;
        $project_expense->expense_amount = $request->expense_amount;
        $project_expense->expense_date = $request->expense_date;
        $project_expense->description = $request->description;
        $project_expense->updated_by = Auth::user()->id;
        $project_expense->save();
        return $project_expense;
    }


    public function delete_project_expense($id)
    {
        $project_expense = ProjectExpense::findOrFail($id);
        $project_expense->delete();
        return $project_expense;
    }



}