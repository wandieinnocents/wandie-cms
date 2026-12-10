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
        Schema::create('volunteer_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId("client_id")->constrained('clients')->nullable();            
            $table->string("position")->nullable(); 
            $table->date("start_date")->nullable(); 
            $table->date("end_date")->nullable(); 
            $table->string("employer_name")->nullable();  
            $table->string("employer_city")->nullable();  
            $table->integer("employer_country")->nullable();  
            $table->text("volunteer_roles_description")->nullable();   // text
            $table->json("volunteer_tasks")->nullable();  // capture tasks, add and delete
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
        Schema::dropIfExists('volunteer_histories');
    }
};
