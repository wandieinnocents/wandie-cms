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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->nullable();
            $table->foreignId('project_category_id')->constrained('project_categories');
            $table->foreignId('client_id')->constrained('clients');
            $table->foreignId('branch_id')->constrained('branches');
            $table->string('project_name')->nullable();
            $table->foreignId('project_manager_id')->nullable()->constrained('users');
            $table->json('project_staff_members')->nullable();
            $table->decimal('project_full_amount', 15, 2)->nullable()->index();
            $table->decimal('amount_paid', 15, 2)->nullable()->index();
            $table->decimal('balance', 15, 2)->nullable();
            $table->decimal('total_expenses', 15, 2)->nullable();
            $table->decimal('project_profit', 15, 2)->nullable();
            $table->dateTime('start_date')->nullable()->index();
            $table->dateTime('end_date')->nullable()->index();
            $table->boolean('completed')->default(false)->comment('false: Not completed, true: Completed')->index();
            $table->dateTime('completed_date')->nullable()->index();
            $table->integer('project_status')->nullable()->index();
            $table->integer('priority')->nullable()->index();
            $table->unsignedTinyInteger('completion_progress')->default(0)->comment('Project progress in percentage (0-100)');
            $table->text('description')->nullable();
            $table->json('project_image')->nullable();
            $table->json('project_image_gallery')->nullable();
            $table->integer('created_by');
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
        Schema::dropIfExists('projects');
    }
};
