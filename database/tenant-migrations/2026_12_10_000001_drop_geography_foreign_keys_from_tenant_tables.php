<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Geography (countries, districts, counties, sub_counties, parishes, villages)
 * moved to the CENTRAL database. A foreign key cannot point at another
 * database, so drop the old constraints that legacy single-site databases
 * still have. Fresh tenants never had them (no-op).
 *
 * Legacy databases keep their old local geography tables untouched; the app
 * no longer reads them (models use the central connection).
 */
return new class extends Migration
{
    private array $foreignKeys = [
        'areas_of_operation' => ['country_id', 'district_id'],
    ];

    public function up()
    {
        foreach ($this->foreignKeys as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                $name = "{$table}_{$column}_foreign";

                if ($this->foreignKeyExists($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->dropForeign($name));
                }
            }
        }
    }

    public function down()
    {
        // Intentionally irreversible: the referenced tables are no longer in this database.
    }

    private function foreignKeyExists(string $table, string $name): bool
    {
        return DB::table('information_schema.table_constraints')
            ->where('constraint_schema', DB::connection()->getDatabaseName())
            ->where('table_name', $table)
            ->where('constraint_name', $name)
            ->where('constraint_type', 'FOREIGN KEY')
            ->exists();
    }
};
