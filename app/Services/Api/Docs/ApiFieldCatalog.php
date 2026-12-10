<?php

namespace App\Services\Api\Docs;

use App\Models\User;
use App\Services\Admin\AdminRecordService;
use App\Services\Website\Content\ContentService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;

/**
 * Finds the fields each API write endpoint accepts, for the generated docs
 * (api:postman).
 *
 * The rules are read from the code that really runs: the create action is
 * started inside a rolled-back transaction and stopped the moment it asks the
 * validator to check its input, so the docs can never drift from the rules.
 * Needs an initialised tenant (the rules may query its tables).
 */
class ApiFieldCatalog
{
    private ?User $actor = null;

    /** @var array<string, string> why a module's fields could not be read */
    public array $problems = [];

    /** Fields of a website content module's create/update request. */
    public function content(ContentService $service): array
    {
        $class = $service->formRequest();

        return $class ? $this->fieldsFrom(fn () => app($class), $service->key(), $this->tableOf($service->model())) : [];
    }

    /** Fields of a back-office module's create request. */
    public function admin(AdminRecordService $service): array
    {
        return $this->fieldsFrom(fn () => $service->store(request(), $this->actor()), 'admin/'.$service->key(), $this->tableOf($service->model()));
    }

    /** Fields of a Form Request class (public forms, shop). */
    public function formRequest(string $class): array
    {
        return $this->fieldsFrom(fn () => app($class), class_basename($class));
    }

    /** Fields of a plain rules array (settings groups, hero sections, platform endpoints). */
    public function rules(array $rules, ?string $table = null): array
    {
        return $this->fieldsFromRules($rules, $table);
    }

    /* ------------------------------------------------------------------ */

    /**
     * @return array<string, array{required: bool, type: string, rules: string, example: mixed}>
     */
    private function fieldsFrom(callable $action, string $label, ?string $table = null): array
    {
        return $this->fieldsFromRules($this->capture($action, $label) ?? [], $table);
    }

    private function fieldsFromRules(array $rules, ?string $table = null): array
    {
        $columns = $table ? $this->columns($table) : [];

        $fields = [];
        $rows = [];
        foreach ($rules as $name => $rule) {
            $tokens = $this->tokens($rule);
            if (in_array('prohibited', $tokens, true)) {
                continue;
            }
            $type = $this->type($tokens, $columns[$name] ?? null);
            $example = $this->example((string) $name, $type, $tokens);
            if ($type === 'integer' && ($row = $this->existingRow((string) $name, $tokens))) {
                $example = $row['id'] ?? reset($row);
                $rows[$name] = $row;
            }
            $fields[$name] = [
                'required' => in_array('required', $tokens, true),
                'type' => $type,
                'rules' => implode('|', $tokens),
                'example' => $example,
            ];
        }

        return $this->harmonise($fields, $rows);
    }

    /**
     * Makes example ids agree with each other: a sub-category's own parent
     * id wins over an unrelated first parent. Rows linking to more of the
     * other fields are applied last, so the most specific record decides.
     */
    private function harmonise(array $fields, array $rows): array
    {
        uasort($rows, fn ($a, $b) => count(array_intersect_key($a, $fields)) <=> count(array_intersect_key($b, $fields)));
        foreach ($rows as $row) {
            foreach ($row as $column => $value) {
                if (str_ends_with($column, '_id') && isset($fields[$column]) && $value !== null) {
                    $fields[$column]['example'] = $value;
                }
            }
        }

        return $fields;
    }

