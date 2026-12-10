<?php

namespace App\Http\Controllers\Api\V1\Configuration;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Configuration\SocialLinkService;

/** /api/v1/social-links: logic in SocialLinkService. */
class SocialLinkController extends ContentApiController
{
    protected string $service = SocialLinkService::class;
}
