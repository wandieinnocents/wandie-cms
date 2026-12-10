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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_email')->nullable();
            $table->string('supplier_phone')->nullable();
            $table->string('supplier_city')->nullable();
            $table->text('supplier_address')->nullable();
            $table->integer('supplier_country')->nullable();
            $table->string('supplier_organization')->nullable();
            $table->tinyInteger('supplier_status')->nullable();
            $table->text('supplier_description')->nullable();
            $table->string('supplier_website_url')->nullable();
            $table->string('supplier_image')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('suppliers');
    }
};
