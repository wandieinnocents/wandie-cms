<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('website_project_activities', 'project_activities');
    }

    public function down(): void
    {
        Schema::rename('project_activities', 'website_project_activities');
    }
};
