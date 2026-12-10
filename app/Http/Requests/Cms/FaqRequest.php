<?php

namespace App\Http\Requests\Cms;

/** Validation for Faq records (admin and content API). Generated from the admin controller's rules. */
class FaqRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'question' => ['required', 'string', 'max:255'],
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id,deleted_at,NULL'],
            'answer' => ['required', 'string', 'max:10000'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
