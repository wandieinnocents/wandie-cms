<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| Removes the Media Library module.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('media_files');

        DB::table('permissions')->whereIn('name', [
            'media-list', 'media-create', 'media-show', 'media-edit',
            'media-delete', 'media-restore', 'media-force-delete',
        ])->delete();

        DB::table('permission_categories')->where('id', 46)->where('name', 'Media Library')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
