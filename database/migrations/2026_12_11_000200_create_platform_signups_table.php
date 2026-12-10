<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Central: self-service sign-ups and how their background set-up went. */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('platform_signups')) {
            return;
        }

        Schema::create('platform_signups', function (Blueprint $table) {
            $table->id();
            $table->uuid('public_id')->unique();         // what the sign-up page polls with
            $table->string('name', 120);
            $table->string('subdomain', 190);
            $table->string('email', 190);
            $table->string('status', 20)->default('pending')->index(); // pending | ready | email_failed | failed
            $table->text('error')->nullable();
            $table->string('tenant_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_signups');
    }
};
