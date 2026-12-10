<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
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
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_project');

        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['is_published', 'slug', 'public_summary']);
        });
    }
};
