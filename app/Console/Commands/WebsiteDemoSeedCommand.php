<?php

namespace App\Console\Commands;

use App\Services\Website\DemoContent\WebsiteDemoDataSeeder;
use Illuminate\Console\Command;

/**
 * Populates and refreshes the website's starting content (WebsiteDemoDataSeeder).
 *
 *   php artisan website:seed-demo                       all modules
 *   php artisan website:seed-demo --only=homepage,about some modules
 *   php artisan website:seed-demo --missing-only        create what is missing, change nothing else
 */
class WebsiteDemoSeedCommand extends Command
{
    protected $signature = 'website:seed-demo
        {--only= : Comma-separated modules to seed (see the list below)}
        {--missing-only : Only create missing records; leave existing ones unchanged}';

    protected $description = 'Populate and update the website demo content (homepage hero and call to action, inner pages, products)';

    public function handle(WebsiteDemoDataSeeder $seeder): int
    {
        $modules = $seeder->modules();

        $only = null;
        if ($this->option('only')) {
            $only = array_values(array_filter(array_map('trim', explode(',', (string) $this->option('only')))));
            $unknown = array_diff($only, array_keys($modules));
            if ($unknown) {
                $this->error('Unknown module(s): '.implode(', ', $unknown));
                $this->line('Available: '.implode(', ', array_keys($modules)));

                return self::INVALID;
            }
        }

        $seeder->onlyMissing((bool) $this->option('missing-only'));
        $this->info('Seeding website content'.($this->option('missing-only') ? ' (missing records only)' : '').'...');

        $failed = false;
        foreach ($modules as $key => [$label]) {
            if ($only !== null && ! in_array($key, $only, true)) {
                continue;
            }

            try {
                $stats = $seeder->seedModule($key);
                $total = array_sum($stats);
                $this->line(sprintf(
                    '  <info>✔</info> %-62s %s',
                    $label,
                    $total === 0 ? '<comment>no content defined</comment>' : sprintf('%d created, %d updated, %d unchanged%s',
                        $stats['created'], $stats['updated'], $stats['unchanged'], $stats['skipped'] ? ", {$stats['skipped']} left in trash" : '')
                ));
            } catch (\Throwable $e) {
                $failed = true;
                $this->line(sprintf('  <error>✘</error> %-62s %s', $label, $e->getMessage()));
                report($e);
            }
        }

        if ($failed) {
            $this->error('Some modules failed; their changes were rolled back. Fix the errors above and run the command again.');

            return self::FAILURE;
        }

        $this->info('Website content is up to date.');

        return self::SUCCESS;
    }
}
