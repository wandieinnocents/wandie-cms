<?php

namespace App\Http\Requests\Cms;

/** Validation for ImpactStatistic records (admin and content API). Generated from the admin controller's rules. */
class ImpactStatisticRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'label' => ['required', 'string', 'max:255'],
            'value' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'suffix' => ['nullable', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
