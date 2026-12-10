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
        Schema::create('product_stock_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products'); 
            $table->foreignId('branch_id')->constrained('branches'); 
            $table->integer('system_stock'); // System Stock
            $table->integer('physical_stock'); // Physical Stock
            $table->integer('variance'); // Difference
            $table->integer('adjusted_stock'); // Final Stock after adjustment
            $table->string('adjustment_reason')->nullable(); 
            $table->text('reconciliation_notes')->nullable(); 
            $table->integer('adjustment_type')->nullable(); //addition/subtraction
            $table->date('reconciliation_date')->nullable();
            $table->foreignId('reconciled_by')->constrained('users');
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
        Schema::dropIfExists('product_stock_reconciliations');
    }
};
