<?php

namespace App\Http\Requests\Cms;

use Illuminate\Support\Str;

/** Validation for ResourceCategory records (admin and content API). */
class ResourceCategoryRequest extends CmsRecordRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) ($this->input('slug') ?: $this->input('name')))]);
    }

    protected function storeRules(): array
    {
        $id = $this->isUpdate() ? $this->recordId() : null;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:resource_categories,slug'.($id ? ','.$id : '')],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
