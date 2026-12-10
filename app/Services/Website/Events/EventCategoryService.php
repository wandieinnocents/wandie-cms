<?php

namespace App\Services\Website\Events;

use App\Http\Requests\Cms\EventCategoryRequest;
use App\Models\EventCategory;
use App\Services\Website\Content\CategoryService;

/** Event categories. */
class EventCategoryService extends CategoryService
{
    protected string $key = 'event-categories';

    protected string $model = EventCategory::class;

    protected string $module = 'event_categories';

    protected ?string $request = EventCategoryRequest::class;

    protected string $folder = 'event_categories';
}
