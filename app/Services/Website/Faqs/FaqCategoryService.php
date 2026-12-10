<?php

namespace App\Services\Website\Faqs;

use App\Http\Requests\Cms\FaqCategoryRequest;
use App\Models\FaqCategory;
use App\Services\Website\Content\CategoryService;

/** FAQ categories. */
class FaqCategoryService extends CategoryService
{
    protected string $key = 'faq-categories';

    protected string $model = FaqCategory::class;

    protected string $module = 'faq_categories';

    protected ?string $request = FaqCategoryRequest::class;

    protected string $folder = 'faq_categories';
}
