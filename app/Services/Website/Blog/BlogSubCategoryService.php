<?php

namespace App\Services\Website\Blog;

use App\Http\Requests\Cms\BlogSubCategoryRequest;
use App\Models\BlogSubCategory;
use App\Services\Website\Content\CategoryService;

/** Blog sub categories (each belongs to a blog category). */
class BlogSubCategoryService extends CategoryService
{
    protected string $key = 'blog-sub-categories';

    protected string $model = BlogSubCategory::class;

    protected string $module = 'blog_sub_categories';

    protected array $with = ['category:id,name,slug'];

    protected array $filters = ['category' => 'category.slug'];

    protected ?string $request = BlogSubCategoryRequest::class;

    protected string $folder = 'blog_sub_categories';
}
