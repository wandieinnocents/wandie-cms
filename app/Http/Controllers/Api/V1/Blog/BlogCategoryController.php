<?php

namespace App\Http\Controllers\Api\V1\Blog;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Blog\BlogCategoryService;

/** /api/v1/blog-categories: logic in BlogCategoryService. */
class BlogCategoryController extends ContentApiController
{
    protected string $service = BlogCategoryService::class;
}
