<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('parent_product_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('parent_product_categories', 'parent_product_category_image')) {
                $table->string('parent_product_category_image')->nullable()->after('parent_product_category_name');
            }
        });

        Schema::table('product_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('product_categories', 'product_category_image')) {
                $table->string('product_category_image')->nullable()->after('product_category_name');
            }
        });
    }

    public function down()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('product_category_image');
        });

        Schema::table('parent_product_categories', function (Blueprint $table) {
            $table->dropColumn('parent_product_category_image');
        });
    }
};
