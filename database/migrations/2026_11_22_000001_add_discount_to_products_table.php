<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| A product can carry a discount off its selling price: a percentage or a fixed
| amount, optionally limited to a date range. No discount type means no discount.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('discount_type', 10)->nullable()->after('product_selling_price'); // percent | fixed
            $table->unsignedInteger('discount_value')->nullable()->after('discount_type');
            $table->date('discount_starts_at')->nullable()->after('discount_value');
            $table->date('discount_ends_at')->nullable()->after('discount_starts_at');
            $table->index('discount_type');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['discount_type']);
            $table->dropColumn(['discount_type', 'discount_value', 'discount_starts_at', 'discount_ends_at']);
        });
    }
};
