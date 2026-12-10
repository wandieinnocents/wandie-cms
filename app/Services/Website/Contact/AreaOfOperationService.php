<?php

namespace App\Services\Website\Contact;

use App\Http\Requests\Cms\AreaOfOperationRequest;
use App\Models\AreaOfOperation;
use App\Services\Website\Content\ContentService;

/** Areas (regions, districts) where the organisation works. */
class AreaOfOperationService extends ContentService
{
    protected string $key = 'areas-of-operation';

    protected string $model = AreaOfOperation::class;

    protected string $module = 'areas_of_operation';

    protected array $search = ['name', 'description'];

    protected array $sortable = ['sort_order', 'name', 'id'];

    protected ?string $request = AreaOfOperationRequest::class;

    protected string $folder = 'areas_of_operation';
}
