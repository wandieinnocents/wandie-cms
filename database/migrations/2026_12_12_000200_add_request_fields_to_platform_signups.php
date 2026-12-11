<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sites created from the console or the platform API also wait for approval, so a
 * request keeps what the site needs once approved: who asked, the Super Admin's name
 * and (encrypted, wiped after provisioning) password, a custom domain and whether to
 * email the sign-in details.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_signups', function (Blueprint $table) {
            if (! Schema::hasColumn('platform_signups', 'source')) {
                $table->string('source', 20)->default('self_service')->after('status'); // self_service | console | api
                $table->foreignId('requested_by')->nullable()->after('source')->constrained('central_users')->nullOnDelete();
                $table->string('admin_name', 120)->nullable()->after('email');
                $table->text('admin_password')->nullable()->after('admin_name');
                $table->string('custom_domain', 190)->nullable()->after('subdomain');
                $table->boolean('send_credentials')->default(true)->after('admin_password');
            }
        });
    }

    public function down(): void
    {
        Schema::table('platform_signups', function (Blueprint $table) {
            if (Schema::hasColumn('platform_signups', 'source')) {
                $table->dropConstrainedForeignId('requested_by');
                $table->dropColumn(['source', 'admin_name', 'admin_password', 'custom_domain', 'send_credentials']);
            }
        });
    }
};
