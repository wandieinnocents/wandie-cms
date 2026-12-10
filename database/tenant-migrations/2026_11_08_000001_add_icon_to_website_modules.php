<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = [
        'programs', 'events', 'announcements', 'download_resources', 'faqs',
        'blog_categories', 'milestones', 'departments', 'areas_of_operation', 'videos',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasColumn($tableName, 'icon')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('icon')->nullable();
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            if (Schema::hasColumn($tableName, 'icon')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('icon');
                });
            }
        }
    }
};
