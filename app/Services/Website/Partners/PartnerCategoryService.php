<?php

namespace App\Services\Website\Partners;

use App\Http\Requests\Cms\PartnerCategoryRequest;
use App\Models\PartnerCategory;
use App\Services\Website\Content\CategoryService;

/** Partner categories. */
class PartnerCategoryService extends CategoryService
{
    protected string $key = 'partner-categories';

    protected string $model = PartnerCategory::class;

    protected string $module = 'partner_categories';

    protected ?string $request = PartnerCategoryRequest::class;

    protected string $folder = 'partner_categories';
}
