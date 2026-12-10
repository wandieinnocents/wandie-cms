<?php

namespace App\Http\Controllers\BackEnd\Footer;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function __construct()
    {
        $this->middleware('module.active:footer');
        $this->middleware('permission:footer-list', ['only' => ['edit']]);
        $this->middleware('permission:footer-edit', ['only' => ['update']]);
    }

    public function edit()
    {
        $settings = WebsiteSetting::group('footer');

        return view('backend.pages_backend.footer.edit', compact('settings'));
    }

    public function update(Request $request, SettingsService $settings)
    {
        $settings->save('footer', $request);

        return redirect()->route('cms.footer.edit')->with('messageupdate', 'Footer Management saved.');
    }
}
