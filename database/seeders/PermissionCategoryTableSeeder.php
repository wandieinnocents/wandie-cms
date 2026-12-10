<?php

namespace Database\Seeders;

use App\Models\PermissionCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionCategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(){
        $categories = array(

            array('id' => '1','name' => 'Front End'),
            array('id' => '2','name' => 'Admin Dashboard'),
            array('id' => '3','name' => 'Users'),
            array('id' => '4','name' => 'Roles'),
            array('id' => '5','name' => 'Permissions'),
            array('id' => '6','name' => 'Residences'),
            array('id' => '7','name' => 'Settings'),
            array('id' => '8','name' => 'Logs'),
            array('id' => '10','name' => 'Inventory'),
            array('id' => '12','name' => 'Super Admin'),
            array('id' => '17','name' => 'Project Management'),
            array('id' => '19','name' => 'Stores'),

            // Website modules (ids 25 and up). Keep in step with config/website_modules.php.
            array('id' => '25','name' => 'Services'),
            array('id' => '26','name' => 'Testimonials'),
            array('id' => '27','name' => 'Blogs'),
            array('id' => '29','name' => 'Programs'),
            array('id' => '30','name' => 'Objectives'),
            array('id' => '31','name' => 'Team Members'),
            array('id' => '32','name' => 'Partners'),
            array('id' => '33','name' => 'FAQs'),
            array('id' => '34','name' => 'Events'),
            array('id' => '35','name' => 'Announcements'),
            array('id' => '36','name' => 'Resources'),
            array('id' => '37','name' => 'Mission & Vision'),
            array('id' => '38','name' => 'Goals'),
            array('id' => '39','name' => 'Core Values'),
            array('id' => '40','name' => 'Milestones'),
            array('id' => '41','name' => 'Impact Statistics'),
            array('id' => '42','name' => 'Departments'),
            array('id' => '43','name' => 'Areas of Operation'),
            array('id' => '44','name' => 'Website Settings'),
            array('id' => '47','name' => 'Contact Information'),
            array('id' => '48','name' => 'Social Media Links'),
            array('id' => '49','name' => 'SEO Management'),
            array('id' => '50','name' => 'Footer Management'),
            array('id' => '51','name' => 'Banners'),
            array('id' => '52','name' => 'Photo Gallery'),
            array('id' => '53','name' => 'Videos'),
            array('id' => '55','name' => 'Contact Inquiries'),
            array('id' => '57','name' => 'Volunteer Applications'),
            array('id' => '60','name' => 'Projects'),
            array('id' => '69','name' => 'Background'),
            array('id' => '75','name' => 'Sliders'),
            array('id' => '76','name' => 'Call To Action'),
            array('id' => '77','name' => 'Orders'),
            array('id' => '78','name' => 'Quotations'),
            array('id' => '79','name' => 'Hero Sections'),
            array('id' => '80','name' => 'How We Work'),
        );

        // Keep core modules on so a partial seed still has Users/Settings menus.
        $alwaysActive = [2, 3, 4, 5, 7];

        foreach ($categories as $category):
            $existing = PermissionCategory::find($category['id']);

            if ($existing) {
                // Re-running this seeder must never clobber the configured module
                // activation choices — only sync the label and force core menus on.
                $existing->name = $category['name'];
                $existing->updated_by = 1;
                if (in_array((int) $category['id'], $alwaysActive, true)) {
                    $existing->is_module_active = 1;
                }
                $existing->save();
                continue;
            }

        
            $startsActive = in_array((int) $category['id'], $alwaysActive, true) || (int) $category['id'] >= 25;

            PermissionCategory::create([
                "id" => $category['id'],
                "name" => $category['name'],
                "is_module_active" => $startsActive ? 1 : 0,
                "created_by" => 1,
                "updated_by" => 1,
            ]);
        endforeach;
    }
}
