<?php

namespace App\Services\Website\Resources;

use App\Http\Requests\Cms\ResourceCategoryRequest;
use App\Models\ResourceCategory;
use App\Services\Website\Content\CategoryService;

/** Resource categories. */
class ResourceCategoryService extends CategoryService
{
    protected string $key = 'resource-categories';

    protected string $model = ResourceCategory::class;

    protected string $module = 'resource_categories';

    protected ?string $request = ResourceCategoryRequest::class;

    protected string $folder = 'resource_categories';
}
