<?php

namespace App\Http\Controllers\Api\V1\Pages;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Pages\CallToActionService;

/** /api/v1/call-to-actions: logic in CallToActionService. */
class CallToActionController extends ContentApiController
{
    protected string $service = CallToActionService::class;
}
