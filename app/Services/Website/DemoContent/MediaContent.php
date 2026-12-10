<?php

namespace App\Services\Website\DemoContent;

/**
 * Sample photo gallery, website projects and videos, using the company's own project photos
 * (public/assets/frontend_assets/img/gallery). Categories, albums and projects are matched by slug;
 * album photos by album + caption; videos by title.
 */
class MediaContent
{
    private const PHOTOS = 'assets/frontend_assets/img/gallery/';

    public static function galleryCategories(): array
    {
        return [
            ['slug' => 'residential', 'name' => 'Residential', 'description' => 'Homes, apartments and residences.'],
            ['slug' => 'civil-works', 'name' => 'Commercial & Civil', 'description' => 'Foundations, roads, walls and site works.'],
            ['slug' => 'agricultural', 'name' => 'Farm & Agricultural', 'description' => 'Farm buildings and animal housing.'],
            ['slug' => 'designs', 'name' => 'Designs', 'description' => 'Architectural designs and 3D renders.'],
        ];
    }

    /** Photos by album category: [file in img/gallery, caption]. Each photo is seeded as its own Photos item. */
    public static function galleryAlbums(): array
    {
        return [
            ['slug' => 'residential-projects', 'title' => 'Residential Projects', 'category' => 'residential', 'description' => 'Homes and apartments we have built.',
                'photos' => [['p01.jpg', 'Residential Apartments, Lubowa, Kigo Road'], ['p02.jpg', 'Residential House, Wakiso, Kikubampanga'], ['p05.jpg', 'Storeyed Residential House, Kisaasi'],
                    ['p08.jpg', 'Two-Storey Residence, Finishing Stage'], ['p11.jpg', 'Bungalow Nearing Completion'], ['p15.jpg', 'Gatehouse & Residence'],
                    ['p12.jpg', 'Bungalow, External Finishes'], ['p13.jpg', 'Plastered Bungalow']]],
            ['slug' => 'construction-in-progress', 'title' => 'Construction in Progress', 'category' => 'residential', 'description' => 'Our sites at work, stage by stage.',
                'photos' => [['p03.jpg', 'Blockwork, Residential House, Wakiso'], ['p09.jpg', 'Two-Storey Residence, Structural Works'], ['p10.jpg', 'Columns & Blockwork in Progress'],
                    ['p18.jpg', 'Slab Formwork & Reinforcement'], ['p19.jpg', 'Suspended Slab Casting'], ['p20.jpg', 'Roof Timber Framing'],
                    ['p04.jpg', 'Plastering Works, Residential House, Kyanja'], ['p14.jpg', 'Bungalow Under Construction'], ['p16.jpg', 'Upper-Floor Works & Scaffolding'],
                    ['p17.jpg', 'Gate & Boundary Works']]],
            ['slug' => 'civil-works', 'title' => 'Civil Works', 'category' => 'civil-works', 'description' => 'Foundations, boundary walls, roads and paving.',
                'photos' => [['p21.jpg', 'Foundation Excavation & Reinforcement'], ['p22.jpg', 'Boundary Wall Blockwork'], ['p23.jpg', 'Road Surfacing Works'],
                    ['p24.jpg', 'Site Works & Paving'], ['p25.jpg', 'Site Safety Briefing'], ['p26.jpg', 'Steel Roof Structure Installation']]],
            ['slug' => 'agricultural-projects', 'title' => 'Agricultural Projects', 'category' => 'agricultural', 'description' => 'Farm buildings in Busiika.',
                'photos' => [['p06.jpg', '500 Goat Pen, Busiika TC'], ['p07.jpg', 'Farm House, Busiika TC']]],
            ['slug' => 'house-designs', 'title' => 'House Designs', 'category' => 'designs', 'description' => 'Plans and 3D renders by our architects.',
                'photos' => [['p27.jpg', 'Bungalow Design, 3D Render'], ['p28.jpg', 'Bungalow Design, Front Elevation Render']]],
        ];
    }

