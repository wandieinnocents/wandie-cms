<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectStaffPaymentBudget;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectStaffPaymentBudgetService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** What each staff member is budgeted to be paid on a project. One per staff member and project. */
class ProjectStaffPaymentBudgetRecordService extends AdminRecordService
{
    protected string $key = 'project-staff-payment-budgets';

    protected string $model = ProjectStaffPaymentBudget::class;

    protected string $permission = 'project-staff-payment-budget';

    protected ?int $moduleId = 17;

    protected array $with = ['staff_member:id,first_name,last_name'];

    protected array $filters = ['project' => 'project_id', 'staff' => 'staff_id'];

    protected array $sortable = ['id', 'allocated_amount', 'created_at'];

    /** Same validation and save as the admin screen. */
    public function store(Request $request, User $user): Model
    {
        return app(ProjectStaffPaymentBudgetService::class)->store_project_staff_payment_budget($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'staff_id' => ['required', 'exists:users,id',
                Rule::unique('project_staff_payment_budgets', 'staff_id')->where('project_id', $request->input('project_id'))->ignore($record->getKey())],
            'allocated_amount' => ['required', 'numeric', 'min:0'],
        ], ['staff_id.unique' => 'This staff member already has a payment budget allocation for this project.']);

        $record->forceFill($data);
        $record->updated_by = $user->id;
        $record->save();

        return $record;
    }
}
