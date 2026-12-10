<?php

namespace App\Http\Controllers\BackEnd\Background;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

/** About Us > Background: the organization's introduction (title, sub title and background text). */
class BackgroundController extends Controller
{
    public function __construct()
    {
        $this->middleware('module.active:background');
        $this->middleware('permission:background-list', ['only' => ['edit']]);
        $this->middleware('permission:background-edit', ['only' => ['update']]);
    }

    public function edit()
    {
        $settings = WebsiteSetting::group('background');

        return view('backend.pages_backend.background.edit', compact('settings'));
    }

    public function update(Request $request, SettingsService $settings)
    {
        $settings->save('background', $request);

        return redirect()->route('cms.background.edit')->with('messageupdate', 'Background saved.');
    }
}
