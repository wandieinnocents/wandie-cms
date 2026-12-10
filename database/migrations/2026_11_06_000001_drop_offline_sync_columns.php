<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['point_of_sales', 'clients', 'suppliers', 'expenses', 'studio_asset_hirings'];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'client_uuid')) {
                    $table->dropUnique(['client_uuid']);
                    $table->dropColumn('client_uuid');
                }

                if (Schema::hasColumn($tableName, 'offline_created_at')) {
                    $table->dropColumn('offline_created_at');
                }
            });
        }
    }

    public function down(): void
    {
        //
    }
};
