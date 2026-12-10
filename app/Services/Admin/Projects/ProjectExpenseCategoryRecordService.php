<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectExpenseCategory;
use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Projects\ProjectExpenseCategoryService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/** Project expense categories. */
class ProjectExpenseCategoryRecordService extends AdminRecordService
{
    protected string $key = 'project-expense-categories';

    protected string $model = ProjectExpenseCategory::class;

    protected string $permission = 'project-expense-category';

    protected ?int $moduleId = 17;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['project_expense_category_name'];

    protected array $sortable = ['id', 'project_expense_category_name'];

    public function store(Request $request, User $user): Model
    {
        return app(ProjectExpenseCategoryService::class)->store_project_expense_category($request);
    }

    public function change(Model $record, Request $request, User $user): Model
    {
        return app(ProjectExpenseCategoryService::class)->update_project_expense_category($request, $record->getKey());
    }

    public function remove(Model $record, User $user): void
    {
        app(ProjectExpenseCategoryService::class)->delete_project_expense_category($record->getKey());
    }
}
