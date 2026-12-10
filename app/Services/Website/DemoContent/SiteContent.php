<?php

namespace App\Services\Website\DemoContent;

/**
 * Site-wide content: the Projects and Contact heroes, banner and slider placements, the homepage
 * slideshow, contact details, social links and the footer.
 */
class SiteContent
{
    public static function heroes(): array
    {
        return [
            ['page' => 'projects', 'title' => 'Our Projects', 'subtitle' => 'A look at residential, commercial and agricultural projects delivered by BuildMax Contractors.'],
            ['page' => 'contact', 'title' => 'Contact Us', 'subtitle' => 'Our team is ready to help with orders, quotations and site visits.'],
        ];
    }

    /** Banner placements, matched by slug. */
    public static function bannerPlacements(): array
    {
        return [
            ['slug' => 'home-hero', 'name' => 'Home Hero'],
            ['slug' => 'home-middle', 'name' => 'Home Middle'],
            ['slug' => 'inner-page', 'name' => 'Inner Page'],
            ['slug' => 'sidebar', 'name' => 'Sidebar'],
        ];
    }

    /** Slider placements, matched by slug. */
    public static function sliderPlacements(): array
    {
        return [
            ['slug' => 'home-hero', 'name' => 'Home Hero'],
        ];
    }

    /** Homepage slideshow: sliders in the "home-hero" placement (matched by title). Images are under public/. */
    public static function homeSlides(): array
    {
        return [
            ['title' => 'Bungalow design, 3D render', 'subtitle' => 'Plans, drawings & 3D visuals', 'image' => 'assets/frontend_assets/img/gallery/p27.jpg'],
            ['title' => 'Foundation excavation & reinforcement', 'subtitle' => 'Strong ground-up substructure', 'image' => 'assets/frontend_assets/img/gallery/p21.jpg'],
            ['title' => 'Two-storey residence, structural works', 'subtitle' => 'Columns, slabs & blockwork', 'image' => 'assets/frontend_assets/img/gallery/p09.jpg'],
            ['title' => 'Roof timber framing', 'subtitle' => 'Trusses, sheets & fittings', 'image' => 'assets/frontend_assets/img/gallery/p20.jpg'],
            ['title' => 'Two-storey residence, finishing stage', 'subtitle' => 'Plaster, paint & handover', 'image' => 'assets/frontend_assets/img/gallery/p08.jpg'],
        ];
    }

    /**
     * Website Settings (group "general"): the organisation's details, also used on printed
     * documents, so only empty values are filled in.
     */
    public static function companyDetails(): array
    {
        return [
            'site_name' => 'BuildMax Contractors (U) Ltd',
            'tagline' => 'Building the future, one project at a time.',
        ];
    }

    /** Contact Information (group "contact"): email, phones, WhatsApp, address and office hours. */
    public static function contactInformation(): array
    {
        return [
            'company_email' => 'buildmaxcontractorsltd@gmail.com',
            'company_phones' => '+256 772 935519',
            'whatsapp_number' => '+256706382817',
            'company_address' => 'Abayita Ababiri, Kataba TC, Entebbe, Wakiso, Uganda',
            'office_hours' => 'Mon to Sat: 8:00am to 6:00pm',
        ];
    }

    /** Social Links (matched by platform; added only when missing). Icons are Feather names. */
    public static function socialLinks(): array
    {
        return [
            ['platform' => 'LinkedIn', 'icon' => 'linkedin', 'url' => 'https://www.linkedin.com/company/buildmaxug'],
            ['platform' => 'Facebook', 'icon' => 'facebook', 'url' => 'https://www.facebook.com/buildmaxug'],
            ['platform' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/buildmaxug'],
            ['platform' => 'X (Twitter)', 'icon' => 'twitter', 'url' => 'https://x.com/buildmaxug'],
            ['platform' => 'YouTube', 'icon' => 'youtube', 'url' => 'https://www.youtube.com/@Buildmaxug'],
        ];
    }

    /** Footer (group "footer"). */
    public static function footer(): array
    {
        return [
            'about_text' => 'A building and construction company delivering residential, commercial and industrial projects since 2021, with quality building materials ordered online and delivered to your site.',
            'copyright_text' => 'BuildMax Contractors (U) Ltd. All rights reserved.',
        ];
    }

    /**
     * Website Settings images (group "general"): the BuildMax logo as it appears in the website
     * header (logo mark + wordmark), its white version for the dark footer, and the logo mark
     * as the favicon. Files under public/, copied into uploads; only set when empty.
     */
    public static function branding(): array
    {
        return [
            'logo' => 'assets/frontend_assets/img/brand/logo-wide.png',
            'footer_logo' => 'assets/frontend_assets/img/brand/logo-wide-white.png',
            'favicon' => 'assets/frontend_assets/img/brand/logo-mark.png',
        ];
    }

    /**
     * Payment Methods, matched by slug (a method with the same name and no slug yet is adopted).
     * The website knows "cash" (cash on delivery or pickup) and "bank" (bank transfer).
     */
    public static function paymentMethods(): array
    {
        return [
            ['slug' => 'cash', 'name' => 'Cash'],
            ['slug' => 'bank', 'name' => 'Bank Transfer'],
            ['slug' => 'pesapal', 'name' => 'Pesapal (Mobile Money & Card)'],
        ];
    }

    /** General Settings > Bank Information: added only when no bank account is set yet. */
    public static function bankAccounts(): array
    {
        return [
            ['bank_name' => 'Stanbic Bank Uganda', 'account_name' => 'BuildMax Contractors (U) Ltd', 'account_number' => '[ADD ACCOUNT NUMBER]', 'branch' => '', 'swift_code' => 'SBICUGKX'],
        ];
    }
}
