<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/*
| Product sub categories: Parent Category > Category > Sub Category. A product's sub
| category is optional, so existing products and imports keep working unchanged.
*/
return new class extends Migration
{
    /** Each new permission, and the existing one whose holders get it (same access as for categories). */
    private const PERMISSIONS = [
        'product-sub-category-create' => ['Add product sub category', 'product-category-create'],
        'product-sub-category-list' => ['View product sub categories', 'product-category-list'],
        'product-sub-category-show' => ['Show product sub category', 'product-category-show'],
        'product-sub-category-edit' => ['Edit product sub category', 'product-category-edit'],
        'product-sub-category-delete' => ['Delete product sub category', 'product-category-delete'],
        'view-inactive-product-sub-categories' => ['View inactive product sub categories', 'view-inactive-product-categories'],
        'restore-inactive-product-sub-categories' => ['Restore inactive product sub categories', 'restore-inactive-product-categories'],
    ];

    public function up(): void
    {
        Schema::create('product_sub_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained('product_categories');
            $table->string('product_sub_category_code')->nullable();
            $table->string('product_sub_category_name');
            $table->unsignedTinyInteger('product_sub_category_status')->nullable()->default(1);
            $table->string('product_sub_category_image')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('product_sub_category_id')->nullable()->after('product_category_id')
                ->constrained('product_sub_categories')->nullOnDelete();
        });

        foreach (self::PERMISSIONS as $name => [$description, $likeExisting]) {
            $permission = Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['permission_category_id' => 10, 'description' => $description, 'long_description' => '']
            );
            Role::whereHas('permissions', fn ($q) => $q->where('name', $likeExisting))
                ->get()
                ->each(fn (Role $role) => $role->givePermissionTo($permission));
        }
        Role::where('name', 'Super Admin')->first()?->givePermissionTo(array_keys(self::PERMISSIONS));
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_sub_category_id');
        });
        Schema::dropIfExists('product_sub_categories');
        Permission::whereIn('name', array_keys(self::PERMISSIONS))->get()->each->delete();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
