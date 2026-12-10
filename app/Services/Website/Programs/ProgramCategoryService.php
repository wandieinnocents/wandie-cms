<?php

namespace App\Services\Website\Programs;

use App\Http\Requests\Cms\ProgramCategoryRequest;
use App\Models\ProgramCategory;
use App\Services\Website\Content\CategoryService;

/** Programme categories. */
class ProgramCategoryService extends CategoryService
{
    protected string $key = 'program-categories';

    protected string $model = ProgramCategory::class;

    protected string $module = 'program_categories';

    protected ?string $request = ProgramCategoryRequest::class;

    protected string $folder = 'program_categories';
}
