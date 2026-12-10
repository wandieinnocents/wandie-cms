<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Central: who did what on the platform (console, platform API, sign-up jobs). */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('platform_audit_logs')) {
            return;
        }

        Schema::create('platform_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('central_user_id')->nullable()->constrained('central_users')->nullOnDelete();
            $table->string('actor', 190)->nullable();   // email at the time, or "system" / "sign-up"
            $table->string('via', 20);                   // console | api | system
            $table->string('action', 100)->index();     // e.g. tenants.suspend
            $table->string('tenant_id')->nullable()->index();
            $table->json('details')->nullable();         // route parameters, never request bodies
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_audit_logs');
    }
};
