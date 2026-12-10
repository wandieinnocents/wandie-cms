<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for Partner records (admin and content API). Generated from the admin controller's rules. */
class PartnerRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'partner_category_id' => ['required', 'integer', 'exists:partner_categories,id,deleted_at,NULL'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'website_url' => ['nullable', new WebAddress, 'max:2048'],
            'partner_type' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
