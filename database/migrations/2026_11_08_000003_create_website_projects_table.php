<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('image', 2048)->nullable();
            $table->string('icon')->nullable();
            $table->string('location')->nullable();
            $table->string('progress')->default('ongoing')->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('partner_website_project', function (Blueprint $table) {
            $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
            $table->foreignId('website_project_id')->constrained('website_projects')->cascadeOnDelete();
            $table->primary(['partner_id', 'website_project_id']);
        });

        // The website listing that was added to the business projects table is replaced by this one.
        Schema::dropIfExists('partner_project');

        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['is_published', 'slug', 'public_summary']);
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->boolean('is_published')->default(false)->index();
            $table->string('slug')->nullable()->unique();
            $table->text('public_summary')->nullable();
        });

        Schema::create('partner_project', function (Blueprint $table) {
            $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->primary(['partner_id', 'project_id']);
        });

        Schema::dropIfExists('partner_website_project');
        Schema::dropIfExists('website_projects');
    }
};
