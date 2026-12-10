<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $validUserIds = DB::table('users')->pluck('id')->flip();
        $now = now();

        DB::transaction(function () use ($validUserIds, $now) {
            $projects = DB::table('projects')->whereNotNull('project_staff_members')->select('id', 'project_staff_members')->get();

            foreach ($projects as $project) {
                $userIds = json_decode($project->project_staff_members, true) ?: [];
                $rows = [];
                foreach (array_unique($userIds) as $userId) {
                    if (! $userId || ! $validUserIds->has($userId)) {
                        continue;
                    }
                    $exists = DB::table('project_team')->where('project_id', $project->id)->where('user_id', $userId)->exists();
                    if (! $exists) {
                        $rows[] = ['project_id' => $project->id, 'user_id' => $userId, 'created_at' => $now, 'updated_at' => $now];
                    }
                }
                if (! empty($rows)) {
                    DB::table('project_team')->insert($rows);
                }
            }
        });

        DB::transaction(function () use ($validUserIds, $now) {
            $tasks = DB::table('project_tasks')->whereNotNull('assigned_to')->select('id', 'assigned_to')->get();

            foreach ($tasks as $task) {
                $userIds = json_decode($task->assigned_to, true) ?: [];
                $rows = [];
                foreach (array_unique($userIds) as $userId) {
                    if (! $userId || ! $validUserIds->has($userId)) {
                        continue;
                    }
                    $exists = DB::table('project_task_assignees')->where('project_task_id', $task->id)->where('user_id', $userId)->exists();
                    if (! $exists) {
                        $rows[] = ['project_task_id' => $task->id, 'user_id' => $userId, 'created_at' => $now, 'updated_at' => $now];
                    }
                }
                if (! empty($rows)) {
                    DB::table('project_task_assignees')->insert($rows);
                }
            }
        });
    }

    public function down(): void
    {
        // data-only migration; nothing to reverse
    }
};
