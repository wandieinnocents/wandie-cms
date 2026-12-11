<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Central: self-service sign-ups wait for a platform admin's approval before the site
| is created (status awaiting_approval, then pending/ready, or rejected). Keeps who
| reviewed the request, when, the plan given and the note (e.g. why it was rejected).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('platform_signups', function (Blueprint $table) {
            if (! Schema::hasColumn('platform_signups', 'plan')) {
                $table->string('plan', 50)->nullable()->after('email');
            }
            if (! Schema::hasColumn('platform_signups', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()->after('ip_address');
            }
            if (! Schema::hasColumn('platform_signups', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
            if (! Schema::hasColumn('platform_signups', 'review_note')) {
                $table->text('review_note')->nullable()->after('reviewed_at');
            }
        });
    }

    public function down(): void
    {
        foreach (['plan', 'reviewed_by', 'reviewed_at', 'review_note'] as $column) {
            if (Schema::hasColumn('platform_signups', $column)) {
                Schema::table('platform_signups', fn (Blueprint $table) => $table->dropColumn($column));
            }
        }
    }
};
