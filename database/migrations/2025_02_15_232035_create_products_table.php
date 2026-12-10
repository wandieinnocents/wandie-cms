<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->nullable();
            $table->string('product_name')->nullable();
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('brand_id')->constrained('brands');
            $table->foreignId('branch_id')->constrained('branches');
            $table->foreignId('parent_product_category_id')->constrained('parent_product_categories');
            $table->foreignId('product_category_id')->constrained('product_categories');
            $table->foreignId('unit_id')->constrained('units');
            $table->date('product_created_date')->nullable();
            $table->date('product_expiry_date')->nullable();
            $table->integer('product_stock_quantity')->nullable();
            $table->integer('product_cost_price')->nullable();
            $table->integer('product_selling_price')->nullable();
            $table->tinyInteger('product_status')->nullable();
            $table->text('product_description')->nullable();
            $table->integer('product_stock_alert')->nullable();
            $table->json('product_image')->nullable();
            $table->json('product_image_gallery')->nullable();
            $table->foreignId('created_by')->constrained('users')->nullable();
            $table->foreignId('updated_by')->constrained('users')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
};
