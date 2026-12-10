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
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_reference')->unique(); 
            $table->foreignId('supplier_id')->constrained('suppliers');
            $table->foreignId('branch_id')->constrained('branches');
            $table->json('products')->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_total_amount', 15, 2)->nullable();
            $table->decimal('purchase_discount')->nullable();
            $table->decimal('purchase_final_total', 15, 2)->nullable(); //after discount or tax
            $table->decimal('paid_amount', 15, 2)->nullable();
            $table->decimal('balance', 15, 2)->nullable(); // Remaining balance
            $table->tinyInteger('payment_status')->nullable(); // 0=unpaid, 1=partial, 2=paid
            $table->tinyInteger('purchase_status')->nullable(); // 0=ordered, 1=received, 2=cancelled
            $table->text('notes')->nullable(); 
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->constrained('users');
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
        Schema::dropIfExists('purchases');
    }
};
