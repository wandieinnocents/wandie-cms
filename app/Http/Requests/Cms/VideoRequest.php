<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for Video records (admin and content API). Generated from the admin controller's rules. */
class VideoRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'video_url' => ['required', new WebAddress, 'max:2048'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'video_category_id' => ['required', 'integer', 'exists:video_categories,id,deleted_at,NULL'],
            'is_featured' => ['nullable', 'boolean'],
            'icon' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
