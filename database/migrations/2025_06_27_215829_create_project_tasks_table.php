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
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->string('project_task_name')->nullable();
            $table->foreignId('project_task_category_id')->constrained('project_task_categories');
            $table->text('description')->nullable();
            $table->json('assigned_to')->nullable()->comment('array of user ids assigned to the task');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->integer('status')->default(1);
            $table->integer('priority')->default(1);
            $table->unsignedTinyInteger('progress')->default(0)->comment('Task progress in percentage (0-100)');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('project_tasks');
    }
};
