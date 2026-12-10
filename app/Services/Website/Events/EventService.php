<?php

namespace App\Services\Website\Events;

use App\Http\Requests\Cms\EventRequest;
use App\Models\Event;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Events (Engagement > Events). */
class EventService extends ContentService
{
    protected string $key = 'events';

    protected string $model = Event::class;

    protected string $module = 'events';

    protected ?string $slug = 'slug';

    protected array $with = ['category:id,name,slug'];

    protected array $detail = ['seo'];

    protected array $filters = ['category' => 'category.slug', 'when' => 'start_at'];

    protected array $search = ['title', 'summary', 'venue'];

    protected array $sort = ['start_at' => 'asc', 'id' => 'asc'];

    protected array $sortable = ['start_at', 'sort_order', 'title', 'id'];

    protected ?string $request = EventRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'events';

    /** ?filter[when]=upcoming (not finished yet) or past; other filters as listed. */
    protected function filter(Builder $query, string $name, string $value): void
    {
        if ($name !== 'when') {
            parent::filter($query, $name, $value);

            return;
        }

        $value === 'past'
            ? $query->whereRaw('COALESCE(end_at, start_at) < ?', [now()])
            : $query->whereRaw('COALESCE(end_at, start_at) >= ?', [now()]);
    }
}
