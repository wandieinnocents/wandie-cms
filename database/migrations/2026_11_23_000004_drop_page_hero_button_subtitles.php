<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Hero Section buttons have no subtitle. Removes the columns where an earlier version of
| 2026_11_23_000002 added them.
*/
return new class extends Migration
{
    public function up(): void
    {
        foreach (['button1_subtitle', 'button2_subtitle'] as $column) {
            if (Schema::hasColumn('page_heroes', $column)) {
                Schema::table('page_heroes', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }
    }

    public function down(): void
    {
        //
    }
};
