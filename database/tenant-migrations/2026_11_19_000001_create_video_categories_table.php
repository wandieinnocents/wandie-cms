<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('image', 2048)->nullable();
            $table->text('description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        // Nullable so videos made before categories existed stay valid; the form requires one.
        Schema::table('videos', function (Blueprint $table) {
            $table->foreignId('video_category_id')->nullable()->after('title')
                ->constrained('video_categories')->restrictOnDelete();
        });

        // Turn the old free-text category on each video into a real category.
        $now = now();
        $names = DB::table('videos')->whereNotNull('category')->where('category', '!=', '')
            ->distinct()->pluck('category');

        foreach ($names as $name) {
            $name = trim($name);
            $baseSlug = Str::slug($name) ?: 'category';
            $slug = $baseSlug;
            for ($i = 2; DB::table('video_categories')->where('slug', $slug)->exists(); $i++) {
                $slug = $baseSlug.'-'.$i;
            }

            $categoryId = DB::table('video_categories')->insertGetId([
                'name' => $name,
                'slug' => $slug,
                'is_active' => true,
                'sort_order' => 0,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('videos')->whereRaw('TRIM(category) = ?', [$name])->update(['video_category_id' => $categoryId]);
        }

        Schema::table('videos', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('videos', function (Blueprint $table) {
            $table->string('category')->nullable()->after('thumbnail');
        });

        DB::table('videos')->update([
            'category' => DB::raw('(select name from video_categories where video_categories.id = videos.video_category_id)'),
        ]);

        Schema::table('videos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('video_category_id');
        });

        Schema::dropIfExists('video_categories');
    }
};