    public static function projectCategories(): array
    {
        return [
            ['slug' => 'residential-buildings', 'name' => 'Residential', 'description' => 'Homes, apartments and residences.'],
            ['slug' => 'civil-and-infrastructure', 'name' => 'Civil & Infrastructure', 'description' => 'Roads, walls, foundations and site works.'],
            ['slug' => 'agricultural-buildings', 'name' => 'Agricultural', 'description' => 'Farm buildings and animal housing.'],
        ];
    }

    /** Website projects. 'image' is the cover; 'photos' (files in img/gallery) fill the project's gallery. */
    public static function projects(): array
    {
        return [
            ['slug' => 'residential-apartments-lubowa', 'title' => 'Residential Apartments, Lubowa', 'category' => 'residential-buildings', 'location' => 'Lubowa, Kigo Road',
                'progress' => 100, 'is_featured' => true, 'image' => self::PHOTOS.'p01.jpg', 'icon' => 'home',
                'summary' => 'Multi-unit residential apartments built from foundation to finishing.',
                'description' => '<p>Design and construction of residential apartments, including structural works, roofing and finishes.</p>',
                'photos' => ['p02.jpg', 'p03.jpg', 'p08.jpg', 'p09.jpg', 'p10.jpg', 'p11.jpg', 'p12.jpg', 'p13.jpg', 'p15.jpg'],
            ],
            ['slug' => 'storeyed-residence-kisaasi', 'title' => 'Storeyed Residence, Kisaasi', 'category' => 'residential-buildings', 'location' => 'Kisaasi, Kampala',
                'progress' => 100, 'is_featured' => true, 'image' => self::PHOTOS.'p05.jpg', 'icon' => 'home',
                'summary' => 'A two-storey family home with full finishing.',
                'description' => '<p>Full construction of a storeyed residence, handed over with documentation and warranties.</p>',
                'photos' => ['p04.jpg', 'p14.jpg', 'p16.jpg', 'p18.jpg', 'p19.jpg', 'p20.jpg'],
            ],
            ['slug' => 'goat-pen-and-farm-house-busiika', 'title' => 'Goat Pen & Farm House, Busiika', 'category' => 'agricultural-buildings', 'location' => 'Busiika TC',
                'progress' => 100, 'is_featured' => false, 'image' => self::PHOTOS.'p06.jpg', 'icon' => 'sun',
                'summary' => 'A 500 goat pen and farm house built to a clear budget.',
                'description' => '<p>Design and construction of animal housing and a farm house for a commercial goat farm.</p>',
                'photos' => ['p07.jpg'],
            ],
            ['slug' => 'road-surfacing-and-site-works', 'title' => 'Road Surfacing & Site Works', 'category' => 'civil-and-infrastructure', 'location' => 'Wakiso',
                'progress' => 80, 'is_featured' => false, 'image' => self::PHOTOS.'p23.jpg', 'icon' => 'map',
                'summary' => 'Road surfacing, paving and boundary wall works.',
                'description' => '<p>Civil works including road surfacing, paving and boundary walls.</p>',
                'photos' => ['p21.jpg', 'p22.jpg', 'p24.jpg', 'p25.jpg', 'p26.jpg', 'p17.jpg'],
            ],
        ];
    }

    public static function videoCategories(): array
    {
        return [
            ['slug' => 'project-tours', 'name' => 'Project Tours', 'description' => 'Walk through our completed projects.'],
            ['slug' => 'building-tips', 'name' => 'Building Tips', 'description' => 'Short videos with practical advice.'],
        ];
    }

    /** Videos link to the company channel until real video links are added in the admin. */
    public static function videos(): array
    {
        return [
            ['title' => 'Tour: Two-Storey Residence', 'category' => 'project-tours', 'video_url' => 'https://youtube.com/@buildmaxug', 'thumbnail' => self::PHOTOS.'p08.jpg', 'is_featured' => true,
                'description' => 'A walk through a finished two-storey residence.'],
            ['title' => 'How We Cast a Suspended Slab', 'category' => 'building-tips', 'video_url' => 'https://youtube.com/@buildmaxug', 'thumbnail' => self::PHOTOS.'p19.jpg', 'is_featured' => false,
                'description' => 'Formwork, reinforcement and casting, step by step.'],
        ];
    }
}
