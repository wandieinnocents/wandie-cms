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
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->text("transaction_reference")->nullable();
            $table->string("customer_full_name")->nullable();
            $table->string("customer_phone_number")->nullable();
            $table->float("customer_amount")->nullable();
            $table->string("customer_email")->nullable();
            $table->string("payment_status")->nullable();
            $table->string("payment_type")->nullable();
            $table->string("customer_message")->nullable();
            $table->string('payment_options')->nullable();
            $table->string('currency')->nullable();
            $table->foreignId("created_by")->constrained('users')->onDelete('cascade')->nullable();
            $table->foreignId("updated_by")->constrained('users')->onDelete('cascade')->nullable();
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
        Schema::dropIfExists('customer_payments');
    }
};
