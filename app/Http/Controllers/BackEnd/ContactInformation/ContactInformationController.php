<?php

namespace App\Http\Controllers\BackEnd\ContactInformation;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

/**
 * The organisation's contact details (group "contact"): email, phones, WhatsApp number,
 * address, website address, map link and office hours. Shown on the website and on
 * printed reports; WhatsApp orders and inquiries go to the WhatsApp number.
 */
class ContactInformationController extends Controller
{
    public function __construct()
    {
        $this->middleware('module.active:contact_information');
        $this->middleware('permission:contact-information-list', ['only' => ['edit']]);
        $this->middleware('permission:contact-information-edit', ['only' => ['update']]);
    }

    public function edit()
    {
        $settings = WebsiteSetting::group('contact');

        return view('backend.pages_backend.contact_information.edit', compact('settings'));
    }

    public function update(Request $request, SettingsService $settings)
    {
        $settings->save('contact', $request);

        return redirect()->route('cms.contact_information.edit')->with('messageupdate', 'Contact information saved.');
    }
}
