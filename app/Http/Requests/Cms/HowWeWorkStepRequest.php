<?php

namespace App\Http\Requests\Cms;

/** Validation for How We Work steps (admin and content API). */
class HowWeWorkStepRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return ['sort_order' => 'display order'];
    }
}
