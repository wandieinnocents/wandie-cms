<?php

namespace App\Services\Website\Projects;

use App\Http\Requests\Cms\WebsiteProjectCategoryRequest;
use App\Models\WebsiteProjectCategory;
use App\Services\Website\Content\CategoryService;

/** Project categories. */
class ProjectCategoryService extends CategoryService
{
    protected string $key = 'project-categories';

    protected string $model = WebsiteProjectCategory::class;

    protected string $module = 'project_categories';

    protected ?string $request = WebsiteProjectCategoryRequest::class;

    protected string $folder = 'project_categories';
}
