<?php

namespace App\Services\Website\Blog;

use App\Http\Requests\Cms\BlogCategoryRequest;
use App\Models\BlogCategory;
use App\Services\Website\Content\CategoryService;

/** Blog categories. */
class BlogCategoryService extends CategoryService
{
    protected string $key = 'blog-categories';

    protected string $model = BlogCategory::class;

    protected string $module = 'blog_categories';

    protected ?string $request = BlogCategoryRequest::class;

    protected string $folder = 'blog_categories';
}
