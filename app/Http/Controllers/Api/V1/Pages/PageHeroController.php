<?php

namespace App\Http\Controllers\Api\V1\Pages;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Pages\PageHeroService;

/** /api/v1/page-heroes: logic in PageHeroService. */
class PageHeroController extends ContentApiController
{
    protected string $service = PageHeroService::class;
}
