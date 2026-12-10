<?php

namespace App\Services\Projects;

use App\Models\ProjectTask;
use Illuminate\Http\Request;
use App\Models\ProjectTaskCategory;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ProjectTaskCategoryService
{
    public function get_all_project_task_categories()
    {
        $project_task_categories = ProjectTaskCategory::orderBy('id', 'desc')->get();
        $users_array =  User::select('id', 'first_name', 'last_name')->get();
        return [
            'project_task_categories' => $project_task_categories,
            'users_array' => $users_array,
        ];
    }

    public function store_project_task_category(Request $request)
    {
        $request->validate([
            'project_task_category_name' => 'required|string|unique:project_task_categories,project_task_category_name',
        ]);
        $project_task_category = new ProjectTaskCategory();
        $project_task_category->project_task_category_name = $request->project_task_category_name;
        $project_task_category->status = $request->status;
        $project_task_category->created_by = Auth::user()->id;
        $project_task_category->save();

        return $project_task_category;
    }

    public function get_project_task_category_by_id($id)
    {
        $project_task_category = ProjectTaskCategory::findOrFail($id);
        $users_array =  User::select('id', 'first_name', 'last_name')->get();
        return [
            'project_task_category' => $project_task_category,
            'users_array' => $users_array,
        ];
    }

    public function update_project_task_category(Request $request, $id)
    {
        $request->validate([
            'project_task_category_name' => 'required|string|unique:project_task_categories,project_task_category_name,' . $id,
        ]);
        $project_task_category = ProjectTaskCategory::findOrFail($id);
        $project_task_category->project_task_category_name = $request->project_task_category_name;
        $project_task_category->status = $request->status;
        $project_task_category->created_by = $request->created_by;
        $project_task_category->updated_by = Auth::user()->id;
        $project_task_category->save();

        return $project_task_category;
    }

    public function delete_project_task_category($id)
    {
        $project_task_category = ProjectTaskCategory::findOrFail($id);
        $project_task_category->delete();
        return $project_task_category;
    }



}