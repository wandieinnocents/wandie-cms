<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for SocialLink records (admin and content API). Generated from the admin controller's rules. */
class SocialLinkRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'platform' => ['required', 'string', 'max:255'],
            // "#" is a placeholder for a link that is not known yet.
            'url' => array_merge(['required', 'max:2048'], $this->input('url') === '#' ? [] : [new WebAddress]),
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
