<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| Removes the Redirect Management module and the middleware data behind it.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('redirects');

        DB::table('permissions')->whereIn('name', [
            'redirect-list', 'redirect-create', 'redirect-show', 'redirect-edit',
            'redirect-delete', 'redirect-restore', 'redirect-force-delete',
        ])->delete();

        DB::table('permission_categories')->where('id', 54)->where('name', 'Redirect Management')->delete();

        // The redirect rules were cached for the site-wide middleware.
        Cache::forget('website_redirects');

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
