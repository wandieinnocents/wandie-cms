<?php

namespace App\Services\Website\Pages;

use App\Http\Requests\Cms\CallToActionRequest;
use App\Models\CallToAction;
use App\Services\Website\Content\ContentService;

/** Calls to action shown on pages (filter by page). */
class CallToActionService extends ContentService
{
    protected string $key = 'call-to-actions';

    protected string $model = CallToAction::class;

    protected string $module = 'call_to_actions';

    protected array $filters = ['page' => 'page'];

    protected array $search = ['title', 'subtitle'];

    protected ?string $request = CallToActionRequest::class;

    protected array $uploads = ['background_image'];

    protected string $folder = 'call_to_actions';
}
