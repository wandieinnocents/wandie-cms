<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_categories', function (Blueprint $table) {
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

        Schema::table('download_resources', function (Blueprint $table) {
            $table->foreignId('resource_category_id')->nullable()->after('description')
                ->constrained('resource_categories')->restrictOnDelete();
            $table->string('featured_image', 2048)->nullable()->after('resource_category_id');
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('download_resources', function (Blueprint $table) {
            $table->string('category')->nullable()->after('description');
            $table->dropConstrainedForeignId('resource_category_id');
            $table->dropColumn('featured_image');
        });

        Schema::dropIfExists('resource_categories');
    }
};
