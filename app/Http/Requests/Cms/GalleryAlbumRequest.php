<?php

namespace App\Http\Requests\Cms;

use App\Models\GalleryAlbum;

/** Validation for GalleryAlbum records (admin and content API). Generated from the admin controller's rules. */
class GalleryAlbumRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        return [
            'cover_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    protected function updateRules($id): array
    {
        $record = GalleryAlbum::find($id);

        return [
            // Leave the photo empty to keep the current one.
            'cover_image' => [$record?->cover_image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
            'title' => ['required', 'string', 'max:255'],
            'gallery_category_id' => ['required', 'integer', 'exists:gallery_categories,id'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'gallery_category_id' => 'album',
            'cover_image' => 'photo',
            'title' => 'caption',
        ];
    }
}
