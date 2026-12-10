<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Sliders are images only, with no button. Removes the button columns where an earlier version
| of 2026_11_19_000011 created them.
*/
return new class extends Migration
{
    public function up(): void
    {
        foreach (['button_text', 'button_url'] as $column) {
            if (Schema::hasColumn('sliders', $column)) {
                Schema::table('sliders', function (Blueprint $table) use ($column) {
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
