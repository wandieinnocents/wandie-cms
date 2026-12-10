<?php

namespace App\Http\Controllers\Api\V1\Blog;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Blog\BlogService;

/** /api/v1/blogs: logic in BlogService. */
class BlogController extends ContentApiController
{
    protected string $service = BlogService::class;
}
