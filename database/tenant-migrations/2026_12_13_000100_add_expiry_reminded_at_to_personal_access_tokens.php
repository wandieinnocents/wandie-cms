<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** When the site's Super Admins were warned that the token expires soon (sent once). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('personal_access_tokens', 'expiry_reminded_at')) {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->timestamp('expiry_reminded_at')->nullable()->after('expires_at');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('personal_access_tokens', 'expiry_reminded_at')) {
            Schema::table('personal_access_tokens', function (Blueprint $table) {
                $table->dropColumn('expiry_reminded_at');
            });
        }
    }
};
