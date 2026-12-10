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
        Schema::create('education_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId("client_id")->constrained('clients')->nullable();            
            $table->text("institution")->nullable();  
            $table->integer("education_level")->nullable(); 
            $table->date("start_date")->nullable(); 
            $table->date("end_date")->nullable(); 
            $table->string("city")->nullable();  
            $table->integer("country")->nullable();  
            $table->text("description")->nullable();  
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
        Schema::dropIfExists('education_histories');
    }
};
