<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $projectStatuses = DB::table('statuses')->where('type', 'project')->pluck('id', 'slug');
        $taskStatuses = DB::table('statuses')->where('type', 'task')->pluck('id', 'slug');

        if ($projectStatuses->isEmpty() || $taskStatuses->isEmpty()) {
            return;
        }

        $projectDefaultId = DB::table('statuses')->where('type', 'project')->where('is_default', true)->value('id') ?? $projectStatuses->first();
        $taskDefaultId = DB::table('statuses')->where('type', 'task')->where('is_default', true)->value('id') ?? $taskStatuses->first();

        // projects: legacy 1 = Active, 2 = Inactive(->On Hold), anything else/null = Planning (default)
        DB::table('projects')->whereNull('status_id')->where('project_status', 1)->update(['status_id' => $projectStatuses['active'] ?? $projectDefaultId]);
        DB::table('projects')->whereNull('status_id')->where('project_status', 2)->update(['status_id' => $projectStatuses['on-hold'] ?? $projectDefaultId]);
        DB::table('projects')->whereNull('status_id')->update(['status_id' => $projectDefaultId]);

        // project_tasks: legacy 1 = Active(->Open), 2 = Inactive(->Closed), anything else/null = Open (default)
        DB::table('project_tasks')->whereNull('status_id')->where('status', 1)->update(['status_id' => $taskStatuses['open'] ?? $taskDefaultId]);
        DB::table('project_tasks')->whereNull('status_id')->where('status', 2)->update(['status_id' => $taskStatuses['closed'] ?? $taskDefaultId]);
        DB::table('project_tasks')->whereNull('status_id')->update(['status_id' => $taskDefaultId]);
    }

    public function down(): void
    {
        // data-only migration; nothing to reverse
    }
};
