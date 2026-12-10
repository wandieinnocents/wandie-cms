<?php

namespace App\Services\Website\Videos;

use App\Http\Requests\Cms\VideoRequest;
use App\Models\Video;
use App\Services\Website\Content\ContentService;

/** Videos (Website Content > Videos). */
class VideoService extends ContentService
{
    protected string $key = 'videos';

    protected string $model = Video::class;

    protected string $module = 'videos';

    protected array $with = ['category:id,name,slug'];

    protected array $filters = ['category' => 'category.slug', 'featured' => 'is_featured'];

    protected array $search = ['title', 'description'];

    protected array $sortable = ['sort_order', 'title', 'id'];

    protected ?string $request = VideoRequest::class;

    protected array $uploads = ['thumbnail'];

    protected string $folder = 'videos';

    protected array $booleans = ['is_featured', 'is_active'];
}
