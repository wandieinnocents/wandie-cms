<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesTableSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            'Admin',
            'Super Admin',
            'Data Entrant',
        ];

        // The app always uses the `web` guard.
        Role::whereIn('name', $roles)->where('guard_name', '!=', 'web')->delete();

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role, 'guard_name' => 'web'],
                ['created_by' => 1]
            );
        }

        /*
         * Admin: all module permissions except Super Admin category (12),
         * plus activate-modules so Admins can toggle features.
         * Super Admin: full set.
         */
        $adminPermissions = Permission::where('guard_name', 'web')
            ->where('permission_category_id', '!=', 12)
            ->get();
        $activateModules = Permission::where('guard_name', 'web')
            ->where('name', 'activate-modules')
            ->first();
        if ($activateModules) {
            $adminPermissions = $adminPermissions->push($activateModules)->unique('id');
        }

        $adminRole = Role::findByName('Admin', 'web');
        $adminRole->syncPermissions($adminPermissions);

        $superAdminRole = Role::findByName('Super Admin', 'web');
        $superAdminRole->syncPermissions(Permission::where('guard_name', 'web')->get());

        $dataEntrant = Role::findByName('Data Entrant', 'web');
        $dataEntrant->syncPermissions(
            Permission::where('guard_name', 'web')
                ->whereIn('permission_category_id', [6, 7, 8, 9, 10, 11])
                ->get()
        );
    }
}
