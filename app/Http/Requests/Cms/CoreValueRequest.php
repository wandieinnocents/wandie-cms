<?php

namespace App\Http\Requests\Cms;

/** Validation for CoreValue records (admin and content API). Generated from the admin controller's rules. */
class CoreValueRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
