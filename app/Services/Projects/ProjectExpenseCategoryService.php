<?php

namespace App\Services\Projects;

use App\Models\ProjectExpenseCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectExpenseCategoryService
{
    public function get_all_project_expense_categories()
    {
        $project_expense_categories = ProjectExpenseCategory::orderBy('id', 'desc')->get();
        $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');

        return [
            'project_expense_categories' => $project_expense_categories,
            'users_array' => $users_array,
        ];
    }

    public function store_project_expense_category(Request $request)
    {
        $request->validate([
            'project_expense_category_name' => 'required|string|unique:project_expense_categories,project_expense_category_name',
        ]);
        $project_expense_category = new ProjectExpenseCategory;
        $project_expense_category->project_expense_category_name = $request->project_expense_category_name;
        $project_expense_category->status = $request->status;
        $project_expense_category->created_by = Auth::user()->id;
        $project_expense_category->save();

        return $project_expense_category;
    }

    public function get_project_expense_category_by_id($id)
    {
        $project_expense_category = ProjectExpenseCategory::findOrFail($id);
        $users_array = User::select('id', 'first_name', 'last_name')->get();

        return [
            'project_expense_category' => $project_expense_category,
            'users_array' => $users_array,
        ];
    }

    public function update_project_expense_category(Request $request, $id)
    {
        $request->validate([
            'project_expense_category_name' => 'required|string|unique:project_expense_categories,project_expense_category_name,'.$id,
        ]);
        $project_expense_category = ProjectExpenseCategory::findOrFail($id);
        $project_expense_category->project_expense_category_name = $request->project_expense_category_name;
        $project_expense_category->status = $request->status;
        $project_expense_category->updated_by = Auth::user()->id;
        $project_expense_category->save();

        return $project_expense_category;
    }

    public function delete_project_expense_category($id)
    {
        $project_expense_category = ProjectExpenseCategory::findOrFail($id);
        $project_expense_category->delete();

        return $project_expense_category;
    }
}
