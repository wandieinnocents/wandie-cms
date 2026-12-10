<?php

namespace App\Services\Website\DemoContent;

/**
 * Homepage content managed in the admin: the Hero Section and the Call To Action only.
 * Every other homepage section is left as it is.
 *
 * Images are paths under public/ and are copied into public/uploads when seeded.
 * Links are site paths (/services) or full URLs.
 */
class HomepageContent
{
    /** Homepage Hero Section (page_heroes, page "home"). */
    public static function hero(): array
    {
        return [
            'page' => 'home',
            'title' => 'Building Better',
            'subtitle' => 'Design · Build · Supply',
            'description' => 'Quality building materials and professional construction services from one trusted team, ordered online and delivered straight to your site.',
            // The words that rotate after the title, in order.
            'highlight_words' => 'Homes, Offices, Factories, Farms, Futures',
            'image' => 'assets/frontend_assets/img/about-home.jpg',
            'button1' => ['text' => 'Our Services', 'url' => '/services'],
            'button2' => ['text' => 'Shop Materials', 'url' => '/shop'],
        ];
    }

    /** Homepage Call To Action (call_to_actions, page "home"). */
    public static function callToAction(): array
    {
        return [
            'key' => 'home-call-to-action',
            'page' => 'home',
            'title' => 'Planning a Project?',
            'subtitle' => "Let's Build It Together.",
            'description' => 'From the first drawing to the final coat of paint, our team designs, builds and supplies every material your project needs. Get a free estimate and bill of quantities from our engineers.',
            'image' => 'assets/frontend_assets/img/gallery/p08.jpg',
            'button1' => ['text' => 'Get a Free Quote', 'url' => '/quote', 'icon' => 'file-text'],
            'button2' => ['text' => 'Shop Materials', 'url' => '/shop', 'icon' => 'shopping-bag'],
        ];
    }
}
