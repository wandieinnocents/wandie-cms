<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Services\Website\About\MissionVisionService;

/** Home page. The vision and mission band comes from Organization > Mission & Vision. */
class HomeController extends Controller
{
    public function index(MissionVisionService $missionVision)
    {
        return view('frontend.pages_frontend.home', [
            'missionVision' => $missionVision->get(),
        ]);
    }
}
