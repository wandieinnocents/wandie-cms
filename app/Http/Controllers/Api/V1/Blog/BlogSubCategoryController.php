<?php

namespace App\Http\Controllers\Api\V1\Blog;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Blog\BlogSubCategoryService;

/** /api/v1/blog-sub-categories: logic in BlogSubCategoryService. */
class BlogSubCategoryController extends ContentApiController
{
    protected string $service = BlogSubCategoryService::class;
}
