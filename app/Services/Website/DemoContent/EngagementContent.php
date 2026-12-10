<?php

namespace App\Services\Website\DemoContent;

/**
 * Sample partners, FAQs, events, announcements and resource categories.
 * Categories and events are matched by slug; partners by name; FAQs by question;
 * announcements by title. Icons are Feather names.
 */
class EngagementContent
{
    public static function partnerCategories(): array
    {
        return [
            ['slug' => 'clients', 'name' => 'Clients', 'description' => 'Organisations we have built for.'],
            ['slug' => 'suppliers', 'name' => 'Suppliers', 'description' => 'Manufacturers whose materials we stock.'],
            ['slug' => 'financial-partners', 'name' => 'Financial Partners', 'description' => 'Banks and financial institutions we work with.'],
        ];
    }

    public static function partners(): array
    {
        return [
            ['name' => 'Span Contractors Ltd', 'category' => 'clients', 'partner_type' => 'Client', 'description' => 'Construction company supplied with building materials.'],
            ['name' => 'TotalEnergies Uganda', 'category' => 'clients', 'partner_type' => 'Client', 'description' => 'Client for construction works.'],
            ['name' => 'HL Construction Ltd', 'category' => 'clients', 'partner_type' => 'Client', 'description' => 'Construction partner on site works.'],
            ['name' => 'Stanbic Bank Uganda', 'category' => 'financial-partners', 'partner_type' => 'Banker', 'description' => 'Our primary banker, providing project financing and cash management.'],
            ['name' => 'Hima Cement', 'category' => 'suppliers', 'partner_type' => 'Supplier', 'description' => 'Cement supplier.'],
            ['name' => 'Roofings', 'category' => 'suppliers', 'partner_type' => 'Supplier', 'description' => 'Roofing sheets and steel supplier.'],
        ];
    }

    public static function faqCategories(): array
    {
        return [
            ['slug' => 'orders-and-delivery', 'name' => 'Orders & Delivery', 'description' => 'Ordering materials and site delivery.'],
            ['slug' => 'payments', 'name' => 'Payments', 'description' => 'How to pay for orders and projects.'],
            ['slug' => 'construction-services', 'name' => 'Construction Services', 'description' => 'Working with us on a building project.'],
        ];
    }

    public static function faqs(): array
    {
        return [
            ['category' => 'orders-and-delivery', 'question' => 'Do you deliver materials to my site?', 'answer' => 'Yes. We deliver to sites in Kampala, Wakiso, Entebbe and Mukono. You can also collect your order free of charge from our yard at Kataba TC.'],
            ['category' => 'orders-and-delivery', 'question' => 'How soon will my order arrive?', 'answer' => 'Most orders placed before midday are delivered the same day or the next working day.'],
            ['category' => 'payments', 'question' => 'How can I pay?', 'answer' => 'Pay cash on delivery or pickup, or by bank transfer. Our bank details are shown at checkout.'],
            ['category' => 'payments', 'question' => 'Do you offer prices for bulk orders?', 'answer' => 'Yes. Contractors buying in quantity can request a quotation for bulk prices.'],
            ['category' => 'construction-services', 'question' => 'Can you help me design my house?', 'answer' => 'Yes. Our architects prepare plans, 3D renders and a bill of quantities, then our team can build it for you.'],
            ['category' => 'construction-services', 'question' => 'Do you build in phases?', 'answer' => 'Yes. We can build foundation, walling, roofing and finishing as separate phases to suit your budget.'],
        ];
    }

    public static function eventCategories(): array
    {
        return [
            ['slug' => 'open-days', 'name' => 'Open Days', 'description' => 'Visit our yard and meet the team.'],
            ['slug' => 'workshops', 'name' => 'Workshops', 'description' => 'Practical sessions for builders and homeowners.'],
        ];
    }

    public static function events(): array
    {
        return [
            ['slug' => 'buildmax-open-day-2027', 'title' => 'BuildMax Open Day', 'category' => 'open-days', 'venue' => 'BuildMax Yard, Kataba TC, Entebbe Road',
                'start_at' => '2027-02-13 09:00:00', 'end_at' => '2027-02-13 16:00:00', 'image' => 'assets/frontend_assets/img/gallery/p24.jpg',
                'summary' => 'See our materials, meet our engineers and get advice on your building project.',
                'description' => '<p>Join us for a day of free advice, product demonstrations and special prices on building materials.</p>'],
            ['slug' => 'home-builders-workshop-2027', 'title' => "Home Builder's Workshop", 'category' => 'workshops', 'venue' => 'BuildMax Office, Kataba TC',
                'start_at' => '2027-03-20 10:00:00', 'end_at' => '2027-03-20 13:00:00', 'image' => 'assets/frontend_assets/img/gallery/p27.jpg',
                'summary' => 'Plan your home with our architects: budgets, plans and phased building.',
                'description' => '<p>A practical session for families planning to build: choosing a plan, estimating costs and building in phases.</p>'],
        ];
    }

    public static function announcements(): array
    {
        return [
            ['title' => 'Delivery now available in Mukono', 'is_pinned' => true, 'content' => 'Site delivery of building materials now reaches Mukono and the surrounding areas.'],
            ['title' => 'Holiday opening hours', 'is_pinned' => false, 'content' => 'Our yard and office will close early on public holidays. Online orders are delivered on the next working day.'],
        ];
    }

    /** Resource categories. Resources need a file upload, so they are added in the admin. */
    public static function resourceCategories(): array
    {
        return [
            ['slug' => 'price-lists', 'name' => 'Price Lists', 'description' => 'Current prices for building materials.'],
            ['slug' => 'company-profile', 'name' => 'Company Profile', 'description' => 'About BuildMax Contractors.'],
            ['slug' => 'building-guides', 'name' => 'Building Guides', 'description' => 'Guides for planning and building.'],
        ];
    }
}
