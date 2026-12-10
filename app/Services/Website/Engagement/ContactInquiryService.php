<?php

namespace App\Services\Website\Engagement;

use App\Models\ContactInquiry;

/** Messages from the contact form, saved as Contact Inquiries for the admin. */
class ContactInquiryService
{
    public const SUBJECTS = ['General enquiry', 'Order or delivery', 'Quotation', 'Site visit', 'Other'];

    public const THANKS = 'Thank you. Your message has been received.';

    /** @param  array  $data  validated App\Http\Requests\Website\ContactMessageRequest data */
    public function submit(array $data): ContactInquiry
    {
        return ContactInquiry::create($data + ['status' => 'new']);
    }
}
