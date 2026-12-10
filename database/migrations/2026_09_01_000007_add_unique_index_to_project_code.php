<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // De-duplicate any historical blank/duplicate project codes before enforcing uniqueness.
        $duplicates = DB::table('projects')
            ->select('project_code')
            ->whereNotNull('project_code')
            ->where('project_code', '!=', '')
            ->groupBy('project_code')
            ->havingRaw('COUNT(*) > 1')
            ->pluck('project_code');

        foreach ($duplicates as $code) {
            $rows = DB::table('projects')->where('project_code', $code)->orderBy('id')->get(['id']);
            foreach ($rows->skip(1) as $row) {
                DB::table('projects')->where('id', $row->id)->update(['project_code' => $code.'-'.$row->id]);
            }
        }

        Schema::table('projects', function (Blueprint $table) {
            $table->unique('project_code');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['project_code']);
        });
    }
};
