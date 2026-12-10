<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Moves a tenant's files from the shared public/uploads folder into its own
 * public/uploads/tenants/<id> folder, and rewrites the stored URLs in every text
 * column of the tenant database (plain and JSON-escaped).
 *
 * Files are copied by default, because before per-tenant folders several imported
 * sites could point at the same shared file. Use --move once every tenant that
 * shares the folder has been migrated.
 *
 *   php artisan tenants:move-uploads acme --dry-run
 *   php artisan tenants:move-uploads acme
 *   php artisan tenants:move-uploads --all --move
 */
class TenantMoveUploadsCommand extends Command
{
    protected $signature = 'tenants:move-uploads
        {tenant?* : Tenant id(s)}
        {--all : Every tenant}
        {--move : Delete the shared file after copying it}
        {--dry-run : Show what would change without changing anything}';

    protected $description = "Move tenants' legacy uploads into public/uploads/tenants/<id> and rewrite their URLs";

    /** /uploads/<path> that is not already /uploads/tenants/... (plain and JSON-escaped). */
    private const PATTERNS = [
        'plain' => '~/uploads/(?!tenants/)((?:[A-Za-z0-9._%\-]+/)*[A-Za-z0-9._%\-]+\.[A-Za-z0-9]{2,5})~',
        'json' => '~\\\\/uploads\\\\/(?!tenants\\\\/)((?:[A-Za-z0-9._%\-]+\\\\/)*[A-Za-z0-9._%\-]+\.[A-Za-z0-9]{2,5})~',
    ];

    private array $files = [];

    public function handle(): int
    {
        $ids = $this->option('all') ? Tenant::query()->pluck('id')->all() : (array) $this->argument('tenant');

        if ($ids === []) {
            $this->error('Give one or more tenant ids, or --all.');

            return self::FAILURE;
        }

        foreach ($ids as $id) {
            $tenant = Tenant::find($id);
            if (! $tenant) {
                $this->error("Tenant [{$id}] not found.");

                continue;
            }

            $this->files = [];
            $this->info("Tenant {$id}");
            $tenant->run(fn () => $this->rewrite((string) $id));
            $this->transfer((string) $id);
        }

        return self::SUCCESS;
    }

    private function rewrite(string $id): void
    {
        $dryRun = (bool) $this->option('dry-run');
        $database = DB::getDatabaseName();

        $columns = DB::select(
            "SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = ? AND DATA_TYPE IN ('char','varchar','tinytext','text','mediumtext','longtext','json')",
            [$database]
        );
        $keys = collect(DB::select(
            "SELECT TABLE_NAME AS t, COLUMN_NAME AS c FROM information_schema.KEY_COLUMN_USAGE
             WHERE TABLE_SCHEMA = ? AND CONSTRAINT_NAME = 'PRIMARY'",
            [$database]
        ))->groupBy('t')->map(fn ($rows) => $rows->pluck('c')->all());

        $total = 0;
        foreach ($columns as $column) {
            $primary = $keys[$column->t] ?? [];
            if ($primary === []) {
                continue; // cannot update a single row safely
            }

            $rows = DB::table($column->t)
                ->select(array_unique(array_merge($primary, [$column->c])))
                ->where($column->c, 'like', '%uploads%')
                ->get();

            $changed = 0;
            foreach ($rows as $row) {
                $old = (string) $row->{$column->c};
                $new = $this->replace($old, $id);
                if ($new === $old) {
                    continue;
                }

                $changed++;
                if (! $dryRun) {
                    $query = DB::table($column->t);
                    foreach ($primary as $key) {
                        $query->where($key, $row->{$key});
                    }
                    $query->update([$column->c => $new]);
                }
            }

            if ($changed) {
                $total += $changed;
                $this->line(sprintf('  %s %s.%s: %d row(s)', $dryRun ? 'would update' : 'updated', $column->t, $column->c, $changed));
            }
        }

        $this->line("  {$total} value(s) ".($dryRun ? 'would be updated.' : 'updated.'));
    }

    /** Rewrites references to files that exist in the shared folder; others are left as they are. */
    private function replace(string $value, string $id): string
    {
        $value = preg_replace_callback(self::PATTERNS['plain'], function ($m) use ($id) {
            return $this->remember($m[1], $id) ? "/uploads/tenants/{$id}/{$m[1]}" : $m[0];
        }, $value);

        return preg_replace_callback(self::PATTERNS['json'], function ($m) use ($id) {
            $relative = str_replace('\\/', '/', $m[1]);

            return $this->remember($relative, $id)
                ? '\\/uploads\\/tenants\\/'.$id.'\\/'.$m[1]
                : $m[0];
        }, $value);
    }

    /** Whether the shared file exists (to be copied) or was already copied to the tenant's folder. */
    private function remember(string $relative, string $id): bool
    {
        $relative = rawurldecode($relative);
        if (str_contains($relative, '..')) {
            return false;
        }
        if (! array_key_exists($relative, $this->files)) {
            $this->files[$relative] = is_file(public_path('uploads/'.$relative))
                || is_file(public_path("uploads/tenants/{$id}/{$relative}"));
        }

        return $this->files[$relative];
    }

    private function transfer(string $id): void
    {
        $dryRun = (bool) $this->option('dry-run');
        $copied = 0;

        foreach (array_keys(array_filter($this->files)) as $relative) {
            $from = public_path('uploads/'.$relative);
            $to = public_path("uploads/tenants/{$id}/{$relative}");

            if ($dryRun) {
                $copied++;

                continue;
            }

            File::ensureDirectoryExists(dirname($to), 0755);
            if (is_file($to) || (is_file($from) && File::copy($from, $to))) {
                $copied++;
                if ($this->option('move')) {
                    @unlink($from);
                }
            }
        }

        $this->line(sprintf('  %d file(s) %s.', $copied, $dryRun ? 'would be '.($this->option('move') ? 'moved' : 'copied') : ($this->option('move') ? 'moved' : 'copied')));
    }
}
