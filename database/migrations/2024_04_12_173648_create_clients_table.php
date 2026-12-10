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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            //personal details
            $table->text("client_code")->nullable();
            $table->string('first_name')->nullable();
            $table->string("last_name")->nullable();
            $table->string("other_names")->nullable();
            $table->integer("age")->nullable();
            $table->text("email")->nullable();
            $table->string("profession")->nullable();
            $table->text("phone")->nullable();
            $table->integer("country_id")->nullable();
            $table->text("address")->nullable();
            $table->string("website")->nullable();
            $table->string("client_status")->nullable();
            $table->string("organization")->nullable();
            $table->text("client_photo")->nullable();
            $table->text("description")->nullable();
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
        Schema::dropIfExists('clients');
    }
};
