<?php

namespace App\Services\Website\Services;

use App\Http\Requests\Cms\ServiceRequest;
use App\Models\Service;
use App\Services\Website\Content\ContentService;

/** Services the organisation offers (Website Content > Services). */
class ServiceService extends ContentService
{
    protected string $key = 'services';

    protected string $model = Service::class;

    protected string $module = 'services';

    protected ?string $slug = 'slug';

    protected array $with = ['category:id,name,slug'];

    protected array $filters = ['category' => 'category.slug', 'featured' => 'is_featured'];

    protected array $search = ['title', 'summary', 'description'];

    protected array $sortable = ['sort_order', 'title', 'id'];

    protected ?string $request = ServiceRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'services';

    protected array $booleans = ['is_featured', 'is_active'];
}
