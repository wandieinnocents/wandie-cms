<?php

namespace App\Services\Platform;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use ZipArchive;

/**
 * Tenant backups (roadmap phase 4.5): one zip per backup with
 *   database.sql   every table of the tenant database (structure + rows)
 *   uploads/...    public/uploads/tenants/<id>
 *   storage/...    storage/tenant<id> (private files, e.g. CVs)
 *
 * The dump is written in PHP, so no mysqldump binary is needed. Statements are
 * separated by a marker line so a restore can split them safely.
 */
class TenantBackups
{
    private const SEPARATOR = "\n-- @@wandie@@\n";

    public function backup(Tenant $tenant): string
    {
        $dir = $this->dir($tenant);
        File::ensureDirectoryExists($dir, 0750);
        $file = $dir.'/'.now()->format('Ymd-His').'.zip';

        $sql = tempnam(sys_get_temp_dir(), 'wandie-sql');
        $tenant->run(fn () => $this->dumpDatabase($sql));

        $zip = new ZipArchive;
        if ($zip->open($file, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Cannot create {$file}.");
        }
        $zip->addFile($sql, 'database.sql');
        $this->addFolder($zip, $this->uploadsPath($tenant), 'uploads');
        $this->addFolder($zip, $this->storagePath($tenant), 'storage');
        $zip->setArchiveComment(json_encode(['tenant' => $tenant->getTenantKey(), 'created_at' => now()->toIso8601String()]));
        $zip->close();
        @unlink($sql);

        $this->prune($tenant);

        return $file;
    }

    /** Replaces the tenant's database tables and files with a backup's. */
    public function restore(Tenant $tenant, string $name): void
    {
        $file = $this->path($tenant, $name);
        $work = storage_path('app/restore-'.uniqid());
        File::ensureDirectoryExists($work);

        try {
            $zip = new ZipArchive;
            if ($zip->open($file) !== true) {
                throw new RuntimeException('The backup file cannot be opened.');
            }
            $zip->extractTo($work);
            $zip->close();

            $sql = file_get_contents($work.'/database.sql');
            $tenant->run(function () use ($sql) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0');
                foreach ($this->tables() as $table) {
                    DB::statement('DROP TABLE IF EXISTS `'.$table.'`');
                }
                foreach (explode(self::SEPARATOR, $sql) as $statement) {
                    if (trim($statement) !== '') {
                        DB::unprepared($statement);
                    }
                }
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            });

            foreach (['uploads' => $this->uploadsPath($tenant), 'storage' => $this->storagePath($tenant)] as $folder => $target) {
                File::deleteDirectory($target);
                if (is_dir($work.'/'.$folder)) {
                    File::copyDirectory($work.'/'.$folder, $target);
                }
            }
        } finally {
            File::deleteDirectory($work);
        }
    }

    /** @return list<array{name: string, size: int, created_at: int}> newest first */
    public function list(Tenant $tenant): array
    {
        return collect(glob($this->dir($tenant).'/*.zip') ?: [])
            ->map(fn ($f) => ['name' => basename($f), 'size' => filesize($f), 'created_at' => filemtime($f)])
            ->sortByDesc('name')->values()->all();
    }

    public function path(Tenant $tenant, string $name): string
    {
        $file = $this->dir($tenant).'/'.basename($name);
        if (! preg_match('/^\d{8}-\d{6}\.zip$/', basename($name)) || ! is_file($file)) {
            throw new RuntimeException('Backup not found.');
        }

        return $file;
    }

    public function prune(Tenant $tenant): void
    {
        $keep = max(1, (int) config('platform.backups.keep', 7));
        foreach (array_slice($this->list($tenant), $keep) as $old) {
            @unlink($this->dir($tenant).'/'.$old['name']);
        }
    }

    private function dumpDatabase(string $file): void
    {
        $out = fopen($file, 'w');
        $pdo = DB::connection()->getPdo();

        foreach ($this->tables() as $table) {
            $create = (array) DB::selectOne('SHOW CREATE TABLE `'.$table.'`');
            fwrite($out, array_values($create)[1].';'.self::SEPARATOR);

            DB::table($table)->orderByRaw('1')->chunk(500, function ($rows) use ($out, $pdo, $table) {
                $values = $rows->map(function ($row) use ($pdo) {
                    return '('.implode(',', array_map(
                        fn ($v) => $v === null ? 'NULL' : $pdo->quote((string) $v),
                        (array) $row
                    )).')';
                })->implode(",\n");

                $columns = implode(',', array_map(fn ($c) => '`'.$c.'`', array_keys((array) $rows->first())));
                fwrite($out, "INSERT INTO `{$table}` ({$columns}) VALUES\n{$values};".self::SEPARATOR);
            });
        }

        fclose($out);
    }

    /** @return list<string> */
    private function tables(): array
    {
        return array_map(fn ($row) => array_values((array) $row)[0], DB::select("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'"));
    }

    private function addFolder(ZipArchive $zip, string $path, string $prefix): void
    {
        if (! is_dir($path)) {
            return;
        }

        foreach (File::allFiles($path) as $file) {
            $zip->addFile($file->getPathname(), $prefix.'/'.str_replace('\\', '/', $file->getRelativePathname()));
        }
    }

    private function dir(Tenant $tenant): string
    {
        return rtrim(config('platform.backups.path'), '/\\').'/'.$tenant->getTenantKey();
    }

    private function uploadsPath(Tenant $tenant): string
    {
        return public_path('uploads/tenants/'.$tenant->getTenantKey());
    }

    private function storagePath(Tenant $tenant): string
    {
        return base_path('storage/'.config('tenancy.filesystem.suffix_base', 'tenant').$tenant->getTenantKey());
    }
}
