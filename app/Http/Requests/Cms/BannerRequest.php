<?php

namespace App\Http\Requests\Cms;

use App\Rules\WebAddress;

/** Validation for Banner records (admin and content API). Generated from the admin controller's rules. */
class BannerRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', new WebAddress, 'max:2048'],
            'banner_placement_id' => ['required', 'integer', 'exists:banner_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function updateRules($id): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'button_text' => ['nullable', 'string', 'max:255'],
            'button_url' => ['nullable', new WebAddress, 'max:2048'],
            'banner_placement_id' => ['required', 'integer', 'exists:banner_placements,id,deleted_at,NULL'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
