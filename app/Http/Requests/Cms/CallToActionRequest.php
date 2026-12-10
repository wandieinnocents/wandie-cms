<?php

namespace App\Http\Requests\Cms;

use App\Models\CallToAction;
use Illuminate\Validation\Rule;

/** Validation for Call To Action records (admin and content API). */
class CallToActionRequest extends CmsRecordRequest
{
    protected function storeRules(): array
    {
        // Site paths (/quote), full links, www. links, #anchors, tel: and mailto: are all allowed.
        $link = ['nullable', 'string', 'max:2048', 'regex:/^(\/|#|https?:\/\/|www\.|tel:|mailto:)/i'];

        return [
            'page' => ['required', Rule::in(array_keys(CallToAction::activePages()))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'button1_text' => ['nullable', 'required_with:button1_url', 'string', 'max:60'],
            'button1_url' => array_merge($link, ['required_with:button1_text']),
            'button1_icon' => ['nullable', 'string', 'max:255'],
            'button2_text' => ['nullable', 'required_with:button2_url', 'string', 'max:60'],
            'button2_url' => array_merge($link, ['required_with:button2_text']),
            'button2_icon' => ['nullable', 'string', 'max:255'],
            'background_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'button1_url.regex' => 'Start the link with /, https://, www., #, tel: or mailto:',
            'button2_url.regex' => 'Start the link with /, https://, www., #, tel: or mailto:',
        ];
    }

    public function attributes(): array
    {
        return [
            'button1_text' => 'button 1 text', 'button1_url' => 'button 1 link', 'button1_icon' => 'button 1 icon',
            'button2_text' => 'button 2 text', 'button2_url' => 'button 2 link', 'button2_icon' => 'button 2 icon',
            'sort_order' => 'display order',
        ];
    }
}
