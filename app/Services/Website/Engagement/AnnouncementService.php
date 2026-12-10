<?php

namespace App\Services\Website\Engagement;

use App\Http\Requests\Cms\AnnouncementRequest;
use App\Models\Announcement;
use App\Services\Website\Content\ContentService;
use Illuminate\Database\Eloquent\Builder;

/** Announcements and notices. */
class AnnouncementService extends ContentService
{
    protected string $key = 'announcements';

    protected string $model = Announcement::class;

    protected string $module = 'announcements';

    protected array $filters = ['pinned' => 'is_pinned'];

    protected array $search = ['title', 'content'];

    protected array $sort = ['is_pinned' => 'desc', 'publish_at' => 'desc', 'id' => 'desc'];

    protected array $sortable = ['publish_at', 'sort_order', 'id'];

    protected ?string $request = AnnouncementRequest::class;

    protected array $uploads = ['attachment'];

    protected string $folder = 'announcements';

    protected array $booleans = ['is_pinned', 'is_active'];

    /** Published (publish date reached) and not expired. */
    protected function publicScope(Builder $query): void
    {
        $query->where(fn ($q) => $q->whereNull('publish_at')->orWhere('publish_at', '<=', now()))
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }
}
