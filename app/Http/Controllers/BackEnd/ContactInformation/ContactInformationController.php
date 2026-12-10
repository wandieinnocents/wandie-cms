<?php

namespace App\Http\Controllers\BackEnd\ContactInformation;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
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

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_email' => ['nullable', 'email', 'max:255'],
            'company_phones' => ['nullable', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()-]{7,30}$/'],
            'company_address' => ['nullable', 'string', 'max:1000'],
            'company_website_url' => ['nullable', new \App\Rules\WebAddress, 'max:255'],
            'map_embed' => ['nullable', new \App\Rules\WebAddress, 'max:2048'],
            'office_hours' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'company_email' => 'email',
            'company_phones' => 'phone numbers',
            'whatsapp_number' => 'WhatsApp number',
            'company_address' => 'address',
            'company_website_url' => 'website address',
        ]);

        WebsiteSetting::saveGroup('contact', $data);
        app(\App\Services\Website\WebsiteSettingsService::class)->forget();
        forget_company_profile();

        return redirect()->route('cms.contact_information.edit')->with('messageupdate', 'Contact information saved.');
    }
}
