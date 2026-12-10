<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Orders placed through the website checkout, their lines, and quotation requests
| sent from the website quote form. Order lines keep a copy of the product's name,
| unit and price at the time of the order, so later price changes do not alter them.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->string('company')->nullable();
            $table->string('delivery_method', 20); // delivery | pickup
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->text('notes')->nullable();
            $table->string('payment_method', 20); // cash | bank
            $table->unsignedBigInteger('subtotal');
            $table->unsignedBigInteger('delivery_fee')->default(0);
            $table->unsignedBigInteger('total');
            $table->string('status', 20)->default('pending')->index(); // pending | confirmed | processing | completed | cancelled
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('product_name');
            $table->string('product_code')->nullable();
            $table->string('unit')->nullable();
            $table->unsignedBigInteger('unit_price');      // price charged, after any discount
            $table->unsignedBigInteger('original_price');  // selling price before the discount
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('line_total');
            $table->timestamps();
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_number', 40)->unique();
            $table->string('name');
            $table->string('company')->nullable();
            $table->string('phone', 40);
            $table->string('email')->nullable();
            $table->string('request_type');
            $table->string('location')->nullable();
            $table->string('budget')->nullable();
            $table->date('preferred_date')->nullable();
            $table->text('details');
            $table->date('valid_until')->nullable();
            $table->string('status', 20)->default('new')->index(); // new | reviewing | quoted | closed
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('quotations');
    }
};
