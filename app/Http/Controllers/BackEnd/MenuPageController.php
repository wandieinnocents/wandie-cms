<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Services\Modules\WebsiteModules;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MenuPageController extends Controller
{
    public function supplyChain(): View
    {
        return view('backend.pages_backend.menu.supply_chain');
    }

    public function inventory(): RedirectResponse
    {
        return redirect()->route('menu.supply_chain');
    }

    public function projects(): View
    {
        return view('backend.pages_backend.menu.projects');
    }

    public function websiteContent(WebsiteModules $modules): View
    {
        return $this->websiteSection($modules, 'website_content');
    }

    public function organization(WebsiteModules $modules): View
    {
        return $this->websiteSection($modules, 'organization');
    }

    public function websiteConfiguration(WebsiteModules $modules): View
    {
        return $this->websiteSection($modules, 'website_configuration');
    }

    public function engagement(WebsiteModules $modules): View
    {
        return $this->websiteSection($modules, 'engagement');
    }

    private function websiteSection(WebsiteModules $modules, string $section): View
    {
        $accessible = $modules->hubModules($section, auth()->user());

        abort_if($accessible === [], 403);

        return view('backend.pages_backend.menu.website_section', [
            'section' => $modules->sections()[$section],
            'modules' => $accessible,
        ]);
    }

    public function administration(): View
    {
        return view('backend.pages_backend.menu.administration');
    }

    /** Everything only a Super Admin may manage (API access, ...). */
    public function superAdmin(): View
    {
        abort_unless(auth()->user()?->isSuperAdmin(), 403);

        return view('backend.pages_backend.menu.super_admin');
    }
}
