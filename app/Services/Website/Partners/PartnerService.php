<?php

namespace App\Services\Website\Partners;

use App\Http\Requests\Cms\PartnerRequest;
use App\Models\Partner;
use App\Services\Website\Content\ContentService;

/** Partners and donors. */
class PartnerService extends ContentService
{
    protected string $key = 'partners';

    protected string $model = Partner::class;

    protected string $module = 'partners';

    protected array $with = ['category:id,name,slug'];

    protected array $filters = ['category' => 'category.slug', 'type' => 'partner_type'];

    protected array $search = ['name', 'description'];

    protected array $sortable = ['sort_order', 'name', 'id'];

    protected ?string $request = PartnerRequest::class;

    protected array $uploads = ['logo'];

    protected string $folder = 'partners';
}
