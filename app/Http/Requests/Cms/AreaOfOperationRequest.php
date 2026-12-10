<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for AreaOfOperation records (admin and content API). Generated from the admin controller's rules. */
class AreaOfOperationRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'country_id' => ['nullable', 'integer', 'exists:central.countries,id'],
            'district_id' => ['nullable', 'integer', 'exists:central.districts,id'],
            'description' => ['nullable', 'string', 'max:10000'],
            'map_url' => ['nullable', new WebAddress, 'max:2048'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
