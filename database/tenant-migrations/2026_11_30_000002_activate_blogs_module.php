<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Switches on the Blogs module (posts, categories) so the public /blog page and menu link show. */
return new class extends Migration
{
    public function up()
    {
        DB::table('permission_categories')->where('id', (int) config('website_modules.modules.blogs.id'))->update(['is_module_active' => 1]);
    }

    public function down()
    {
        // Left on: switching the module off again is done from the admin.
    }
};
