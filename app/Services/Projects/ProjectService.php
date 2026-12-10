<?php

namespace App\Services\Projects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\ProjectCategory;
use App\Models\Client;
use App\Models\User;
use App\Models\Branch;
use App\Models\Status;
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

class ProjectService
{
    //get all projects
    public function get_all_projects()
    {
        $projects = Project::with('project_category', 'client', 'branch', 'project_manager', 'status')
            ->withSum('paymentDeposits as amount_paid_sum', 'deposit_amount')
            ->get();
        return $projects;
    }

    //create project
    public function create_project(){
        $project_categories = ProjectCategory::all();
        $clients = Client::all();
        $users = User::excludingSuperAdmin()->get();
        $branches = Branch::all();
        $company_info = company_profile();
        $statuses = Status::project()->orderBy('sort_order')->get();
        $now = Carbon::today()->toDateString();

        $data = [
            'project_categories' => $project_categories,
            'clients' => $clients,
            'users' => $users,
            'project_staff_members' => [],
            'branches' => $branches,
            'company_info' => $company_info,
            'statuses' => $statuses,
            'now' => $now,
        ];

        return $data;
    }


    //store projects
    public function store_project(Request $request)
    {
        $allowedUserIds = User::excludingSuperAdmin()->pluck('id')->toArray();

        $validatedData = $request->validate([
            'project_name' => 'required|string|unique:projects,project_name',
            'project_category_id' => 'required|exists:project_categories,id',
            'client_id' => is_project_client_enabled() ? 'nullable|exists:clients,id' : 'nullable',
            'branch_id' => 'required|exists:branches,id',
            'project_manager_id' => ['required', Rule::in($allowedUserIds)],
            'project_staff_members' => 'nullable|array',
            'project_staff_members.*' => [Rule::in($allowedUserIds)],
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status_id' => 'nullable|exists:statuses,id',
            'description' => 'nullable|string',
        ]);


        $project = new Project();
        $this->fill_project_fields($project, $request);
        $project->created_by = Auth::user()->id;
        $project->save();

        $project->teamMembers()->sync($request->input('project_staff_members', []));

        return $project;
    }

    private function fill_project_fields(Project $project, Request $request)
    {
        $project->project_category_id = $request->project_category_id;
        // Only touch client_id when the Client setting is enabled - leave any existing value alone
        // when disabled, rather than wiping it out just because the field isn't on the form.
        if (is_project_client_enabled()) {
            $project->client_id = $request->client_id;
        }
        $project->branch_id = $request->branch_id;
        $project->project_name = $request->project_name;
        $project->project_manager_id = $request->project_manager_id;
        $project->start_date = $request->start_date;
        $project->end_date = $request->end_date;
        $project->status_id = $request->status_id;
        $project->description = $request->description;

        if ($request->filled('completed_date')) {
            $project->completed_date = $request->completed_date;
        }
    }

    //get project by id
    public function get_project_by_id($id)
    {
        $project = Project::findOrFail($id);
        $project_categories = ProjectCategory::all();
        $clients = Client::all();
        $users = User::excludingSuperAdmin()->get();
        $project_staff_members = $project->teamMembers()->pluck('users.id')->toArray();
        $branches = Branch::all();
        $company_info = company_profile();
        $statuses = Status::project()->orderBy('sort_order')->get();
        $now = Carbon::today()->toDateString();
        $total_project_expenses_amount = ProjectExpense::where('project_id', $id)->sum('expense_amount');


        $data = [
            'project' => $project,
            'project_categories' => $project_categories,
            'clients' => $clients,
            'users' => $users,
            'project_staff_members' => $project_staff_members,
            'branches' => $branches,
            'company_info' => $company_info,
            'statuses' => $statuses,
            'now' => $now,
            'total_project_expenses_amount' => $total_project_expenses_amount,
        ];

        return $data;
    }

     //show project by id
     public function get_project_details_by_id($id)
     {
         // The financial/task sub-sections (expenses, deposits, staff payments/budgets, tasks) now
         // live on their own dedicated pages (ProjectExpenseController etc.) - this only needs to
         // supply what the trimmed Project Details/overview page itself displays.
         $project = Project::with('status')->findOrFail($id);
         $project_staff_members = $project->teamMembers;
         $total_project_expenses_amount = ProjectExpense::where('project_id', $id)->sum('expense_amount');

         $data = [
             'project' => $project,
             'project_staff_members' => $project_staff_members,
             'total_project_expenses_amount' => $total_project_expenses_amount,
         ];

         return $data;
     }


    //update project
    public function update_project(Request $request, $id)
    {
        $allowedUserIds = User::excludingSuperAdmin()->pluck('id')->toArray();

        $validatedData = $request->validate([
            'project_name' => 'required|string|unique:projects,project_name,' . $id . ',id',
            'project_category_id' => 'required|exists:project_categories,id',
            'client_id' => is_project_client_enabled() ? 'nullable|exists:clients,id' : 'nullable',
            'branch_id' => 'required|exists:branches,id',
            'project_manager_id' => ['required', Rule::in($allowedUserIds)],
            'project_staff_members' => 'nullable|array',
            'project_staff_members.*' => [Rule::in($allowedUserIds)],
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status_id' => 'nullable|exists:statuses,id',
            'description' => 'nullable|string',
            'completed_date' => 'nullable|date',
        ]);


        $project = Project::findOrFail($id);
        $this->fill_project_fields($project, $request);
        $project->updated_by = Auth::user()->id;
        $project->save();

        $project->teamMembers()->sync($request->input('project_staff_members', []));

        return $project;
    }


    //delete project
    public function delete_project($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return $project;
    }

}
