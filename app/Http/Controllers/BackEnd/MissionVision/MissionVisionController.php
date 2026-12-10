<?php

namespace App\Http\Controllers\BackEnd\MissionVision;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use App\Services\Admin\Configuration\SettingsService;
use Illuminate\Http\Request;

class MissionVisionController extends Controller
{
    /** Each section has its text, an icon and an image. */
    public const SECTIONS = SettingsService::MISSION_SECTIONS;

    public function __construct()
    {
        $this->middleware('module.active:mission_vision');
        $this->middleware('permission:mission-vision-list', ['only' => ['edit']]);
        $this->middleware('permission:mission-vision-edit', ['only' => ['update']]);
    }

    public function edit()
    {
        $settings = WebsiteSetting::group('mission_vision');

        return view('backend.pages_backend.mission_vision.edit', compact('settings'));
    }

    public function update(Request $request, SettingsService $settings)
    {
        $settings->save('mission-vision', $request);

        return redirect()->route('cms.mission_vision.edit')->with('messageupdate', 'Mission & Vision saved.');
    }
}
