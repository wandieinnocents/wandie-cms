<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('statuses', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index();
            $table->string('name');
            $table->string('slug');
            $table->string('color')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_terminal')->default(false);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['type', 'slug']);
        });

        $now = now();

        DB::table('statuses')->insert([
            ['type' => 'project', 'name' => 'Planning', 'slug' => 'planning', 'color' => 'secondary', 'sort_order' => 1, 'is_default' => true, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'project', 'name' => 'Active', 'slug' => 'active', 'color' => 'success', 'sort_order' => 2, 'is_default' => false, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'project', 'name' => 'On Hold', 'slug' => 'on-hold', 'color' => 'warning', 'sort_order' => 3, 'is_default' => false, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'project', 'name' => 'Completed', 'slug' => 'completed', 'color' => 'primary', 'sort_order' => 4, 'is_default' => false, 'is_terminal' => true, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'project', 'name' => 'Cancelled', 'slug' => 'cancelled', 'color' => 'danger', 'sort_order' => 5, 'is_default' => false, 'is_terminal' => true, 'created_at' => $now, 'updated_at' => $now],

            ['type' => 'task', 'name' => 'Open', 'slug' => 'open', 'color' => 'secondary', 'sort_order' => 1, 'is_default' => true, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'task', 'name' => 'In Progress', 'slug' => 'in-progress', 'color' => 'info', 'sort_order' => 2, 'is_default' => false, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'task', 'name' => 'Review', 'slug' => 'review', 'color' => 'warning', 'sort_order' => 3, 'is_default' => false, 'is_terminal' => false, 'created_at' => $now, 'updated_at' => $now],
            ['type' => 'task', 'name' => 'Closed', 'slug' => 'closed', 'color' => 'success', 'sort_order' => 4, 'is_default' => false, 'is_terminal' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('statuses');
    }
};
