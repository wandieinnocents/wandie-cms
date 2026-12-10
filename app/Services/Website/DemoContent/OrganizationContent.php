<?php

namespace App\Services\Website\DemoContent;

/**
 * Sample About Us organisation content: departments (by slug), history and milestones (by title),
 * impact statistics (by label) and areas of operation (by name). Icons are Feather names.
 */
class OrganizationContent
{
    public static function departments(): array
    {
        return [
            ['slug' => 'construction', 'name' => 'Construction', 'icon' => 'tool', 'description' => 'Builds residential, commercial and industrial projects.'],
            ['slug' => 'design-and-engineering', 'name' => 'Design & Engineering', 'icon' => 'pen-tool', 'description' => 'Architectural plans, structural design and bills of quantities.'],
            ['slug' => 'hardware-and-supplies', 'name' => 'Hardware & Supplies', 'icon' => 'package', 'description' => 'Sells and delivers building materials to sites.'],
            ['slug' => 'finance-and-administration', 'name' => 'Finance & Administration', 'icon' => 'briefcase', 'description' => 'Accounts, procurement and client services.'],
        ];
    }

    public static function milestones(): array
    {
        return [
            ['year' => '2021', 'title' => 'BuildMax Contractors founded', 'icon' => 'flag', 'description' => 'Incorporated in Uganda with a vision to raise the standard of construction.'],
            ['year' => '2022', 'title' => 'First residential apartments completed', 'icon' => 'home', 'description' => 'Delivered residential apartments in Lubowa on Kigo Road.'],
            ['year' => '2023', 'title' => 'Agricultural projects begin', 'icon' => 'sun', 'description' => 'Built a 500 goat pen and farm house in Busiika.'],
            ['year' => '2025', 'title' => 'Online hardware store launched', 'icon' => 'shopping-cart', 'description' => 'Customers can now order building materials online for site delivery.'],
        ];
    }

    public static function impactStatistics(): array
    {
        return [
            ['label' => 'Year Founded', 'value' => '2021', 'suffix' => null, 'icon' => 'calendar'],
            ['label' => 'Years of Experience', 'value' => '3', 'suffix' => '+', 'icon' => 'award'],
            ['label' => 'Core Services', 'value' => '7', 'suffix' => null, 'icon' => 'tool'],
            ['label' => 'Sectors: Residential, Commercial, Industrial', 'value' => '3', 'suffix' => null, 'icon' => 'layers'],
        ];
    }

    public static function areasOfOperation(): array
    {
        return [
            ['name' => 'Wakiso', 'icon' => 'map-pin', 'description' => 'Head office at Kataba TC, Entebbe Road.'],
            ['name' => 'Kampala', 'icon' => 'map-pin', 'description' => 'Residential and commercial projects across the city.'],
            ['name' => 'Entebbe', 'icon' => 'map-pin', 'description' => 'Projects and materials delivery around Entebbe.'],
            ['name' => 'Mukono', 'icon' => 'map-pin', 'description' => 'Materials delivery and selected projects.'],
        ];
    }
}
