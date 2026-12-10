<?php

namespace App\Services\Website\Videos;

use App\Http\Requests\Cms\VideoCategoryRequest;
use App\Models\VideoCategory;
use App\Services\Website\Content\CategoryService;

/** Video categories. */
class VideoCategoryService extends CategoryService
{
    protected string $key = 'video-categories';

    protected string $model = VideoCategory::class;

    protected string $module = 'video_categories';

    protected ?string $request = VideoCategoryRequest::class;

    protected string $folder = 'video_categories';
}
