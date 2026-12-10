<?php

namespace App\Services\Website\DemoContent;

/** Sample testimonials (matched by author_name + organization). */
class TestimonialsContent
{
    public static function testimonials(): array
    {
        return [
            ['author_name' => 'Grace Nakato', 'author_title' => 'Homeowner', 'organization' => 'Kisaasi', 'rating' => 5, 'is_featured' => true,
                'quote' => 'BuildMax built our storeyed home from the foundation to the finishing. The site was well run, they kept us updated every week and handed over on time.'],
            ['author_name' => 'David Ssemwogerere', 'author_title' => 'Project Manager', 'organization' => 'Span Contractors Ltd', 'rating' => 5, 'is_featured' => true,
                'quote' => 'We order cement, iron sheets and steel from BuildMax for several sites. Prices are fair, deliveries arrive when promised and the materials are genuine.'],
            ['author_name' => 'Ruth Achieng', 'author_title' => 'Farm Owner', 'organization' => 'Busiika', 'rating' => 5, 'is_featured' => false,
                'quote' => 'They designed and built our goat pen and farm house to a clear budget. Practical advice, neat work and a team that listens.'],
            ['author_name' => 'Peter Okello', 'author_title' => 'Facilities Officer', 'organization' => 'HL Construction Ltd', 'rating' => 4, 'is_featured' => false,
                'quote' => 'Good communication and quality workmanship on the boundary wall and paving works. We would work with them again.'],
        ];
    }
}
