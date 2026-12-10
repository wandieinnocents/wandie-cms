<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| Removes the Navigation Menus module, and the footer settings that are no
| longer offered (Show Newsletter Signup and Footer Columns).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('navigation_menu_items');
        Schema::dropIfExists('navigation_menus');

        DB::table('permissions')->whereIn('name', [
            'navigation-menu-list', 'navigation-menu-create', 'navigation-menu-show', 'navigation-menu-edit',
            'navigation-menu-delete', 'navigation-menu-restore', 'navigation-menu-force-delete',
        ])->delete();

        DB::table('permission_categories')->where('id', 45)->where('name', 'Navigation Menus')->delete();

        DB::table('website_settings')->where('group', 'footer')->whereIn('key', ['show_newsletter', 'footer_columns'])->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
