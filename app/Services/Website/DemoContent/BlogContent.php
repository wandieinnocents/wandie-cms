<?php

namespace App\Services\Website\DemoContent;

/** Sample blog categories, sub categories and posts (all matched by slug). */
class BlogContent
{
    public static function categories(): array
    {
        return [
            ['slug' => 'building-tips', 'name' => 'Building Tips', 'description' => 'Practical advice for planning and building your project.'],
            ['slug' => 'materials-guide', 'name' => 'Materials Guide', 'description' => 'How to choose the right building materials.'],
            ['slug' => 'company-news', 'name' => 'Company News', 'description' => 'Updates from BuildMax Contractors.'],
        ];
    }

    public static function subCategories(): array
    {
        return [
            ['slug' => 'foundations', 'name' => 'Foundations', 'category' => 'building-tips', 'description' => 'Getting the ground work right.'],
            ['slug' => 'roofing-tips', 'name' => 'Roofing', 'category' => 'building-tips', 'description' => 'Roof structures, sheets and gutters.'],
            ['slug' => 'cement-and-concrete', 'name' => 'Cement & Concrete', 'category' => 'materials-guide', 'description' => 'Cement grades, mixes and curing.'],
            ['slug' => 'paints-and-finishes', 'name' => 'Paints & Finishes', 'category' => 'materials-guide', 'description' => 'Choosing paints and surface finishes.'],
        ];
    }

    public static function posts(): array
    {
        return [
            ['slug' => 'choosing-the-right-cement-for-your-project', 'title' => 'Choosing the Right Cement for Your Project',
                'category' => 'materials-guide', 'sub_category' => 'cement-and-concrete', 'published_at' => '2026-10-06', 'is_featured' => true,
                'image' => 'assets/frontend_assets/img/products/cem-01.jpg',
                'excerpt' => 'When to use 42.5N and when 32.5R cement is enough, and how to store bags on site.',
                'content' => '<p>Not all cement is the same. Grade 42.5N gains strength faster and is the right choice for structural concrete: foundations, columns, beams and slabs.</p><p>Grade 32.5R is economical and works well for mortar, plastering and blockwork, where very high early strength is not needed.</p><p>Whichever you use, keep bags off the ground and covered, and use them within a few weeks of delivery.</p>'],
            ['slug' => 'five-steps-to-a-strong-foundation', 'title' => 'Five Steps to a Strong Foundation',
                'category' => 'building-tips', 'sub_category' => 'foundations', 'published_at' => '2026-10-20', 'is_featured' => false,
                'image' => 'assets/frontend_assets/img/gallery/p21.jpg',
                'excerpt' => 'From soil checks to curing: what a sound foundation needs before the first block is laid.',
                'content' => '<p>Every good building starts below ground. A strong foundation needs:</p><ol><li>A soil check to choose the right foundation type.</li><li>Accurate setting out.</li><li>Correctly sized and tied reinforcement.</li><li>Concrete of the right mix, placed and compacted well.</li><li>Proper curing, keeping the concrete moist for at least seven days.</li></ol>'],
            ['slug' => 'buildmax-expands-delivery-to-mukono', 'title' => 'BuildMax Expands Delivery to Mukono',
                'category' => 'company-news', 'sub_category' => null, 'published_at' => '2026-11-03', 'is_featured' => false,
                'image' => 'assets/frontend_assets/img/gallery/p24.jpg',
                'excerpt' => 'Site delivery of building materials now reaches Mukono and the surrounding areas.',
                'content' => '<p>We now deliver building materials to sites in Mukono and nearby areas, in addition to Kampala, Wakiso and Entebbe.</p><p>Place your order online or call our team to arrange delivery.</p>'],
        ];
    }
}
