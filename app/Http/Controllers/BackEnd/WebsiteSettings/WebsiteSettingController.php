<?php

namespace App\Http\Controllers\BackEnd\WebsiteSettings;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

/**
 * Website Settings hold the organisation's name and logos. Its email, phones, WhatsApp,
 * address and website are in Contact Information. Read them all with company_profile().
 */
class WebsiteSettingController extends Controller
{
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

    public function update(Request $request, SettingsService $settings)
    {
        $settings->save('website', $request);

        return redirect()->route('cms.website_settings.edit')->with('messageupdate', 'Website Settings saved.');
    }
}
