<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\DepartmentRequest;
use App\Models\Department;
use App\Services\Website\Content\ContentService;

/** Departments. */
class DepartmentService extends ContentService
{
    protected string $key = 'departments';

    protected string $model = Department::class;

    protected string $module = 'departments';

    protected ?string $slug = 'slug';

    protected array $search = ['name', 'description'];

    protected array $sortable = ['sort_order', 'name', 'id'];

    protected ?string $request = DepartmentRequest::class;

    protected string $folder = 'departments';
}
