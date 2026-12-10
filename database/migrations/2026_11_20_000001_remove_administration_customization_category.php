<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/*
| The Administration Customization permission category (11) is no longer a module of
| its own. Its permissions (staff positions, clients, suppliers, branches, payment
| methods) move to Settings (7); roles keep every permission they already had.
*/
return new class extends Migration
{
    public function up(): void
    {
        DB::table('permissions')->where('permission_category_id', 11)->update(['permission_category_id' => 7]);
        DB::table('permission_categories')->where('id', 11)->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
