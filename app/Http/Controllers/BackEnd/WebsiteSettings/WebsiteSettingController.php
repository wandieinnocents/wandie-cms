<?php

namespace App\Http\Controllers\BackEnd\WebsiteSettings;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

/**
 * Website Settings hold the organisation's name and logos. Its email, phones, WhatsApp,
 * address and website are in Contact Information. Read them all with company_profile().
 */
class WebsiteSettingController extends Controller
{
    use ManagesCmsRecords;

    private const IMAGES = ['logo', 'footer_logo', 'favicon'];

    public function __construct()
    {
        $this->middleware('module.active:website_settings');
        $this->middleware('permission:website-setting-list', ['only' => ['edit']]);
        $this->middleware('permission:website-setting-edit', ['only' => ['update']]);
    }

    public function edit()
    {
        $settings = WebsiteSetting::group('general');

        return view('backend.pages_backend.website_settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $settings = WebsiteSetting::group('general');
        $image = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'];

        $data = $request->validate([
            'site_name' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'secondary_color' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'default_language' => ['nullable', 'string', 'max:255'],
            'maintenance_message' => ['nullable', 'string', 'max:10000'],
        ] + array_fill_keys(self::IMAGES, $image), [], [
            'site_name' => 'organisation name',
        ]);

        $data = $this->handleUploads($request, $data, self::IMAGES, 'website/website_settings', $settings);

        // A ticked "Remove" clears the stored image, unless a new one was uploaded.
        foreach (self::IMAGES as $field) {
            if ($request->boolean('remove_'.$field) && ! $request->hasFile($field) && ! empty($settings[$field])) {
                delete_public_upload($settings[$field]);
                $data[$field] = null;
            }
        }

        WebsiteSetting::saveGroup('general', $data);
        forget_company_profile();

        return redirect()->route('cms.website_settings.edit')->with('messageupdate', 'Website Settings saved.');
    }
}
