<?php

namespace App\Http\Controllers\BackEnd\MissionVision;

use App\Http\Controllers\Concerns\ManagesCmsRecords;
use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class MissionVisionController extends Controller
{
    use ManagesCmsRecords;

    /** Each section has its text, an icon and an image. */
    public const SECTIONS = [
        'mission' => 'Mission',
        'vision' => 'Vision',
        'purpose_statement' => 'Purpose Statement',
    ];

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

    public function update(Request $request)
    {
        $settings = WebsiteSetting::group('mission_vision');

        $rules = [];
        $attributes = [];
        $imageFields = [];

        foreach (self::SECTIONS as $key => $label) {
            $rules[$key] = ['nullable', 'string', 'max:10000'];
            $rules[$key.'_icon'] = ['nullable', 'string', 'max:255'];
            $rules[$key.'_image'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'];
            $attributes[$key.'_icon'] = strtolower($label).' icon';
            $attributes[$key.'_image'] = strtolower($label).' image';
            $imageFields[] = $key.'_image';
        }

        $data = $request->validate($rules, [], $attributes);

        $data = $this->handleUploads($request, $data, $imageFields, 'website/mission_vision', $settings);

        // A ticked "Remove image" clears the stored image, unless a new one was uploaded.
        foreach ($imageFields as $field) {
            if ($request->boolean('remove_'.$field) && ! $request->hasFile($field) && ! empty($settings[$field])) {
                delete_public_upload($settings[$field]);
                $data[$field] = null;
            }
        }

        WebsiteSetting::saveGroup('mission_vision', $data);

        return redirect()->route('cms.mission_vision.edit')->with('messageupdate', 'Mission & Vision saved.');
    }
}
