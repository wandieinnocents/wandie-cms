<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('price_type_id')->constrained('price_types')->cascadeOnDelete();
            $table->decimal('price', 15, 2)->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'price_type_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('product_prices');
    }
};
