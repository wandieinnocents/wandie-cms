<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('banner_placements', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Nullable so the column can be added to existing banners; the form requires one.
        Schema::table('banners', function (Blueprint $table) {
            $table->foreignId('banner_placement_id')->nullable()->after('subtitle')
                ->constrained('banner_placements')->restrictOnDelete();
            $table->text('description')->nullable()->after('subtitle');
        });

        // Existing banners keep their placement: each old fixed value they use becomes a placement.
        // (The default placement list is supplied by WebsiteDemoDataSeeder, not here.)
        $now = now();
        $legacy = ['home_hero' => 'Home Hero', 'home_middle' => 'Home Middle', 'inner_page' => 'Inner Page', 'sidebar' => 'Sidebar'];
        $used = DB::table('banners')->whereNotNull('placement')->distinct()->pluck('placement');
        $order = 0;
        foreach ($used as $value) {
            $placementId = DB::table('banner_placements')->insertGetId([
                'name' => $legacy[$value] ?? ucwords(str_replace('_', ' ', $value)),
                'slug' => str_replace('_', '-', $value),
                'is_active' => true,
                'sort_order' => $order++,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('banners')->where('placement', $value)->update(['banner_placement_id' => $placementId]);
        }

        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn('placement');
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('placement')->nullable()->after('button_url');
        });

        DB::table('banners')->update([
            'placement' => DB::raw("(select replace(slug, '-', '_') from banner_placements where banner_placements.id = banners.banner_placement_id)"),
        ]);

        Schema::table('banners', function (Blueprint $table) {
            $table->dropConstrainedForeignId('banner_placement_id');
            $table->dropColumn('description');
        });

        Schema::dropIfExists('banner_placements');
    }
};
