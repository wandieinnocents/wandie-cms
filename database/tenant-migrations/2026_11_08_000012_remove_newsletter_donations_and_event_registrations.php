<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

/*
| Removes the Newsletter Subscribers, Donations and Event Registrations modules.
|
| Their create-table migrations were deleted from the project, so a fresh install
| never makes these tables. This cleans up databases that already have them.
*/
return new class extends Migration
{
    private array $removedMigrations = [
        '2026_11_07_100027_create_newsletter_subscribers_table',
        '2026_11_07_100029_create_donations_table',
        '2026_11_07_100030_create_event_registrations_table',
    ];

    public function up(): void
    {
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('newsletter_subscribers');

        // Event settings that only controlled the registration form.
        foreach (['registration_enabled', 'capacity', 'registration_deadline'] as $column) {
            if (Schema::hasColumn('events', $column)) {
                Schema::table('events', function (Blueprint $table) use ($column) {
                    $table->dropColumn($column);
                });
            }
        }

        $permissions = [];
        foreach (['newsletter-subscriber', 'donation', 'event-registration'] as $prefix) {
            foreach (['list', 'create', 'show', 'edit', 'delete', 'restore', 'force-delete'] as $action) {
                $permissions[] = $prefix.'-'.$action;
            }
        }
        DB::table('permissions')->whereIn('name', $permissions)->delete();

        DB::table('permission_categories')->whereIn('id', [56, 58, 59])
            ->whereIn('name', ['Newsletter Subscribers', 'Donations', 'Event Registrations'])
            ->delete();

        // The deleted migration files should not be listed as run.
        DB::table('migrations')->whereIn('migration', $this->removedMigrations)->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
