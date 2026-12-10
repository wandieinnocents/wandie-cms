<?php

namespace App\Http\Controllers\Api\V1\Partners;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Partners\PartnerService;

/** /api/v1/partners: logic in PartnerService. */
class PartnerController extends ContentApiController
{
    protected string $service = PartnerService::class;
}
