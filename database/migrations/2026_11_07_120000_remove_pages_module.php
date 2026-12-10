<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('navigation_menu_items', 'page_id')) {
            Schema::table('navigation_menu_items', function (Blueprint $table) {
                $table->dropForeign(['page_id']);
                $table->dropColumn('page_id');
            });
        }

        DB::table('seo_metas')->where('seoable_type', 'App\Models\Page')->delete();

        Schema::dropIfExists('pages');

        DB::table('permissions')->whereIn('name', [
            'page-list', 'page-create', 'page-show', 'page-edit', 'page-delete', 'page-restore', 'page-force-delete',
        ])->delete();

        DB::table('permission_categories')->where('id', 24)->where('name', 'Pages')->delete();
    }

    public function down(): void
    {
        //
    }
};
