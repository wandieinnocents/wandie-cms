<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop existing columns
            $table->dropColumn(['name', 'email_verified_at']);

            // Add new columns
            $table->string('first_name');
            $table->string('last_name');
            $table->string('username')->unique();
            $table->string('phone')->nullable();
            $table->smallInteger('staff_position_id')->nullable();
            $table->string('photo')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('pin', 15);
            $table->smallInteger('security_question_id')->nullable();
            $table->string('security_answer')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert changes - drop new columns
            $table->dropColumn([
                'first_name',
                'last_name',
                'username',
                'phone',
                'staff_position_id',
                'photo',
                'expiry_date',
                'pin',
                'security_question_id',
                'security_answer',
                'created_by',
                'updated_by',
                'last_login_at',
                'deleted_at'
            ]);

            // Restore original columns only if they don't exist
            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }
        });
    }
};
