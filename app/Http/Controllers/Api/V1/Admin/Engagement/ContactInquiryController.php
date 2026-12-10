<?php

namespace App\Http\Controllers\Api\V1\Admin\Engagement;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Engagement\ContactInquiryRecordService;

/** /api/v1/admin/contact-inquiries: logic in ContactInquiryRecordService. */
class ContactInquiryController extends AdminApiController
{
    protected string $service = ContactInquiryRecordService::class;
}
