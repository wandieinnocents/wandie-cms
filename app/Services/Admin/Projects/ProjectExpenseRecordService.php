<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectExpense;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectExpenseService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Project expenses. */
class ProjectExpenseRecordService extends AdminRecordService
{
    protected string $key = 'project-expenses';

    protected string $model = ProjectExpense::class;

    protected string $permission = 'project-expense';

    protected ?int $moduleId = 17;

    protected array $with = ['project_expense_category:id,project_expense_category_name'];

    protected array $filters = ['project' => 'project_id', 'category' => 'project_expense_category_id'];

    protected array $search = ['project_expense_name', 'description'];

    protected array $sortable = ['id', 'expense_date', 'expense_amount'];

    protected function rules(?Model $record): array
    {
        return [
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'project_expense_category_id' => ['required', 'integer', 'exists:project_expense_categories,id'],
            'project_expense_name' => ['required', 'string', 'max:255'],
            'expense_amount' => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
            'description' => ['nullable', 'string'],
        ];
    }

    public function store(Request $request, User $user): Model
    {
        $this->validate($request, null);

        return app(ProjectExpenseService::class)->store_project_expense($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        $this->validate($request, $record);

        return app(ProjectExpenseService::class)->update_project_expense($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectExpenseService::class)->delete_project_expense($record->getKey());
    }
}