    /** A real record an id field may point to (from exists:… or the field name). */
    private function existingRow(string $name, array $tokens): ?array
    {
        $connection = null;
        $table = null;
        $column = 'id';
        $nulls = [];
        foreach ($tokens as $token) {
            if (str_starts_with($token, 'exists:')) {
                $parts = array_map(fn ($p) => trim($p, ' "\''), explode(',', substr($token, 7)));
                $target = array_shift($parts);
                $column = array_shift($parts) ?: 'id';
                $column = strtoupper($column) === 'NULL' ? 'id' : $column;
                [$connection, $table] = str_contains($target, '.') ? explode('.', $target, 2) : [null, $target];
                // Keep "column IS NULL" conditions (e.g. not soft-deleted); equality
                // conditions depend on other input, which harmonise() lines up.
                foreach (array_chunk($parts, 2) as $pair) {
                    if (count($pair) === 2 && strtoupper($pair[1]) === 'NULL') {
                        $nulls[] = $pair[0];
                    }
                }
            }
        }
        if (! $table && str_ends_with($name, '_id')) {
            $table = Str::plural(Str::beforeLast(Str::afterLast($name, '.'), '_id'));
        }
        if (! $table) {
            return null;
        }

        try {
            $db = DB::connection($connection);
            if (! $db->getSchemaBuilder()->hasTable($table)) {
                return null;
            }
            $query = $db->table($table)->orderBy($column);
            foreach ($nulls as $nullColumn) {
                $query->whereNull($nullColumn);
            }
            $row = $query->first();
            if (! $row) {
                return null;
            }
            $row = (array) $row;

            return ['id' => $row[$column] ?? null] + $row;
        } catch (\Throwable) {
            return null;
        }
    }

    private function tableOf(string $model): ?string
    {
        return class_exists($model) ? (new $model)->getTable() : null;
    }

    /** @return array<string, string> column => MySQL type */
    private function columns(string $table): array
    {
        try {
            return collect(DB::select('SHOW COLUMNS FROM `'.str_replace('`', '', $table).'`'))
                ->mapWithKeys(fn ($c) => [$c->Field => strtolower($c->Type)])->all();
        } catch (\Throwable) {
            return [];
        }
    }

    private function capture(callable $action, string $label): ?array
    {
        $factory = app('validator');
        $captured = null;

        $factory->resolver(function ($translator, $data, $rules) {
            throw new CapturedRules($rules);
        });

        Http::fake();
        Mail::fake();
        Queue::fake();
        $this->actAsAdmin();
        $original = request()->all();

        DB::beginTransaction();
        try {
            $action();
            $this->problems[$label] = 'did not validate its input';
        } catch (CapturedRules $rules) {
            $captured = $rules->rules;
        } catch (\Throwable $e) {
            $this->problems[$label] = class_basename($e).': '.Str::limit($e->getMessage(), 120);
        } finally {
            DB::rollBack();
            request()->replace($original);
            (fn () => $this->resolver = null)->call($factory);
        }

        return $captured;
    }

    private function actAsAdmin(): void
    {
        $user = $this->actor();
        Auth::setUser($user);
        request()->setUserResolver(fn () => $user);
    }

    private function actor(): User
    {
        return $this->actor ??= User::query()
            ->whereHas('roles', fn ($q) => $q->where('name', 'Super Admin'))
            ->first() ?? User::query()->firstOrFail();
    }

    /** @return list<string> rule names with parameters, e.g. ['required', 'in:a,b'] */
    private function tokens(mixed $rule): array
    {
        $list = is_string($rule) ? explode('|', $rule) : (array) $rule;

        return array_values(array_filter(array_map(function ($item) {
            if (is_string($item)) {
                return $item;
            }
            if ($item instanceof \Stringable || (is_object($item) && method_exists($item, '__toString'))) {
                return str_replace('"', '', (string) $item);
            }

            return is_object($item) ? Str::snake(class_basename($item)) : null;
        }, $list)));
    }

    private function type(array $tokens, ?string $column = null): string
    {
        $has = fn (string ...$names) => collect($tokens)->contains(
            fn ($t) => in_array(Str::before($t, ':'), $names, true)
        );

        // Older modules often validate only "nullable"; the column says what fits.
        if ($column && ! $has('string', 'file', 'image', 'mimes', 'mimetypes', 'in', 'array', 'email', 'url')) {
            $fromColumn = match (true) {
                str_starts_with($column, 'tinyint(1)') => 'boolean',
                (bool) preg_match('/^(tiny|small|medium|big)?int/', $column) => 'integer',
                (bool) preg_match('/^(decimal|double|float)/', $column) => 'number',
                (bool) preg_match('/^(date|datetime|timestamp)/', $column) => 'date',
                default => null,
            };
            if ($fromColumn && ! $has('boolean', 'integer', 'numeric', 'decimal', 'date', 'date_format')) {
                return $fromColumn;
            }
        }

        return match (true) {
            $has('file', 'image', 'mimes', 'mimetypes') => 'file',
            $has('boolean', 'accepted') => 'boolean',
            $has('integer') => 'integer',
            $has('numeric', 'decimal') => 'number',
            $has('array') => 'array',
            $has('date', 'date_format', 'after', 'before', 'after_or_equal', 'before_or_equal') => 'date',
            $has('email') => 'email',
            $has('url') => 'url',
            $has('exists') => 'integer',
            default => 'string',
        };
    }

