<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('page_heroes', function (Blueprint $table) {
            if (! Schema::hasColumn('page_heroes', 'image_settings')) {
                // Background photo adjustments: shade, brightness, contrast, saturation, blur, zoom, focus point.
                $table->json('image_settings')->nullable()->after('image');
            }
        });
    }

    public function down()
    {
        Schema::table('page_heroes', function (Blueprint $table) {
            $table->dropColumn('image_settings');
        });
    }
};
