<?php

namespace App\Http\Controllers\Api\V1\Admin\Engagement;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Engagement\VolunteerApplicationRecordService;

/** /api/v1/admin/volunteer-applications: logic in VolunteerApplicationRecordService. */
class VolunteerApplicationController extends AdminApiController
{
    protected string $service = VolunteerApplicationRecordService::class;
}
