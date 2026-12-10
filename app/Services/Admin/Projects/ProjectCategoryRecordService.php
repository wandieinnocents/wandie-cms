<?php

namespace App\Services\Admin\Projects;

use App\Models\ProjectCategory;
use App\Services\Admin\AdminRecordService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

/** Project categories. */
class ProjectCategoryRecordService extends AdminRecordService
{
    protected string $key = 'project-categories';

    protected string $model = ProjectCategory::class;

    protected string $permission = 'project-category';

    protected ?int $moduleId = 17;

    protected array $filters = ['status' => 'status'];

    protected array $search = ['name'];

    protected array $sortable = ['id', 'name'];

    protected function rules(?Model $record): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('project_categories', 'name')->ignore($record?->getKey())],
            'status' => ['nullable'],
        ];
    }
}
