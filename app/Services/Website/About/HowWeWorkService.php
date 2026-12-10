<?php

namespace App\Services\Website\About;

use App\Http\Requests\Cms\HowWeWorkStepRequest;
use App\Models\HowWeWorkStep;
use App\Services\Website\Content\ContentService;

/** How We Work steps. */
class HowWeWorkService extends ContentService
{
    protected string $key = 'how-we-work';

    protected string $model = HowWeWorkStep::class;

    protected string $module = 'how_we_work';

    protected array $search = ['title', 'subtitle'];

    protected ?string $request = HowWeWorkStepRequest::class;

    protected array $uploads = ['image'];

    protected string $folder = 'how_we_work';
}
