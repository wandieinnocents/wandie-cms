<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        //  PERMISSIONS
        $permissions = [

            //======================= Front End //permission_category_id = "1" =======================
            ['name' => 'view-homepage-frontend', 'permission_category_id' => '1', 'description' => 'View Homepage Frontend', 'guard_name' => 'web',  'long_description' => 'Viewing homepage frontend functionality'],
            ['name' => 'view-contact-frontend', 'permission_category_id' => '1', 'description' => 'View contact Frontend', 'guard_name' => 'web',  'long_description' => ''],

            // backend permissions
            //======================= Admin dashboard //permission_category_id = "2" =======================
            ['name' => 'admin-dashboard-list', 'permission_category_id' => '2', 'description' => 'View Admin Dashboard', 'guard_name' => 'web',  'long_description' => ''],
            // ['name' => 'admin-dashboard-counter-statistics', 'permission_category_id' => '2', 'description' => 'Dashboard  admin statistics', 'guard_name' => 'web',  'long_description' => ''],
            // ['name' => 'admin-dashboard-graphs', 'permission_category_id' => '2', 'description' => 'Dashboard admin graphs', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Users //permission_category_id = "3" =======================
            ['name' => 'user-create', 'permission_category_id' => '3', 'description' => 'Add User', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'user-list', 'permission_category_id' => '3', 'description' => 'View All Users', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'user-show', 'permission_category_id' => '3', 'description' => 'Show  User', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'user-edit', 'permission_category_id' => '3', 'description' => 'Edit User', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'user-delete', 'permission_category_id' => '3', 'description' => 'Delete User', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Roles //permission_category_id = "4" =======================
            ['name' => 'role-create', 'permission_category_id' => '4', 'description' => 'Add Role', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'role-list', 'permission_category_id' => '4', 'description' => 'View All Role', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'role-show', 'permission_category_id' => '4', 'description' => 'Show  Role', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'role-edit', 'permission_category_id' => '4', 'description' => 'Edit Role', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'role-delete', 'permission_category_id' => '4', 'description' => 'Delete Role', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Permissions //permission_category_id = "5" =======================
            ['name' => 'permission-create', 'permission_category_id' => '5', 'description' => 'Add permission', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'permission-list', 'permission_category_id' => '5', 'description' => 'View All permission', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'permission-show', 'permission_category_id' => '5', 'description' => 'Show  permission', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'permission-edit', 'permission_category_id' => '5', 'description' => 'Edit permission', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'permission-delete', 'permission_category_id' => '5', 'description' => 'Delete permission', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Residences //permission_category_id = "6" =======================
            ['name' => 'country-create', 'permission_category_id' => '6', 'description' => 'Add country', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'country-list', 'permission_category_id' => '6', 'description' => 'View all countries', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'country-show', 'permission_category_id' => '6', 'description' => 'Show  country', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'country-edit',  'permission_category_id' => '6', 'description' => 'Edit country', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'country-delete', 'permission_category_id' => '6', 'description' => 'Delete country', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'district-create', 'permission_category_id' => '6', 'description' => 'Add district', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'district-list',  'permission_category_id' => '6', 'description' => 'View all districts', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'district-show', 'permission_category_id' => '6', 'description' => 'Show  district', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'district-edit',  'permission_category_id' => '6', 'description' => 'Edit district', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'district-delete',  'permission_category_id' => '6', 'description' => 'Delete district', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'county-create',  'permission_category_id' => '6', 'description' => 'Add county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'county-list', 'permission_category_id' => '6', 'description' => 'View all counties', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'county-show', 'permission_category_id' => '6', 'description' => 'Show  county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'county-edit',  'permission_category_id' => '6', 'description' => 'Edit county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'county-delete',  'permission_category_id' => '6', 'description' => 'Delete county', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'sub-county-create',  'permission_category_id' => '6', 'description' => 'Add sub-county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'sub-county-list',  'permission_category_id' => '6', 'description' => 'View all sub counties', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'sub-county-show',  'permission_category_id' => '6', 'description' => 'Show  sub county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'sub-county-edit',  'permission_category_id' => '6', 'description' => 'Edit sub county', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'sub-county-delete',  'permission_category_id' => '6', 'description' => 'Delete sub county', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'parish-create', 'permission_category_id' => '6', 'description' => 'Add parish', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parish-list', 'permission_category_id' => '6', 'description' => 'View all parishes', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parish-show', 'permission_category_id' => '6', 'description' => 'Show  parish', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parish-edit', 'permission_category_id' => '6', 'description' => 'Edit parish', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parish-delete', 'permission_category_id' => '6', 'description' => 'Delete parish', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'village-create', 'permission_category_id' => '6', 'description' => 'Add village', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'village-list', 'permission_category_id' => '6', 'description' => 'View all villages', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'village-show', 'permission_category_id' => '6', 'description' => 'Show  village', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'village-edit', 'permission_category_id' => '6', 'description' => 'Edit village', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'village-delete', 'permission_category_id' => '6', 'description' => 'Delete village', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Settings //permission_category_id = "7" =======================
            ['name' => 'setting-create', 'permission_category_id' => '7', 'description' => 'Add setting', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'setting-list', 'permission_category_id' => '7', 'description' => 'View all settings', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'setting-show', 'permission_category_id' => '7', 'description' => 'Show  setting', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'setting-edit', 'permission_category_id' => '7', 'description' => 'Edit setting', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'setting-delete', 'permission_category_id' => '7', 'description' => 'Delete setting', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'general-settings', 'permission_category_id' => '7', 'description' => 'General settings', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Activity Log //permission_category_id = "8" =======================
            ['name' => 'activity_log-list', 'permission_category_id' => '8', 'description' => 'View All activity logs', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'activity_log-show', 'permission_category_id' => '8', 'description' => 'Show  activity log', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'activity_log-delete', 'permission_category_id' => '8', 'description' => 'Delete activity log', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Inventory //permission_category_id = "10" =======================

            ['name' => 'brand-create', 'permission_category_id' => '10', 'description' => 'Add brand', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'brand-list', 'permission_category_id' => '10', 'description' => 'View brands', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'brand-show', 'permission_category_id' => '10', 'description' => 'Show  brand', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'brand-edit', 'permission_category_id' => '10', 'description' => 'Edit brand', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'brand-delete', 'permission_category_id' => '10', 'description' => 'Delete brand', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'brands-inactive', 'permission_category_id' => '10', 'description' => 'View inactive brands', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'restore-inactive-brand', 'permission_category_id' => '10', 'description' => 'Restore deleted brand', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'unit-create', 'permission_category_id' => '10', 'description' => 'Add Unit', 'guard_name' => 'web',  'long_description' => 'Add Unit'],
            ['name' => 'unit-edit', 'permission_category_id' => '10', 'description' => 'Edit Unit', 'guard_name' => 'web',  'long_description' => 'Edit Unit'],
            ['name' => 'unit-delete', 'permission_category_id' => '10', 'description' => 'Delete Unit', 'guard_name' => 'web',  'long_description' => 'Delete Unit'],
            ['name' => 'unit-show', 'permission_category_id' => '10', 'description' => 'Unit Details', 'guard_name' => 'web',  'long_description' => 'Unit Details'],
            ['name' => 'unit-list', 'permission_category_id' => '10', 'description' => 'View all units', 'guard_name' => 'web',  'long_description' => 'View all units'],
            ['name' => 'unit-inactive', 'permission_category_id' => '10', 'description' => 'View InActive units', 'guard_name' => 'web',  'long_description' => 'View InActive units'],
            ['name' => 'unit-permanently-delete', 'permission_category_id' => '10', 'description' => 'Permanently delete units', 'guard_name' => 'web',  'long_description' => 'Permanently delete units'],
            ['name' => 'unit-restore', 'permission_category_id' => '10', 'description' => 'Restore deleted units', 'guard_name' => 'web',  'long_description' => 'Restore deleted units'],

            ['name' => 'price-type-create', 'permission_category_id' => '10', 'description' => 'Add Price Type', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'price-type-list', 'permission_category_id' => '10', 'description' => 'View Price Types', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'price-type-edit', 'permission_category_id' => '10', 'description' => 'Edit Price Type', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'price-type-delete', 'permission_category_id' => '10', 'description' => 'Delete Price Type', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'parent-product-category-create', 'permission_category_id' => '10', 'description' => 'Add parent product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parent-product-category-list', 'permission_category_id' => '10', 'description' => 'View parent product categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parent-product-category-show', 'permission_category_id' => '10', 'description' => 'Show  parent product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parent-product-category-edit', 'permission_category_id' => '10', 'description' => 'Edit parent product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'parent-product-category-delete', 'permission_category_id' => '10', 'description' => 'Delete parent product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-inactive-parent-product-categories', 'permission_category_id' => '10', 'description' => 'View deleted parent product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'restore-inactive-parent-product-category', 'permission_category_id' => '10', 'description' => 'Restore deleted parent product category', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'product-category-create', 'permission_category_id' => '10', 'description' => 'Add  product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-category-list', 'permission_category_id' => '10', 'description' => 'View product categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-category-show', 'permission_category_id' => '10', 'description' => 'Show product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-category-edit', 'permission_category_id' => '10', 'description' => 'Edit product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-category-delete', 'permission_category_id' => '10', 'description' => 'Delete product category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-inactive-product-categories', 'permission_category_id' => '10', 'description' => 'View inactive product product categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'restore-inactive-product-categories', 'permission_category_id' => '10', 'description' => 'Restore inactive product product categories', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'product-sub-category-create', 'permission_category_id' => '10', 'description' => 'Add product sub category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-sub-category-list', 'permission_category_id' => '10', 'description' => 'View product sub categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-sub-category-show', 'permission_category_id' => '10', 'description' => 'Show product sub category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-sub-category-edit', 'permission_category_id' => '10', 'description' => 'Edit product sub category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-sub-category-delete', 'permission_category_id' => '10', 'description' => 'Delete product sub category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-inactive-product-sub-categories', 'permission_category_id' => '10', 'description' => 'View inactive product sub categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'restore-inactive-product-sub-categories', 'permission_category_id' => '10', 'description' => 'Restore inactive product sub categories', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'product-create', 'permission_category_id' => '10', 'description' => 'Add  product', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-list', 'permission_category_id' => '10', 'description' => 'View products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-show', 'permission_category_id' => '10', 'description' => 'Show product', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-edit', 'permission_category_id' => '10', 'description' => 'Edit product', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'product-delete', 'permission_category_id' => '10', 'description' => 'Delete product', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-inactive-products', 'permission_category_id' => '10', 'description' => 'View inactive products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'restore-inactive-products', 'permission_category_id' => '10', 'description' => 'Restore inactive products', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'stock-reconciliation-create', 'permission_category_id' => '10', 'description' => 'Add Stock Reconciliation', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-out-of-stock-products', 'permission_category_id' => '10', 'description' => 'View out of stock products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-running-out-of-stock-products', 'permission_category_id' => '10', 'description' => 'View running out of stock products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-product-stock-reconciliations', 'permission_category_id' => '10', 'description' => 'View product stock reconciliations', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'edit-product-stock-reconciliation', 'permission_category_id' => '10', 'description' => 'Edit product stock reconciliations', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-product-stock-reconciliation-details', 'permission_category_id' => '10', 'description' => 'View product stock reconciliation details', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'delete-product-stock-reconciliation', 'permission_category_id' => '10', 'description' => 'Delete product stock reconciliation', 'guard_name' => 'web',  'long_description' => ''],

            //access control
            // ['name' => 'access-control', 'permission_category_id' => '7', 'description' => 'Access Control', 'guard_name' => 'web',  'long_description' => 'Access Control'],

            //======================= Administration Customization //permission_category_id = "11" =======================
            ['name' => 'staff-position-create', 'permission_category_id' => '7', 'description' => 'Add Staff Position', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'staff-position-list', 'permission_category_id' => '7', 'description' => 'View Staff Positions', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'staff-position-show', 'permission_category_id' => '7', 'description' => 'Show  Staff Position', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'staff-position-edit', 'permission_category_id' => '7', 'description' => 'Edit Staff Position', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'staff-position-delete', 'permission_category_id' => '7', 'description' => 'Delete Staff Position', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'client-create', 'permission_category_id' => '7', 'description' => 'Add Client', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'client-list', 'permission_category_id' => '7', 'description' => 'View Clients', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'client-show', 'permission_category_id' => '7', 'description' => 'Show  Client', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'client-edit', 'permission_category_id' => '7', 'description' => 'Edit Client', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'client-delete', 'permission_category_id' => '7', 'description' => 'Delete Client', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'search-clients-records', 'permission_category_id' => '7', 'description' => 'Search client records', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'supplier-create', 'permission_category_id' => '7', 'description' => 'Add Supplier', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'supplier-list', 'permission_category_id' => '7', 'description' => 'View Suppliers', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'supplier-show', 'permission_category_id' => '7', 'description' => 'Show  Supplier', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'supplier-edit', 'permission_category_id' => '7', 'description' => 'Edit Supplier', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'supplier-delete', 'permission_category_id' => '7', 'description' => 'Delete Supplier', 'guard_name' => 'web',  'long_description' => ''],

            ['name' => 'branch-create', 'permission_category_id' => '7', 'description' => 'Add Branch', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'branch-list', 'permission_category_id' => '7', 'description' => 'View Branches', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'branch-show', 'permission_category_id' => '7', 'description' => 'Show  Branch', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'branch-edit', 'permission_category_id' => '7', 'description' => 'Edit Branch', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'branch-delete', 'permission_category_id' => '7', 'description' => 'Delete Branch', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-inactive-branches', 'permission_category_id' => '7', 'description' => 'View inactive branches', 'guard_name' => 'web',  'long_description' => ''],

            //======================= super admin settings  //permission_category_id = "12"  ======================= 
            ['name' => 'view-super-admin-settings', 'permission_category_id' => '12', 'description' => 'View Super Admin Settings', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'activate-modules', 'permission_category_id' => '12', 'description' => 'Activate Modules', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Purchases //permission_category_id = "10" (Inventory) =======================
            ['name' => 'purchase-create', 'permission_category_id' => '10', 'description' => 'Add Purchase', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'purchase-list', 'permission_category_id' => '10', 'description' => 'View Purchases', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'purchase-show', 'permission_category_id' => '10', 'description' => 'Show Purchase', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'purchase-view', 'permission_category_id' => '10', 'description' => 'View Purchase Details', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'purchase-edit', 'permission_category_id' => '10', 'description' => 'Edit Purchase', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'purchase-delete', 'permission_category_id' => '10', 'description' => 'Delete Purchase', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Payment Methods //permission_category_id = "11" =======================
            ['name' => 'payment-method-create', 'permission_category_id' => '7', 'description' => 'Add payment method', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'payment-method-list', 'permission_category_id' => '7', 'description' => 'View payment methods', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'payment-method-show', 'permission_category_id' => '7', 'description' => 'Show payment method', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'payment-method-edit', 'permission_category_id' => '7', 'description' => 'Edit payment method', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'payment-method-delete', 'permission_category_id' => '7', 'description' => 'Delete payment method', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Project Management //permission_category_id = "17" =======================
            ['name' => 'projects-dashboard', 'permission_category_id' => '17', 'description' => 'View projects dashboard', 'guard_name' => 'web',  'long_description' => ''],

            //project categories
            ['name' => 'project-category-create', 'permission_category_id' => '17', 'description' => 'Add project category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-category-list', 'permission_category_id' => '17', 'description' => 'View project categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-category-show', 'permission_category_id' => '17', 'description' => 'Show project category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-category-edit', 'permission_category_id' => '17', 'description' => 'Edit project category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-category-delete', 'permission_category_id' => '17', 'description' => 'Delete project category', 'guard_name' => 'web',  'long_description' => ''],

            //projects
            ['name' => 'project-create', 'permission_category_id' => '17', 'description' => 'Add project', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-list', 'permission_category_id' => '17', 'description' => 'View projects', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-show', 'permission_category_id' => '17', 'description' => 'Show project', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-edit', 'permission_category_id' => '17', 'description' => 'Edit project', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-delete', 'permission_category_id' => '17', 'description' => 'Delete project', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-kanban-board', 'permission_category_id' => '17', 'description' => 'View kanban board', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-status-manage', 'permission_category_id' => '17', 'description' => 'Manage project and task statuses', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-manage-settings', 'permission_category_id' => '17', 'description' => 'Manage project settings', 'guard_name' => 'web',  'long_description' => ''],

            //project task categories
            ['name' => 'project-task-category-create', 'permission_category_id' => '17', 'description' => 'Add project task category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-category-list', 'permission_category_id' => '17', 'description' => 'View project task categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-category-show', 'permission_category_id' => '17', 'description' => 'Show project task category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-category-edit', 'permission_category_id' => '17', 'description' => 'Edit project task category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-category-delete', 'permission_category_id' => '17', 'description' => 'Delete project task category', 'guard_name' => 'web',  'long_description' => ''],

            //project tasks
            ['name' => 'project-task-create', 'permission_category_id' => '17', 'description' => 'Add project task', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-list', 'permission_category_id' => '17', 'description' => 'View project tasks', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-show', 'permission_category_id' => '17', 'description' => 'Show project task', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-edit', 'permission_category_id' => '17', 'description' => 'Edit project task', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-task-delete', 'permission_category_id' => '17', 'description' => 'Delete project task', 'guard_name' => 'web',  'long_description' => ''],

            //project expenses
            ['name' => 'project-expense-create', 'permission_category_id' => '17', 'description' => 'Add project expense', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-list', 'permission_category_id' => '17', 'description' => 'View project expenses', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-show', 'permission_category_id' => '17', 'description' => 'Show project expense', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-edit', 'permission_category_id' => '17', 'description' => 'Edit project expense', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-delete', 'permission_category_id' => '17', 'description' => 'Delete project expense', 'guard_name' => 'web',  'long_description' => ''],

            //project expense categories
            ['name' => 'project-expense-category-create', 'permission_category_id' => '17', 'description' => 'Add project expense category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-category-list', 'permission_category_id' => '17', 'description' => 'View project expense categories', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-category-show', 'permission_category_id' => '17', 'description' => 'Show project expense category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-category-edit', 'permission_category_id' => '17', 'description' => 'Edit project expense category', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-expense-category-delete', 'permission_category_id' => '17', 'description' => 'Delete project expense category', 'guard_name' => 'web',  'long_description' => ''],

            //project payment deposits
            ['name' => 'project-payment-deposit-create', 'permission_category_id' => '17', 'description' => 'Add project payment deposit', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-payment-deposit-list', 'permission_category_id' => '17', 'description' => 'View project payment deposits', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-payment-deposit-show', 'permission_category_id' => '17', 'description' => 'Show project payment deposit', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-payment-deposit-edit', 'permission_category_id' => '17', 'description' => 'Edit project payment deposit', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-payment-deposit-delete', 'permission_category_id' => '17', 'description' => 'Delete project payment deposit', 'guard_name' => 'web',  'long_description' => ''],

            //project staff payment budgets
            ['name' => 'project-staff-payment-budget-create', 'permission_category_id' => '17', 'description' => 'Add project staff payment budget', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-budget-list', 'permission_category_id' => '17', 'description' => 'View project staff payment budgets', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-budget-show', 'permission_category_id' => '17', 'description' => 'Show project staff payment budget', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-budget-edit', 'permission_category_id' => '17', 'description' => 'Edit project staff payment budget', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-budget-delete', 'permission_category_id' => '17', 'description' => 'Delete project staff payment budget', 'guard_name' => 'web',  'long_description' => ''],

            //project staff payments
            ['name' => 'project-staff-payment-create', 'permission_category_id' => '17', 'description' => 'Add project staff payment', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-list', 'permission_category_id' => '17', 'description' => 'View project staff payments', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-show', 'permission_category_id' => '17', 'description' => 'Show project staff payment', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-edit', 'permission_category_id' => '17', 'description' => 'Edit project staff payment', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'project-staff-payment-delete', 'permission_category_id' => '17', 'description' => 'Delete project staff payment', 'guard_name' => 'web',  'long_description' => ''],

            //======================= Stores //permission_category_id = "19" =======================
            ['name' => 'view-stock-movements', 'permission_category_id' => '19', 'description' => 'View stock movements', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-stock-sheets', 'permission_category_id' => '19', 'description' => 'View stock sheets', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-stock-valuation', 'permission_category_id' => '19', 'description' => 'View stock valuation', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-stock-by-branch', 'permission_category_id' => '19', 'description' => 'View stock by branch', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-running-out-of-stock-products', 'permission_category_id' => '19', 'description' => 'View running out of stock products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-out-of-stock-products', 'permission_category_id' => '19', 'description' => 'View out of stock products', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'stock-reconciliation-create', 'permission_category_id' => '19', 'description' => 'Create stock reconciliation', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'stock-reconciliation-list', 'permission_category_id' => '19', 'description' => 'View stock reconciliations', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-product-stock-reconciliations', 'permission_category_id' => '19', 'description' => 'View product stock reconciliations', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'edit-product-stock-reconciliation', 'permission_category_id' => '19', 'description' => 'Edit product stock reconciliations', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'view-product-stock-reconciliation-details', 'permission_category_id' => '19', 'description' => 'View product stock reconciliation details', 'guard_name' => 'web',  'long_description' => ''],
            ['name' => 'delete-product-stock-reconciliation', 'permission_category_id' => '19', 'description' => 'Delete product stock reconciliation', 'guard_name' => 'web',  'long_description' => ''],

            // ======================= Website modules (ids 25 and up). Keep in step with config/website_modules.php. =======================

            //======================= Services //permission_category_id = "25" =======================
            ['name' => 'service-list', 'permission_category_id' => '25', 'description' => 'List - Services', 'guard_name' => 'web',  'long_description' => 'List - Services'],
            ['name' => 'service-create', 'permission_category_id' => '25', 'description' => 'Create - Services', 'guard_name' => 'web',  'long_description' => 'Create - Services'],
            ['name' => 'service-show', 'permission_category_id' => '25', 'description' => 'Show - Services', 'guard_name' => 'web',  'long_description' => 'Show - Services'],
            ['name' => 'service-edit', 'permission_category_id' => '25', 'description' => 'Edit - Services', 'guard_name' => 'web',  'long_description' => 'Edit - Services'],
            ['name' => 'service-delete', 'permission_category_id' => '25', 'description' => 'Delete - Services', 'guard_name' => 'web',  'long_description' => 'Delete - Services'],
            ['name' => 'service-restore', 'permission_category_id' => '25', 'description' => 'Restore - Services', 'guard_name' => 'web',  'long_description' => 'Restore - Services'],
            ['name' => 'service-force-delete', 'permission_category_id' => '25', 'description' => 'Force delete - Services', 'guard_name' => 'web',  'long_description' => 'Force delete - Services'],

            //======================= Testimonials //permission_category_id = "26" =======================
            ['name' => 'testimonial-list', 'permission_category_id' => '26', 'description' => 'List - Testimonials', 'guard_name' => 'web',  'long_description' => 'List - Testimonials'],
            ['name' => 'testimonial-create', 'permission_category_id' => '26', 'description' => 'Create - Testimonials', 'guard_name' => 'web',  'long_description' => 'Create - Testimonials'],
            ['name' => 'testimonial-show', 'permission_category_id' => '26', 'description' => 'Show - Testimonials', 'guard_name' => 'web',  'long_description' => 'Show - Testimonials'],
            ['name' => 'testimonial-edit', 'permission_category_id' => '26', 'description' => 'Edit - Testimonials', 'guard_name' => 'web',  'long_description' => 'Edit - Testimonials'],
            ['name' => 'testimonial-delete', 'permission_category_id' => '26', 'description' => 'Delete - Testimonials', 'guard_name' => 'web',  'long_description' => 'Delete - Testimonials'],
            ['name' => 'testimonial-restore', 'permission_category_id' => '26', 'description' => 'Restore - Testimonials', 'guard_name' => 'web',  'long_description' => 'Restore - Testimonials'],
            ['name' => 'testimonial-force-delete', 'permission_category_id' => '26', 'description' => 'Force delete - Testimonials', 'guard_name' => 'web',  'long_description' => 'Force delete - Testimonials'],

            //======================= Blogs //permission_category_id = "27" =======================
            ['name' => 'blog-list', 'permission_category_id' => '27', 'description' => 'List - Blogs', 'guard_name' => 'web',  'long_description' => 'List - Blogs'],
            ['name' => 'blog-create', 'permission_category_id' => '27', 'description' => 'Create - Blogs', 'guard_name' => 'web',  'long_description' => 'Create - Blogs'],
            ['name' => 'blog-show', 'permission_category_id' => '27', 'description' => 'Show - Blogs', 'guard_name' => 'web',  'long_description' => 'Show - Blogs'],
            ['name' => 'blog-edit', 'permission_category_id' => '27', 'description' => 'Edit - Blogs', 'guard_name' => 'web',  'long_description' => 'Edit - Blogs'],
            ['name' => 'blog-delete', 'permission_category_id' => '27', 'description' => 'Delete - Blogs', 'guard_name' => 'web',  'long_description' => 'Delete - Blogs'],
            ['name' => 'blog-restore', 'permission_category_id' => '27', 'description' => 'Restore - Blogs', 'guard_name' => 'web',  'long_description' => 'Restore - Blogs'],
            ['name' => 'blog-force-delete', 'permission_category_id' => '27', 'description' => 'Force delete - Blogs', 'guard_name' => 'web',  'long_description' => 'Force delete - Blogs'],

            //======================= Blog Categories //permission_category_id = "27" =======================
            ['name' => 'blog-category-list', 'permission_category_id' => '27', 'description' => 'List - Blog Categories', 'guard_name' => 'web',  'long_description' => 'List - Blog Categories'],
            ['name' => 'blog-category-create', 'permission_category_id' => '27', 'description' => 'Create - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Create - Blog Categories'],
            ['name' => 'blog-category-show', 'permission_category_id' => '27', 'description' => 'Show - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Show - Blog Categories'],
            ['name' => 'blog-category-edit', 'permission_category_id' => '27', 'description' => 'Edit - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Blog Categories'],
            ['name' => 'blog-category-delete', 'permission_category_id' => '27', 'description' => 'Delete - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Blog Categories'],
            ['name' => 'blog-category-restore', 'permission_category_id' => '27', 'description' => 'Restore - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Blog Categories'],
            ['name' => 'blog-category-force-delete', 'permission_category_id' => '27', 'description' => 'Force delete - Blog Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Blog Categories'],

            //======================= Programs //permission_category_id = "29" =======================
            ['name' => 'program-list', 'permission_category_id' => '29', 'description' => 'List - Programs', 'guard_name' => 'web',  'long_description' => 'List - Programs'],
            ['name' => 'program-create', 'permission_category_id' => '29', 'description' => 'Create - Programs', 'guard_name' => 'web',  'long_description' => 'Create - Programs'],
            ['name' => 'program-show', 'permission_category_id' => '29', 'description' => 'Show - Programs', 'guard_name' => 'web',  'long_description' => 'Show - Programs'],
            ['name' => 'program-edit', 'permission_category_id' => '29', 'description' => 'Edit - Programs', 'guard_name' => 'web',  'long_description' => 'Edit - Programs'],
            ['name' => 'program-delete', 'permission_category_id' => '29', 'description' => 'Delete - Programs', 'guard_name' => 'web',  'long_description' => 'Delete - Programs'],
            ['name' => 'program-restore', 'permission_category_id' => '29', 'description' => 'Restore - Programs', 'guard_name' => 'web',  'long_description' => 'Restore - Programs'],
            ['name' => 'program-force-delete', 'permission_category_id' => '29', 'description' => 'Force delete - Programs', 'guard_name' => 'web',  'long_description' => 'Force delete - Programs'],

            //======================= Objectives //permission_category_id = "30" =======================
            ['name' => 'objective-list', 'permission_category_id' => '30', 'description' => 'List - Objectives', 'guard_name' => 'web',  'long_description' => 'List - Objectives'],
            ['name' => 'objective-create', 'permission_category_id' => '30', 'description' => 'Create - Objectives', 'guard_name' => 'web',  'long_description' => 'Create - Objectives'],
            ['name' => 'objective-show', 'permission_category_id' => '30', 'description' => 'Show - Objectives', 'guard_name' => 'web',  'long_description' => 'Show - Objectives'],
            ['name' => 'objective-edit', 'permission_category_id' => '30', 'description' => 'Edit - Objectives', 'guard_name' => 'web',  'long_description' => 'Edit - Objectives'],
            ['name' => 'objective-delete', 'permission_category_id' => '30', 'description' => 'Delete - Objectives', 'guard_name' => 'web',  'long_description' => 'Delete - Objectives'],
            ['name' => 'objective-restore', 'permission_category_id' => '30', 'description' => 'Restore - Objectives', 'guard_name' => 'web',  'long_description' => 'Restore - Objectives'],
            ['name' => 'objective-force-delete', 'permission_category_id' => '30', 'description' => 'Force delete - Objectives', 'guard_name' => 'web',  'long_description' => 'Force delete - Objectives'],

            //======================= Team Members //permission_category_id = "31" =======================
            ['name' => 'team-member-list', 'permission_category_id' => '31', 'description' => 'List - Team Members', 'guard_name' => 'web',  'long_description' => 'List - Team Members'],
            ['name' => 'team-member-create', 'permission_category_id' => '31', 'description' => 'Create - Team Members', 'guard_name' => 'web',  'long_description' => 'Create - Team Members'],
            ['name' => 'team-member-show', 'permission_category_id' => '31', 'description' => 'Show - Team Members', 'guard_name' => 'web',  'long_description' => 'Show - Team Members'],
            ['name' => 'team-member-edit', 'permission_category_id' => '31', 'description' => 'Edit - Team Members', 'guard_name' => 'web',  'long_description' => 'Edit - Team Members'],
            ['name' => 'team-member-delete', 'permission_category_id' => '31', 'description' => 'Delete - Team Members', 'guard_name' => 'web',  'long_description' => 'Delete - Team Members'],
            ['name' => 'team-member-restore', 'permission_category_id' => '31', 'description' => 'Restore - Team Members', 'guard_name' => 'web',  'long_description' => 'Restore - Team Members'],
            ['name' => 'team-member-force-delete', 'permission_category_id' => '31', 'description' => 'Force delete - Team Members', 'guard_name' => 'web',  'long_description' => 'Force delete - Team Members'],

            //======================= Partners //permission_category_id = "32" =======================
            ['name' => 'partner-list', 'permission_category_id' => '32', 'description' => 'List - Partners', 'guard_name' => 'web',  'long_description' => 'List - Partners'],
            ['name' => 'partner-create', 'permission_category_id' => '32', 'description' => 'Create - Partners', 'guard_name' => 'web',  'long_description' => 'Create - Partners'],
            ['name' => 'partner-show', 'permission_category_id' => '32', 'description' => 'Show - Partners', 'guard_name' => 'web',  'long_description' => 'Show - Partners'],
            ['name' => 'partner-edit', 'permission_category_id' => '32', 'description' => 'Edit - Partners', 'guard_name' => 'web',  'long_description' => 'Edit - Partners'],
            ['name' => 'partner-delete', 'permission_category_id' => '32', 'description' => 'Delete - Partners', 'guard_name' => 'web',  'long_description' => 'Delete - Partners'],
            ['name' => 'partner-restore', 'permission_category_id' => '32', 'description' => 'Restore - Partners', 'guard_name' => 'web',  'long_description' => 'Restore - Partners'],
            ['name' => 'partner-force-delete', 'permission_category_id' => '32', 'description' => 'Force delete - Partners', 'guard_name' => 'web',  'long_description' => 'Force delete - Partners'],

            //======================= FAQs //permission_category_id = "33" =======================
            ['name' => 'faq-list', 'permission_category_id' => '33', 'description' => 'List - FAQs', 'guard_name' => 'web',  'long_description' => 'List - FAQs'],
            ['name' => 'faq-create', 'permission_category_id' => '33', 'description' => 'Create - FAQs', 'guard_name' => 'web',  'long_description' => 'Create - FAQs'],
            ['name' => 'faq-show', 'permission_category_id' => '33', 'description' => 'Show - FAQs', 'guard_name' => 'web',  'long_description' => 'Show - FAQs'],
            ['name' => 'faq-edit', 'permission_category_id' => '33', 'description' => 'Edit - FAQs', 'guard_name' => 'web',  'long_description' => 'Edit - FAQs'],
            ['name' => 'faq-delete', 'permission_category_id' => '33', 'description' => 'Delete - FAQs', 'guard_name' => 'web',  'long_description' => 'Delete - FAQs'],
            ['name' => 'faq-restore', 'permission_category_id' => '33', 'description' => 'Restore - FAQs', 'guard_name' => 'web',  'long_description' => 'Restore - FAQs'],
            ['name' => 'faq-force-delete', 'permission_category_id' => '33', 'description' => 'Force delete - FAQs', 'guard_name' => 'web',  'long_description' => 'Force delete - FAQs'],

            //======================= Events //permission_category_id = "34" =======================
            ['name' => 'event-list', 'permission_category_id' => '34', 'description' => 'List - Events', 'guard_name' => 'web',  'long_description' => 'List - Events'],
            ['name' => 'event-create', 'permission_category_id' => '34', 'description' => 'Create - Events', 'guard_name' => 'web',  'long_description' => 'Create - Events'],
            ['name' => 'event-show', 'permission_category_id' => '34', 'description' => 'Show - Events', 'guard_name' => 'web',  'long_description' => 'Show - Events'],
            ['name' => 'event-edit', 'permission_category_id' => '34', 'description' => 'Edit - Events', 'guard_name' => 'web',  'long_description' => 'Edit - Events'],
            ['name' => 'event-delete', 'permission_category_id' => '34', 'description' => 'Delete - Events', 'guard_name' => 'web',  'long_description' => 'Delete - Events'],
            ['name' => 'event-restore', 'permission_category_id' => '34', 'description' => 'Restore - Events', 'guard_name' => 'web',  'long_description' => 'Restore - Events'],
            ['name' => 'event-force-delete', 'permission_category_id' => '34', 'description' => 'Force delete - Events', 'guard_name' => 'web',  'long_description' => 'Force delete - Events'],

            //======================= Announcements //permission_category_id = "35" =======================
            ['name' => 'announcement-list', 'permission_category_id' => '35', 'description' => 'List - Announcements', 'guard_name' => 'web',  'long_description' => 'List - Announcements'],
            ['name' => 'announcement-create', 'permission_category_id' => '35', 'description' => 'Create - Announcements', 'guard_name' => 'web',  'long_description' => 'Create - Announcements'],
            ['name' => 'announcement-show', 'permission_category_id' => '35', 'description' => 'Show - Announcements', 'guard_name' => 'web',  'long_description' => 'Show - Announcements'],
            ['name' => 'announcement-edit', 'permission_category_id' => '35', 'description' => 'Edit - Announcements', 'guard_name' => 'web',  'long_description' => 'Edit - Announcements'],
            ['name' => 'announcement-delete', 'permission_category_id' => '35', 'description' => 'Delete - Announcements', 'guard_name' => 'web',  'long_description' => 'Delete - Announcements'],
            ['name' => 'announcement-restore', 'permission_category_id' => '35', 'description' => 'Restore - Announcements', 'guard_name' => 'web',  'long_description' => 'Restore - Announcements'],
            ['name' => 'announcement-force-delete', 'permission_category_id' => '35', 'description' => 'Force delete - Announcements', 'guard_name' => 'web',  'long_description' => 'Force delete - Announcements'],

            //======================= Resources //permission_category_id = "36" =======================
            ['name' => 'resource-list', 'permission_category_id' => '36', 'description' => 'List - Resources', 'guard_name' => 'web',  'long_description' => 'List - Resources'],
            ['name' => 'resource-create', 'permission_category_id' => '36', 'description' => 'Create - Resources', 'guard_name' => 'web',  'long_description' => 'Create - Resources'],
            ['name' => 'resource-show', 'permission_category_id' => '36', 'description' => 'Show - Resources', 'guard_name' => 'web',  'long_description' => 'Show - Resources'],
            ['name' => 'resource-edit', 'permission_category_id' => '36', 'description' => 'Edit - Resources', 'guard_name' => 'web',  'long_description' => 'Edit - Resources'],
            ['name' => 'resource-delete', 'permission_category_id' => '36', 'description' => 'Delete - Resources', 'guard_name' => 'web',  'long_description' => 'Delete - Resources'],
            ['name' => 'resource-restore', 'permission_category_id' => '36', 'description' => 'Restore - Resources', 'guard_name' => 'web',  'long_description' => 'Restore - Resources'],
            ['name' => 'resource-force-delete', 'permission_category_id' => '36', 'description' => 'Force delete - Resources', 'guard_name' => 'web',  'long_description' => 'Force delete - Resources'],

            //======================= Mission & Vision //permission_category_id = "37" =======================
            ['name' => 'mission-vision-list', 'permission_category_id' => '37', 'description' => 'List - Mission & Vision', 'guard_name' => 'web',  'long_description' => 'List - Mission & Vision'],
            ['name' => 'mission-vision-edit', 'permission_category_id' => '37', 'description' => 'Edit - Mission & Vision', 'guard_name' => 'web',  'long_description' => 'Edit - Mission & Vision'],

            //======================= Goals //permission_category_id = "38" =======================
            ['name' => 'goal-list', 'permission_category_id' => '38', 'description' => 'List - Goals', 'guard_name' => 'web',  'long_description' => 'List - Goals'],
            ['name' => 'goal-create', 'permission_category_id' => '38', 'description' => 'Create - Goals', 'guard_name' => 'web',  'long_description' => 'Create - Goals'],
            ['name' => 'goal-show', 'permission_category_id' => '38', 'description' => 'Show - Goals', 'guard_name' => 'web',  'long_description' => 'Show - Goals'],
            ['name' => 'goal-edit', 'permission_category_id' => '38', 'description' => 'Edit - Goals', 'guard_name' => 'web',  'long_description' => 'Edit - Goals'],
            ['name' => 'goal-delete', 'permission_category_id' => '38', 'description' => 'Delete - Goals', 'guard_name' => 'web',  'long_description' => 'Delete - Goals'],
            ['name' => 'goal-restore', 'permission_category_id' => '38', 'description' => 'Restore - Goals', 'guard_name' => 'web',  'long_description' => 'Restore - Goals'],
            ['name' => 'goal-force-delete', 'permission_category_id' => '38', 'description' => 'Force delete - Goals', 'guard_name' => 'web',  'long_description' => 'Force delete - Goals'],

            //======================= Core Values //permission_category_id = "39" =======================
            ['name' => 'core-value-list', 'permission_category_id' => '39', 'description' => 'List - Core Values', 'guard_name' => 'web',  'long_description' => 'List - Core Values'],
            ['name' => 'core-value-create', 'permission_category_id' => '39', 'description' => 'Create - Core Values', 'guard_name' => 'web',  'long_description' => 'Create - Core Values'],
            ['name' => 'core-value-show', 'permission_category_id' => '39', 'description' => 'Show - Core Values', 'guard_name' => 'web',  'long_description' => 'Show - Core Values'],
            ['name' => 'core-value-edit', 'permission_category_id' => '39', 'description' => 'Edit - Core Values', 'guard_name' => 'web',  'long_description' => 'Edit - Core Values'],
            ['name' => 'core-value-delete', 'permission_category_id' => '39', 'description' => 'Delete - Core Values', 'guard_name' => 'web',  'long_description' => 'Delete - Core Values'],
            ['name' => 'core-value-restore', 'permission_category_id' => '39', 'description' => 'Restore - Core Values', 'guard_name' => 'web',  'long_description' => 'Restore - Core Values'],
            ['name' => 'core-value-force-delete', 'permission_category_id' => '39', 'description' => 'Force delete - Core Values', 'guard_name' => 'web',  'long_description' => 'Force delete - Core Values'],

            //======================= Milestones //permission_category_id = "40" =======================
            ['name' => 'milestone-list', 'permission_category_id' => '40', 'description' => 'List - Milestones', 'guard_name' => 'web',  'long_description' => 'List - Milestones'],
            ['name' => 'milestone-create', 'permission_category_id' => '40', 'description' => 'Create - Milestones', 'guard_name' => 'web',  'long_description' => 'Create - Milestones'],
            ['name' => 'milestone-show', 'permission_category_id' => '40', 'description' => 'Show - Milestones', 'guard_name' => 'web',  'long_description' => 'Show - Milestones'],
            ['name' => 'milestone-edit', 'permission_category_id' => '40', 'description' => 'Edit - Milestones', 'guard_name' => 'web',  'long_description' => 'Edit - Milestones'],
            ['name' => 'milestone-delete', 'permission_category_id' => '40', 'description' => 'Delete - Milestones', 'guard_name' => 'web',  'long_description' => 'Delete - Milestones'],
            ['name' => 'milestone-restore', 'permission_category_id' => '40', 'description' => 'Restore - Milestones', 'guard_name' => 'web',  'long_description' => 'Restore - Milestones'],
            ['name' => 'milestone-force-delete', 'permission_category_id' => '40', 'description' => 'Force delete - Milestones', 'guard_name' => 'web',  'long_description' => 'Force delete - Milestones'],

            //======================= Impact Statistics //permission_category_id = "41" =======================
            ['name' => 'impact-statistic-list', 'permission_category_id' => '41', 'description' => 'List - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'List - Impact Statistics'],
            ['name' => 'impact-statistic-create', 'permission_category_id' => '41', 'description' => 'Create - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Create - Impact Statistics'],
            ['name' => 'impact-statistic-show', 'permission_category_id' => '41', 'description' => 'Show - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Show - Impact Statistics'],
            ['name' => 'impact-statistic-edit', 'permission_category_id' => '41', 'description' => 'Edit - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Edit - Impact Statistics'],
            ['name' => 'impact-statistic-delete', 'permission_category_id' => '41', 'description' => 'Delete - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Delete - Impact Statistics'],
            ['name' => 'impact-statistic-restore', 'permission_category_id' => '41', 'description' => 'Restore - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Restore - Impact Statistics'],
            ['name' => 'impact-statistic-force-delete', 'permission_category_id' => '41', 'description' => 'Force delete - Impact Statistics', 'guard_name' => 'web',  'long_description' => 'Force delete - Impact Statistics'],

            //======================= Departments //permission_category_id = "42" =======================
            ['name' => 'department-list', 'permission_category_id' => '42', 'description' => 'List - Departments', 'guard_name' => 'web',  'long_description' => 'List - Departments'],
            ['name' => 'department-create', 'permission_category_id' => '42', 'description' => 'Create - Departments', 'guard_name' => 'web',  'long_description' => 'Create - Departments'],
            ['name' => 'department-show', 'permission_category_id' => '42', 'description' => 'Show - Departments', 'guard_name' => 'web',  'long_description' => 'Show - Departments'],
            ['name' => 'department-edit', 'permission_category_id' => '42', 'description' => 'Edit - Departments', 'guard_name' => 'web',  'long_description' => 'Edit - Departments'],
            ['name' => 'department-delete', 'permission_category_id' => '42', 'description' => 'Delete - Departments', 'guard_name' => 'web',  'long_description' => 'Delete - Departments'],
            ['name' => 'department-restore', 'permission_category_id' => '42', 'description' => 'Restore - Departments', 'guard_name' => 'web',  'long_description' => 'Restore - Departments'],
            ['name' => 'department-force-delete', 'permission_category_id' => '42', 'description' => 'Force delete - Departments', 'guard_name' => 'web',  'long_description' => 'Force delete - Departments'],

            //======================= Areas of Operation //permission_category_id = "43" =======================
            ['name' => 'area-of-operation-list', 'permission_category_id' => '43', 'description' => 'List - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'List - Areas of Operation'],
            ['name' => 'area-of-operation-create', 'permission_category_id' => '43', 'description' => 'Create - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Create - Areas of Operation'],
            ['name' => 'area-of-operation-show', 'permission_category_id' => '43', 'description' => 'Show - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Show - Areas of Operation'],
            ['name' => 'area-of-operation-edit', 'permission_category_id' => '43', 'description' => 'Edit - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Edit - Areas of Operation'],
            ['name' => 'area-of-operation-delete', 'permission_category_id' => '43', 'description' => 'Delete - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Delete - Areas of Operation'],
            ['name' => 'area-of-operation-restore', 'permission_category_id' => '43', 'description' => 'Restore - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Restore - Areas of Operation'],
            ['name' => 'area-of-operation-force-delete', 'permission_category_id' => '43', 'description' => 'Force delete - Areas of Operation', 'guard_name' => 'web',  'long_description' => 'Force delete - Areas of Operation'],

            //======================= Website Settings //permission_category_id = "44" =======================
            ['name' => 'website-setting-list', 'permission_category_id' => '44', 'description' => 'List - Website Settings', 'guard_name' => 'web',  'long_description' => 'List - Website Settings'],
            ['name' => 'website-setting-edit', 'permission_category_id' => '44', 'description' => 'Edit - Website Settings', 'guard_name' => 'web',  'long_description' => 'Edit - Website Settings'],

            //======================= Contact Information //permission_category_id = "47" =======================
            ['name' => 'contact-information-list', 'permission_category_id' => '47', 'description' => 'List - Contact Information', 'guard_name' => 'web',  'long_description' => 'List - Contact Information'],
            ['name' => 'contact-information-edit', 'permission_category_id' => '47', 'description' => 'Edit - Contact Information', 'guard_name' => 'web',  'long_description' => 'Edit - Contact Information'],

            //======================= Social Media Links //permission_category_id = "48" =======================
            ['name' => 'social-link-list', 'permission_category_id' => '48', 'description' => 'List - Social Media Links', 'guard_name' => 'web',  'long_description' => 'List - Social Media Links'],
            ['name' => 'social-link-create', 'permission_category_id' => '48', 'description' => 'Create - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Create - Social Media Links'],
            ['name' => 'social-link-show', 'permission_category_id' => '48', 'description' => 'Show - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Show - Social Media Links'],
            ['name' => 'social-link-edit', 'permission_category_id' => '48', 'description' => 'Edit - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Edit - Social Media Links'],
            ['name' => 'social-link-delete', 'permission_category_id' => '48', 'description' => 'Delete - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Delete - Social Media Links'],
            ['name' => 'social-link-restore', 'permission_category_id' => '48', 'description' => 'Restore - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Restore - Social Media Links'],
            ['name' => 'social-link-force-delete', 'permission_category_id' => '48', 'description' => 'Force delete - Social Media Links', 'guard_name' => 'web',  'long_description' => 'Force delete - Social Media Links'],

            //======================= SEO Management //permission_category_id = "49" =======================
            ['name' => 'seo-list', 'permission_category_id' => '49', 'description' => 'List - SEO Management', 'guard_name' => 'web',  'long_description' => 'List - SEO Management'],
            ['name' => 'seo-create', 'permission_category_id' => '49', 'description' => 'Create - SEO Management', 'guard_name' => 'web',  'long_description' => 'Create - SEO Management'],
            ['name' => 'seo-show', 'permission_category_id' => '49', 'description' => 'Show - SEO Management', 'guard_name' => 'web',  'long_description' => 'Show - SEO Management'],
            ['name' => 'seo-edit', 'permission_category_id' => '49', 'description' => 'Edit - SEO Management', 'guard_name' => 'web',  'long_description' => 'Edit - SEO Management'],
            ['name' => 'seo-delete', 'permission_category_id' => '49', 'description' => 'Delete - SEO Management', 'guard_name' => 'web',  'long_description' => 'Delete - SEO Management'],
            ['name' => 'seo-restore', 'permission_category_id' => '49', 'description' => 'Restore - SEO Management', 'guard_name' => 'web',  'long_description' => 'Restore - SEO Management'],
            ['name' => 'seo-force-delete', 'permission_category_id' => '49', 'description' => 'Force delete - SEO Management', 'guard_name' => 'web',  'long_description' => 'Force delete - SEO Management'],

            //======================= Footer Management //permission_category_id = "50" =======================
            ['name' => 'footer-list', 'permission_category_id' => '50', 'description' => 'List - Footer Management', 'guard_name' => 'web',  'long_description' => 'List - Footer Management'],
            ['name' => 'footer-edit', 'permission_category_id' => '50', 'description' => 'Edit - Footer Management', 'guard_name' => 'web',  'long_description' => 'Edit - Footer Management'],

            //======================= Banners //permission_category_id = "51" =======================
            ['name' => 'banner-list', 'permission_category_id' => '51', 'description' => 'List - Banners', 'guard_name' => 'web',  'long_description' => 'List - Banners'],
            ['name' => 'banner-create', 'permission_category_id' => '51', 'description' => 'Create - Banners', 'guard_name' => 'web',  'long_description' => 'Create - Banners'],
            ['name' => 'banner-show', 'permission_category_id' => '51', 'description' => 'Show - Banners', 'guard_name' => 'web',  'long_description' => 'Show - Banners'],
            ['name' => 'banner-edit', 'permission_category_id' => '51', 'description' => 'Edit - Banners', 'guard_name' => 'web',  'long_description' => 'Edit - Banners'],
            ['name' => 'banner-delete', 'permission_category_id' => '51', 'description' => 'Delete - Banners', 'guard_name' => 'web',  'long_description' => 'Delete - Banners'],
            ['name' => 'banner-restore', 'permission_category_id' => '51', 'description' => 'Restore - Banners', 'guard_name' => 'web',  'long_description' => 'Restore - Banners'],
            ['name' => 'banner-force-delete', 'permission_category_id' => '51', 'description' => 'Force delete - Banners', 'guard_name' => 'web',  'long_description' => 'Force delete - Banners'],

            //======================= Photo Gallery //permission_category_id = "52" =======================
            ['name' => 'gallery-list', 'permission_category_id' => '52', 'description' => 'List - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'List - Photo Gallery'],
            ['name' => 'gallery-create', 'permission_category_id' => '52', 'description' => 'Create - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Create - Photo Gallery'],
            ['name' => 'gallery-show', 'permission_category_id' => '52', 'description' => 'Show - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Show - Photo Gallery'],
            ['name' => 'gallery-edit', 'permission_category_id' => '52', 'description' => 'Edit - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Edit - Photo Gallery'],
            ['name' => 'gallery-delete', 'permission_category_id' => '52', 'description' => 'Delete - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Delete - Photo Gallery'],
            ['name' => 'gallery-restore', 'permission_category_id' => '52', 'description' => 'Restore - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Restore - Photo Gallery'],
            ['name' => 'gallery-force-delete', 'permission_category_id' => '52', 'description' => 'Force delete - Photo Gallery', 'guard_name' => 'web',  'long_description' => 'Force delete - Photo Gallery'],

            //======================= Videos //permission_category_id = "53" =======================
            ['name' => 'video-list', 'permission_category_id' => '53', 'description' => 'List - Videos', 'guard_name' => 'web',  'long_description' => 'List - Videos'],
            ['name' => 'video-create', 'permission_category_id' => '53', 'description' => 'Create - Videos', 'guard_name' => 'web',  'long_description' => 'Create - Videos'],
            ['name' => 'video-show', 'permission_category_id' => '53', 'description' => 'Show - Videos', 'guard_name' => 'web',  'long_description' => 'Show - Videos'],
            ['name' => 'video-edit', 'permission_category_id' => '53', 'description' => 'Edit - Videos', 'guard_name' => 'web',  'long_description' => 'Edit - Videos'],
            ['name' => 'video-delete', 'permission_category_id' => '53', 'description' => 'Delete - Videos', 'guard_name' => 'web',  'long_description' => 'Delete - Videos'],
            ['name' => 'video-restore', 'permission_category_id' => '53', 'description' => 'Restore - Videos', 'guard_name' => 'web',  'long_description' => 'Restore - Videos'],
            ['name' => 'video-force-delete', 'permission_category_id' => '53', 'description' => 'Force delete - Videos', 'guard_name' => 'web',  'long_description' => 'Force delete - Videos'],

            //======================= Contact Inquiries //permission_category_id = "55" =======================
            ['name' => 'contact-inquiry-list', 'permission_category_id' => '55', 'description' => 'List - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'List - Contact Inquiries'],
            ['name' => 'contact-inquiry-show', 'permission_category_id' => '55', 'description' => 'Show - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'Show - Contact Inquiries'],
            ['name' => 'contact-inquiry-edit', 'permission_category_id' => '55', 'description' => 'Edit - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'Edit - Contact Inquiries'],
            ['name' => 'contact-inquiry-delete', 'permission_category_id' => '55', 'description' => 'Delete - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'Delete - Contact Inquiries'],
            ['name' => 'contact-inquiry-restore', 'permission_category_id' => '55', 'description' => 'Restore - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'Restore - Contact Inquiries'],
            ['name' => 'contact-inquiry-force-delete', 'permission_category_id' => '55', 'description' => 'Force delete - Contact Inquiries', 'guard_name' => 'web',  'long_description' => 'Force delete - Contact Inquiries'],

            //======================= Volunteer Applications //permission_category_id = "57" =======================
            ['name' => 'volunteer-application-list', 'permission_category_id' => '57', 'description' => 'List - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'List - Volunteer Applications'],
            ['name' => 'volunteer-application-show', 'permission_category_id' => '57', 'description' => 'Show - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'Show - Volunteer Applications'],
            ['name' => 'volunteer-application-edit', 'permission_category_id' => '57', 'description' => 'Edit - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'Edit - Volunteer Applications'],
            ['name' => 'volunteer-application-delete', 'permission_category_id' => '57', 'description' => 'Delete - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'Delete - Volunteer Applications'],
            ['name' => 'volunteer-application-restore', 'permission_category_id' => '57', 'description' => 'Restore - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'Restore - Volunteer Applications'],
            ['name' => 'volunteer-application-force-delete', 'permission_category_id' => '57', 'description' => 'Force delete - Volunteer Applications', 'guard_name' => 'web',  'long_description' => 'Force delete - Volunteer Applications'],

            //======================= Projects //permission_category_id = "60" =======================
            ['name' => 'website-project-list', 'permission_category_id' => '60', 'description' => 'List - Projects', 'guard_name' => 'web',  'long_description' => 'List - Projects'],
            ['name' => 'website-project-create', 'permission_category_id' => '60', 'description' => 'Create - Projects', 'guard_name' => 'web',  'long_description' => 'Create - Projects'],
            ['name' => 'website-project-show', 'permission_category_id' => '60', 'description' => 'Show - Projects', 'guard_name' => 'web',  'long_description' => 'Show - Projects'],
            ['name' => 'website-project-edit', 'permission_category_id' => '60', 'description' => 'Edit - Projects', 'guard_name' => 'web',  'long_description' => 'Edit - Projects'],
            ['name' => 'website-project-delete', 'permission_category_id' => '60', 'description' => 'Delete - Projects', 'guard_name' => 'web',  'long_description' => 'Delete - Projects'],
            ['name' => 'website-project-restore', 'permission_category_id' => '60', 'description' => 'Restore - Projects', 'guard_name' => 'web',  'long_description' => 'Restore - Projects'],
            ['name' => 'website-project-force-delete', 'permission_category_id' => '60', 'description' => 'Force delete - Projects', 'guard_name' => 'web',  'long_description' => 'Force delete - Projects'],

            //======================= Resource Categories //permission_category_id = "36" =======================
            ['name' => 'resource-category-list', 'permission_category_id' => '36', 'description' => 'List - Resource Categories', 'guard_name' => 'web',  'long_description' => 'List - Resource Categories'],
            ['name' => 'resource-category-create', 'permission_category_id' => '36', 'description' => 'Create - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Create - Resource Categories'],
            ['name' => 'resource-category-show', 'permission_category_id' => '36', 'description' => 'Show - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Show - Resource Categories'],
            ['name' => 'resource-category-edit', 'permission_category_id' => '36', 'description' => 'Edit - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Resource Categories'],
            ['name' => 'resource-category-delete', 'permission_category_id' => '36', 'description' => 'Delete - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Resource Categories'],
            ['name' => 'resource-category-restore', 'permission_category_id' => '36', 'description' => 'Restore - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Resource Categories'],
            ['name' => 'resource-category-force-delete', 'permission_category_id' => '36', 'description' => 'Force delete - Resource Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Resource Categories'],

            //======================= Photo Categories //permission_category_id = "52" =======================
            ['name' => 'gallery-category-list', 'permission_category_id' => '52', 'description' => 'List - Photo Categories', 'guard_name' => 'web',  'long_description' => 'List - Photo Categories'],
            ['name' => 'gallery-category-create', 'permission_category_id' => '52', 'description' => 'Create - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Create - Photo Categories'],
            ['name' => 'gallery-category-show', 'permission_category_id' => '52', 'description' => 'Show - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Show - Photo Categories'],
            ['name' => 'gallery-category-edit', 'permission_category_id' => '52', 'description' => 'Edit - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Photo Categories'],
            ['name' => 'gallery-category-delete', 'permission_category_id' => '52', 'description' => 'Delete - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Photo Categories'],
            ['name' => 'gallery-category-restore', 'permission_category_id' => '52', 'description' => 'Restore - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Photo Categories'],
            ['name' => 'gallery-category-force-delete', 'permission_category_id' => '52', 'description' => 'Force delete - Photo Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Photo Categories'],

            //======================= Project Categories //permission_category_id = "60" =======================
            ['name' => 'website-project-category-list', 'permission_category_id' => '60', 'description' => 'List - Project Categories', 'guard_name' => 'web',  'long_description' => 'List - Project Categories'],
            ['name' => 'website-project-category-create', 'permission_category_id' => '60', 'description' => 'Create - Project Categories', 'guard_name' => 'web',  'long_description' => 'Create - Project Categories'],
            ['name' => 'website-project-category-show', 'permission_category_id' => '60', 'description' => 'Show - Project Categories', 'guard_name' => 'web',  'long_description' => 'Show - Project Categories'],
            ['name' => 'website-project-category-edit', 'permission_category_id' => '60', 'description' => 'Edit - Project Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Project Categories'],
            ['name' => 'website-project-category-delete', 'permission_category_id' => '60', 'description' => 'Delete - Project Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Project Categories'],
            ['name' => 'website-project-category-restore', 'permission_category_id' => '60', 'description' => 'Restore - Project Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Project Categories'],
            ['name' => 'website-project-category-force-delete', 'permission_category_id' => '60', 'description' => 'Force delete - Project Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Project Categories'],

            //======================= Service Categories //permission_category_id = "25" =======================
            ['name' => 'service-category-list', 'permission_category_id' => '25', 'description' => 'List - Service Categories', 'guard_name' => 'web',  'long_description' => 'List - Service Categories'],
            ['name' => 'service-category-create', 'permission_category_id' => '25', 'description' => 'Create - Service Categories', 'guard_name' => 'web',  'long_description' => 'Create - Service Categories'],
            ['name' => 'service-category-show', 'permission_category_id' => '25', 'description' => 'Show - Service Categories', 'guard_name' => 'web',  'long_description' => 'Show - Service Categories'],
            ['name' => 'service-category-edit', 'permission_category_id' => '25', 'description' => 'Edit - Service Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Service Categories'],
            ['name' => 'service-category-delete', 'permission_category_id' => '25', 'description' => 'Delete - Service Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Service Categories'],
            ['name' => 'service-category-restore', 'permission_category_id' => '25', 'description' => 'Restore - Service Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Service Categories'],
            ['name' => 'service-category-force-delete', 'permission_category_id' => '25', 'description' => 'Force delete - Service Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Service Categories'],

            //======================= Video Categories //permission_category_id = "53" =======================
            ['name' => 'video-category-list', 'permission_category_id' => '53', 'description' => 'List - Video Categories', 'guard_name' => 'web',  'long_description' => 'List - Video Categories'],
            ['name' => 'video-category-create', 'permission_category_id' => '53', 'description' => 'Create - Video Categories', 'guard_name' => 'web',  'long_description' => 'Create - Video Categories'],
            ['name' => 'video-category-show', 'permission_category_id' => '53', 'description' => 'Show - Video Categories', 'guard_name' => 'web',  'long_description' => 'Show - Video Categories'],
            ['name' => 'video-category-edit', 'permission_category_id' => '53', 'description' => 'Edit - Video Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Video Categories'],
            ['name' => 'video-category-delete', 'permission_category_id' => '53', 'description' => 'Delete - Video Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Video Categories'],
            ['name' => 'video-category-restore', 'permission_category_id' => '53', 'description' => 'Restore - Video Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Video Categories'],
            ['name' => 'video-category-force-delete', 'permission_category_id' => '53', 'description' => 'Force delete - Video Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Video Categories'],

            //======================= Event Categories //permission_category_id = "34" =======================
            ['name' => 'event-category-list', 'permission_category_id' => '34', 'description' => 'List - Event Categories', 'guard_name' => 'web',  'long_description' => 'List - Event Categories'],
            ['name' => 'event-category-create', 'permission_category_id' => '34', 'description' => 'Create - Event Categories', 'guard_name' => 'web',  'long_description' => 'Create - Event Categories'],
            ['name' => 'event-category-show', 'permission_category_id' => '34', 'description' => 'Show - Event Categories', 'guard_name' => 'web',  'long_description' => 'Show - Event Categories'],
            ['name' => 'event-category-edit', 'permission_category_id' => '34', 'description' => 'Edit - Event Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Event Categories'],
            ['name' => 'event-category-delete', 'permission_category_id' => '34', 'description' => 'Delete - Event Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Event Categories'],
            ['name' => 'event-category-restore', 'permission_category_id' => '34', 'description' => 'Restore - Event Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Event Categories'],
            ['name' => 'event-category-force-delete', 'permission_category_id' => '34', 'description' => 'Force delete - Event Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Event Categories'],

            //======================= Program Categories //permission_category_id = "29" =======================
            ['name' => 'program-category-list', 'permission_category_id' => '29', 'description' => 'List - Program Categories', 'guard_name' => 'web',  'long_description' => 'List - Program Categories'],
            ['name' => 'program-category-create', 'permission_category_id' => '29', 'description' => 'Create - Program Categories', 'guard_name' => 'web',  'long_description' => 'Create - Program Categories'],
            ['name' => 'program-category-show', 'permission_category_id' => '29', 'description' => 'Show - Program Categories', 'guard_name' => 'web',  'long_description' => 'Show - Program Categories'],
            ['name' => 'program-category-edit', 'permission_category_id' => '29', 'description' => 'Edit - Program Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Program Categories'],
            ['name' => 'program-category-delete', 'permission_category_id' => '29', 'description' => 'Delete - Program Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Program Categories'],
            ['name' => 'program-category-restore', 'permission_category_id' => '29', 'description' => 'Restore - Program Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Program Categories'],
            ['name' => 'program-category-force-delete', 'permission_category_id' => '29', 'description' => 'Force delete - Program Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Program Categories'],

            //======================= Team Member Categories //permission_category_id = "31" =======================
            ['name' => 'team-member-category-list', 'permission_category_id' => '31', 'description' => 'List - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'List - Team Member Categories'],
            ['name' => 'team-member-category-create', 'permission_category_id' => '31', 'description' => 'Create - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Create - Team Member Categories'],
            ['name' => 'team-member-category-show', 'permission_category_id' => '31', 'description' => 'Show - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Show - Team Member Categories'],
            ['name' => 'team-member-category-edit', 'permission_category_id' => '31', 'description' => 'Edit - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Team Member Categories'],
            ['name' => 'team-member-category-delete', 'permission_category_id' => '31', 'description' => 'Delete - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Team Member Categories'],
            ['name' => 'team-member-category-restore', 'permission_category_id' => '31', 'description' => 'Restore - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Team Member Categories'],
            ['name' => 'team-member-category-force-delete', 'permission_category_id' => '31', 'description' => 'Force delete - Team Member Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Team Member Categories'],

            //======================= Background //permission_category_id = "69" =======================
            ['name' => 'background-list', 'permission_category_id' => '69', 'description' => 'List - Background', 'guard_name' => 'web',  'long_description' => 'List - Background'],
            ['name' => 'background-edit', 'permission_category_id' => '69', 'description' => 'Edit - Background', 'guard_name' => 'web',  'long_description' => 'Edit - Background'],

            //======================= Blog Sub Categories //permission_category_id = "27" =======================
            ['name' => 'blog-sub-category-list', 'permission_category_id' => '27', 'description' => 'List - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'List - Blog Sub Categories'],
            ['name' => 'blog-sub-category-create', 'permission_category_id' => '27', 'description' => 'Create - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Create - Blog Sub Categories'],
            ['name' => 'blog-sub-category-show', 'permission_category_id' => '27', 'description' => 'Show - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Show - Blog Sub Categories'],
            ['name' => 'blog-sub-category-edit', 'permission_category_id' => '27', 'description' => 'Edit - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Blog Sub Categories'],
            ['name' => 'blog-sub-category-delete', 'permission_category_id' => '27', 'description' => 'Delete - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Blog Sub Categories'],
            ['name' => 'blog-sub-category-restore', 'permission_category_id' => '27', 'description' => 'Restore - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Blog Sub Categories'],
            ['name' => 'blog-sub-category-force-delete', 'permission_category_id' => '27', 'description' => 'Force delete - Blog Sub Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Blog Sub Categories'],

            //======================= Partner Categories //permission_category_id = "32" =======================
            ['name' => 'partner-category-list', 'permission_category_id' => '32', 'description' => 'List - Partner Categories', 'guard_name' => 'web',  'long_description' => 'List - Partner Categories'],
            ['name' => 'partner-category-create', 'permission_category_id' => '32', 'description' => 'Create - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Create - Partner Categories'],
            ['name' => 'partner-category-show', 'permission_category_id' => '32', 'description' => 'Show - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Show - Partner Categories'],
            ['name' => 'partner-category-edit', 'permission_category_id' => '32', 'description' => 'Edit - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Partner Categories'],
            ['name' => 'partner-category-delete', 'permission_category_id' => '32', 'description' => 'Delete - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Partner Categories'],
            ['name' => 'partner-category-restore', 'permission_category_id' => '32', 'description' => 'Restore - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Partner Categories'],
            ['name' => 'partner-category-force-delete', 'permission_category_id' => '32', 'description' => 'Force delete - Partner Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Partner Categories'],

            //======================= FAQ Categories //permission_category_id = "33" =======================
            ['name' => 'faq-category-list', 'permission_category_id' => '33', 'description' => 'List - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'List - FAQ Categories'],
            ['name' => 'faq-category-create', 'permission_category_id' => '33', 'description' => 'Create - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Create - FAQ Categories'],
            ['name' => 'faq-category-show', 'permission_category_id' => '33', 'description' => 'Show - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Show - FAQ Categories'],
            ['name' => 'faq-category-edit', 'permission_category_id' => '33', 'description' => 'Edit - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Edit - FAQ Categories'],
            ['name' => 'faq-category-delete', 'permission_category_id' => '33', 'description' => 'Delete - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Delete - FAQ Categories'],
            ['name' => 'faq-category-restore', 'permission_category_id' => '33', 'description' => 'Restore - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Restore - FAQ Categories'],
            ['name' => 'faq-category-force-delete', 'permission_category_id' => '33', 'description' => 'Force delete - FAQ Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - FAQ Categories'],

            //======================= Banner Placements //permission_category_id = "51" =======================
            ['name' => 'banner-placement-list', 'permission_category_id' => '51', 'description' => 'List - Banner Placements', 'guard_name' => 'web',  'long_description' => 'List - Banner Placements'],
            ['name' => 'banner-placement-create', 'permission_category_id' => '51', 'description' => 'Create - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Create - Banner Placements'],
            ['name' => 'banner-placement-show', 'permission_category_id' => '51', 'description' => 'Show - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Show - Banner Placements'],
            ['name' => 'banner-placement-edit', 'permission_category_id' => '51', 'description' => 'Edit - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Edit - Banner Placements'],
            ['name' => 'banner-placement-delete', 'permission_category_id' => '51', 'description' => 'Delete - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Delete - Banner Placements'],
            ['name' => 'banner-placement-restore', 'permission_category_id' => '51', 'description' => 'Restore - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Restore - Banner Placements'],
            ['name' => 'banner-placement-force-delete', 'permission_category_id' => '51', 'description' => 'Force delete - Banner Placements', 'guard_name' => 'web',  'long_description' => 'Force delete - Banner Placements'],

            //======================= Slider Placements //permission_category_id = "75" =======================
            ['name' => 'slider-placement-list', 'permission_category_id' => '75', 'description' => 'List - Slider Placements', 'guard_name' => 'web',  'long_description' => 'List - Slider Placements'],
            ['name' => 'slider-placement-create', 'permission_category_id' => '75', 'description' => 'Create - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Create - Slider Placements'],
            ['name' => 'slider-placement-show', 'permission_category_id' => '75', 'description' => 'Show - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Show - Slider Placements'],
            ['name' => 'slider-placement-edit', 'permission_category_id' => '75', 'description' => 'Edit - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Edit - Slider Placements'],
            ['name' => 'slider-placement-delete', 'permission_category_id' => '75', 'description' => 'Delete - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Delete - Slider Placements'],
            ['name' => 'slider-placement-restore', 'permission_category_id' => '75', 'description' => 'Restore - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Restore - Slider Placements'],
            ['name' => 'slider-placement-force-delete', 'permission_category_id' => '75', 'description' => 'Force delete - Slider Placements', 'guard_name' => 'web',  'long_description' => 'Force delete - Slider Placements'],

            //======================= Sliders //permission_category_id = "75" =======================
            ['name' => 'slider-list', 'permission_category_id' => '75', 'description' => 'List - Sliders', 'guard_name' => 'web',  'long_description' => 'List - Sliders'],
            ['name' => 'slider-create', 'permission_category_id' => '75', 'description' => 'Create - Sliders', 'guard_name' => 'web',  'long_description' => 'Create - Sliders'],
            ['name' => 'slider-show', 'permission_category_id' => '75', 'description' => 'Show - Sliders', 'guard_name' => 'web',  'long_description' => 'Show - Sliders'],
            ['name' => 'slider-edit', 'permission_category_id' => '75', 'description' => 'Edit - Sliders', 'guard_name' => 'web',  'long_description' => 'Edit - Sliders'],
            ['name' => 'slider-delete', 'permission_category_id' => '75', 'description' => 'Delete - Sliders', 'guard_name' => 'web',  'long_description' => 'Delete - Sliders'],
            ['name' => 'slider-restore', 'permission_category_id' => '75', 'description' => 'Restore - Sliders', 'guard_name' => 'web',  'long_description' => 'Restore - Sliders'],
            ['name' => 'slider-force-delete', 'permission_category_id' => '75', 'description' => 'Force delete - Sliders', 'guard_name' => 'web',  'long_description' => 'Force delete - Sliders'],

            //======================= Call To Action //permission_category_id = "76" =======================
            ['name' => 'call-to-action-list', 'permission_category_id' => '76', 'description' => 'List - Call To Action', 'guard_name' => 'web',  'long_description' => 'List - Call To Action'],
            ['name' => 'call-to-action-create', 'permission_category_id' => '76', 'description' => 'Create - Call To Action', 'guard_name' => 'web',  'long_description' => 'Create - Call To Action'],
            ['name' => 'call-to-action-show', 'permission_category_id' => '76', 'description' => 'Show - Call To Action', 'guard_name' => 'web',  'long_description' => 'Show - Call To Action'],
            ['name' => 'call-to-action-edit', 'permission_category_id' => '76', 'description' => 'Edit - Call To Action', 'guard_name' => 'web',  'long_description' => 'Edit - Call To Action'],
            ['name' => 'call-to-action-delete', 'permission_category_id' => '76', 'description' => 'Delete - Call To Action', 'guard_name' => 'web',  'long_description' => 'Delete - Call To Action'],
            ['name' => 'call-to-action-restore', 'permission_category_id' => '76', 'description' => 'Restore - Call To Action', 'guard_name' => 'web',  'long_description' => 'Restore - Call To Action'],
            ['name' => 'call-to-action-force-delete', 'permission_category_id' => '76', 'description' => 'Force delete - Call To Action', 'guard_name' => 'web',  'long_description' => 'Force delete - Call To Action'],

            //======================= Discount Categories (Inventory) //permission_category_id = "10" =======================
            ['name' => 'discount-category-list', 'permission_category_id' => '10', 'description' => 'List - Discount Categories', 'guard_name' => 'web',  'long_description' => 'List - Discount Categories'],
            ['name' => 'discount-category-create', 'permission_category_id' => '10', 'description' => 'Create - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Create - Discount Categories'],
            ['name' => 'discount-category-show', 'permission_category_id' => '10', 'description' => 'Show - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Show - Discount Categories'],
            ['name' => 'discount-category-edit', 'permission_category_id' => '10', 'description' => 'Edit - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Edit - Discount Categories'],
            ['name' => 'discount-category-delete', 'permission_category_id' => '10', 'description' => 'Delete - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Delete - Discount Categories'],
            ['name' => 'discount-category-restore', 'permission_category_id' => '10', 'description' => 'Restore - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Restore - Discount Categories'],
            ['name' => 'discount-category-force-delete', 'permission_category_id' => '10', 'description' => 'Force delete - Discount Categories', 'guard_name' => 'web',  'long_description' => 'Force delete - Discount Categories'],

            //======================= Orders //permission_category_id = "77" =======================
            ['name' => 'order-list', 'permission_category_id' => '77', 'description' => 'List - Orders', 'guard_name' => 'web',  'long_description' => 'List - Orders'],
            ['name' => 'order-show', 'permission_category_id' => '77', 'description' => 'Show - Orders', 'guard_name' => 'web',  'long_description' => 'Show - Orders'],
            ['name' => 'order-edit', 'permission_category_id' => '77', 'description' => 'Edit - Orders', 'guard_name' => 'web',  'long_description' => 'Edit - Orders'],
            ['name' => 'order-delete', 'permission_category_id' => '77', 'description' => 'Delete - Orders', 'guard_name' => 'web',  'long_description' => 'Delete - Orders'],

            //======================= Quotations //permission_category_id = "78" =======================
            ['name' => 'quotation-list', 'permission_category_id' => '78', 'description' => 'List - Quotations', 'guard_name' => 'web',  'long_description' => 'List - Quotations'],
            ['name' => 'quotation-show', 'permission_category_id' => '78', 'description' => 'Show - Quotations', 'guard_name' => 'web',  'long_description' => 'Show - Quotations'],
            ['name' => 'quotation-edit', 'permission_category_id' => '78', 'description' => 'Edit - Quotations', 'guard_name' => 'web',  'long_description' => 'Edit - Quotations'],
            ['name' => 'quotation-delete', 'permission_category_id' => '78', 'description' => 'Delete - Quotations', 'guard_name' => 'web',  'long_description' => 'Delete - Quotations'],

            //======================= Hero Sections //permission_category_id = "79" =======================
            ['name' => 'page-hero-list', 'permission_category_id' => '79', 'description' => 'List - Hero Sections', 'guard_name' => 'web',  'long_description' => 'List - Hero Sections'],
            ['name' => 'page-hero-edit', 'permission_category_id' => '79', 'description' => 'Edit - Hero Sections', 'guard_name' => 'web',  'long_description' => 'Edit - Hero Sections'],

            //======================= How We Work //permission_category_id = "80" =======================
            ['name' => 'how-we-work-list', 'permission_category_id' => '80', 'description' => 'List - How We Work', 'guard_name' => 'web',  'long_description' => 'List - How We Work'],
            ['name' => 'how-we-work-create', 'permission_category_id' => '80', 'description' => 'Create - How We Work', 'guard_name' => 'web',  'long_description' => 'Create - How We Work'],
            ['name' => 'how-we-work-show', 'permission_category_id' => '80', 'description' => 'Show - How We Work', 'guard_name' => 'web',  'long_description' => 'Show - How We Work'],
            ['name' => 'how-we-work-edit', 'permission_category_id' => '80', 'description' => 'Edit - How We Work', 'guard_name' => 'web',  'long_description' => 'Edit - How We Work'],
            ['name' => 'how-we-work-delete', 'permission_category_id' => '80', 'description' => 'Delete - How We Work', 'guard_name' => 'web',  'long_description' => 'Delete - How We Work'],
            ['name' => 'how-we-work-restore', 'permission_category_id' => '80', 'description' => 'Restore - How We Work', 'guard_name' => 'web',  'long_description' => 'Restore - How We Work'],
            ['name' => 'how-we-work-force-delete', 'permission_category_id' => '80', 'description' => 'Force delete - How We Work', 'guard_name' => 'web',  'long_description' => 'Force delete - How We Work'],

        ];

        $created = [];

        foreach ($permissions as $permission) {
            $record = Permission::updateOrCreate(
                ['name' => $permission['name']],
                $permission
            );

            if ($record->wasRecentlyCreated) {
                $created[] = $record;
            }
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Hand permissions added by this run to Super Admin, and to Admin except
        // the Super Admin category (12). Existing permissions are left alone, so
        // re-running never undoes a role someone has customised.
        if ($created !== []) {
            Role::where('name', 'Super Admin')->where('guard_name', 'web')->first()?->givePermissionTo($created);
            Role::where('name', 'Admin')->where('guard_name', 'web')->first()?->givePermissionTo(
                array_filter($created, fn ($permission) => (int) $permission->permission_category_id !== 12)
            );
            app(PermissionRegistrar::class)->forgetCachedPermissions();
        }
    }
}
