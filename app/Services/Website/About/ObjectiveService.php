<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\ObjectiveRequest;
use App\Models\Objective;
use App\Services\Website\Content\ContentService;

/** Objectives (Organization > Objectives). */
class ObjectiveService extends ContentService
{
    protected string $key = 'objectives';

    protected string $model = Objective::class;

    protected string $module = 'objectives';

    protected array $search = ['title', 'description'];

    protected ?string $request = ObjectiveRequest::class;

    protected string $folder = 'objectives';
}
