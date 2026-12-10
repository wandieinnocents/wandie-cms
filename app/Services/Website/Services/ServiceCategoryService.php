<?php

namespace App\Services\Website\Services;

use App\Http\Requests\Cms\ServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\Website\Content\CategoryService;

/** Service categories. */
class ServiceCategoryService extends CategoryService
{
    protected string $key = 'service-categories';

    protected string $model = ServiceCategory::class;

    protected string $module = 'service_categories';

    protected ?string $request = ServiceCategoryRequest::class;

    protected string $folder = 'service_categories';
}
