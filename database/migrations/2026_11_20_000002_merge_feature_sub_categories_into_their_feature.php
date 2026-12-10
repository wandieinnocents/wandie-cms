<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/*
| Each website feature is now one permission category and one switch on Activate
| Modules: a feature's categories, sub categories or placements move into the
| feature's own category (e.g. Event Categories into Events, Slider Placements into
| Sliders). Roles keep every permission they already had.
*/
return new class extends Migration
{
    /** Old category id => the feature's category id. */
    private const MOVE = [
            64 => 25,
            28 => 27,
            67 => 29,
            70 => 27,
            63 => 60,
            68 => 31,
            71 => 32,
            72 => 33,
            66 => 34,
            61 => 36,
            73 => 51,
            74 => 75,
            62 => 52,
            65 => 53,
    ];

    public function up(): void
    {
        foreach (self::MOVE as $old => $feature) {
            DB::table('permissions')->where('permission_category_id', $old)->update(['permission_category_id' => $feature]);
            DB::table('permission_categories')->where('id', $old)->delete();
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        //
    }
};
