<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Rewrites stored upload URLs from absolute (http://buildmax.test/uploads/...) to
 * root-relative (/uploads/...) in every text column of the database, including
 * JSON-encoded values (http:\/\/buildmax.test\/uploads\/...).
 *
 *   php artisan uploads:relative-urls --dry-run   show what would change
 *   php artisan uploads:relative-urls             apply the changes
 */
class UploadsRelativeUrlsCommand extends Command
{
    protected $signature = 'uploads:relative-urls {--dry-run : List the changes without saving them}';

    protected $description = 'Strip the domain from stored /uploads/ URLs so images work on any domain';

    private const PATTERNS = [
        // http://host/uploads/  ->  /uploads/
        '~https?://[^/\\\\\s"\'<>]+/uploads/~i' => '/uploads/',
        // JSON-escaped: http:\/\/host\/uploads\/  ->  \/uploads\/
        '~https?:\\\\/\\\\/[^/\\\\\s"\'<>]+\\\\/uploads\\\\/~i' => '\\/uploads\\/',
    ];

    public function handle(): int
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
            $table = $column->t;
            $field = $column->c;
            $primary = $keys[$table] ?? [];

            $rows = DB::table($table)
                ->select(array_unique(array_merge($primary, [$field])))
                ->where($field, 'like', '%uploads%')
                ->where($field, 'like', '%http%')
                ->get();

            $changed = 0;
            foreach ($rows as $row) {
                $old = (string) $row->{$field};
                $new = preg_replace(array_keys(self::PATTERNS), array_values(self::PATTERNS), $old);

                if ($new === $old) {
                    continue;
                }

                $changed++;
                if ($dryRun) {
                    $this->line("  {$table}.{$field}: <comment>".str($old)->limit(90)."</comment> -> <info>".str($new)->limit(90).'</info>');

                    continue;
                }

                $query = DB::table($table);
                if ($primary) {
                    foreach ($primary as $key) {
                        $query->where($key, $row->{$key});
                    }
                } else {
                    $query->where($field, $old);
                }
                $query->update([$field => $new]);
            }

            if ($changed) {
                $total += $changed;
                $this->info(sprintf('%s %s.%s: %d row(s)', $dryRun ? 'Would update' : 'Updated', $table, $field, $changed));
            }
        }

        $this->info($total
            ? ($dryRun ? "{$total} value(s) would be updated. Run without --dry-run to apply." : "{$total} value(s) updated.")
            : 'No absolute upload URLs found.');

        return self::SUCCESS;
    }
}