    private function example(string $name, string $type, array $tokens): mixed
    {
        $leaf = Str::afterLast($name, '.');
        if ($leaf === '*') {
            $leaf = Str::beforeLast($name, '.');    // a list item: name it after the list
        }

        foreach ($tokens as $token) {
            if (str_starts_with($token, 'in:')) {
                return trim(explode(',', substr($token, 3))[0], '"\'');
            }
            if (str_starts_with($token, 'regex:') && str_contains($token, '^p\\d+')) {
                return 'p1';    // shop product reference, as listed by /shop/catalog
            }
            if (str_starts_with($token, 'min:') && in_array($type, ['integer', 'number'], true)) {
                return str_contains($name, 'year') ? (int) now()->format('Y') : max(1, (int) substr($token, 4));
            }
            if (str_starts_with($token, 'date_format:')) {
                return now()->format(substr($token, 12));
            }
        }

        return match ($type) {
            'file' => null,
            'boolean' => true,
            'integer' => 1,
            'number' => 1000,
            'array' => [],
            'date' => now()->toDateString(),
            'email' => 'jane@example.com',
            'url' => 'https://example.com',
            default => $this->exampleText($leaf),
        };
    }

    private function exampleText(string $field): string
    {
        $f = strtolower($field);

        return match (true) {
            $f === 'target' => 'blog:1',
            $f === 'permission' => 'brand-list',
            $f === 'roles' => 'Admin',
            str_contains($f, 'email') => 'jane@example.com',
            str_contains($f, 'phone') || str_contains($f, 'contact') || str_contains($f, 'mobile') => '+256700000000',
            str_contains($f, 'slug') => 'sample-title',
            str_contains($f, 'colour') || str_contains($f, 'color') => '#0055AA',
            str_contains($f, 'icon') => 'fa fa-star',
            str_contains($f, 'url') || str_contains($f, 'link') || str_contains($f, 'website') => 'https://example.com',
            str_contains($f, 'password') => 'Secret#2026',
            in_array($f, ['description', 'body', 'content', 'details', 'message'], true) => '<p>Sample text.</p>',
            default => 'Sample '.str_replace('_', ' ', $field),
        };
    }

    /* ------------------------------------------------------------------ */

    /** Nests "a.b" and "items.*.x" keys into the JSON body a client sends. */
    public static function body(array $fields, bool $requiredOnly = false): array
    {
        $body = [];
        foreach ($fields as $name => $field) {
            if ($field['type'] === 'file' || ($requiredOnly && ! $field['required'])) {
                continue;
            }
            // Leave a parent array out when its children describe it.
            if ($field['type'] === 'array' && collect(array_keys($fields))->contains(fn ($k) => str_starts_with($k, $name.'.'))) {
                continue;
            }
            data_set($body, str_replace('.*', '.0', $name), $field['example']);
        }

        return $body;
    }

    /** Whether the request must be sent as multipart/form-data. */
    public static function hasFiles(array $fields): bool
    {
        return collect($fields)->contains(fn ($f) => $f['type'] === 'file');
    }

    /** Flattens a nested body into form-data keys: items[0][product_id]. */
    public static function formKeys(array $body, string $prefix = ''): array
    {
        $out = [];
        foreach ($body as $key => $value) {
            $name = $prefix === '' ? (string) $key : $prefix.'['.$key.']';
            if (is_array($value) && $value !== []) {
                $out += self::formKeys($value, $name);
            } else {
                $out[$name] = is_bool($value) ? ($value ? '1' : '0') : (is_array($value) ? '' : (string) $value);
            }
        }

        return $out;
    }
}
