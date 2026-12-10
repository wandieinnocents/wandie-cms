<?php

namespace App\Http\Controllers\Api\V1\Admin\Sales;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Sales\ClientRecordService;

/** /api/v1/admin/clients: logic in ClientRecordService. */
class ClientController extends AdminApiController
{
    protected string $service = ClientRecordService::class;
}
