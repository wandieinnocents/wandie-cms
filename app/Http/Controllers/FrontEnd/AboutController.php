<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Services\Website\AboutService;

class AboutController extends Controller
{
    public function index(AboutService $about)
    {
        return view('frontend.pages_frontend.about', $about->pageData());
    }
}
