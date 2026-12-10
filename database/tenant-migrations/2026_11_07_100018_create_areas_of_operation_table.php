<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('areas_of_operation', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            // Geography lives in the CENTRAL database: plain ids, no cross-database foreign keys.
            $table->unsignedBigInteger('country_id')->nullable()->index();
            $table->unsignedBigInteger('district_id')->nullable()->index();
            $table->text('description')->nullable();
            $table->string('map_url', 2048)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('areas_of_operation');
    }
};
