<?php

namespace App\Services\Api\Docs;

use Illuminate\Support\Str;
use RuntimeException;

/**
 * The API Docs pages (admin > Super Admin > API Docs): every endpoint of the site
 * API, one page per module.
 *
 * Read from the Postman collection that `php artisan api:postman` generates from
 * the code, so the docs and Postman always list the same endpoints and fields.
 * The platform folder (central API) is left out: it is not for site clients.
 * Example responses come from ApiResponseExamples.
 */
class ApiDocs
{
    public const COLLECTION = 'documentation/postman/wandie-cms.postman_collection.json';

    /** Page titles for folders whose Postman name does not suit a page. */
    private const TITLES = [
        '1. Account' => 'Account & tokens',
        'Geography (lookups)' => 'Geography',
        '3. Contact feedback' => 'Contact feedback',
        '4. Volunteering' => 'Volunteering',
        '6. Back office (admin)' => 'Back office overview',
        'Website configuration' => 'Settings groups',
        'Reports' => 'Stock reports',
    ];

    /** Fields of requests that Postman only shows as an example body: "METHOD path" => [name, required, type, rules]. */
    private const FIELDS = [
        'POST auth/token' => [
            ['email', true, 'email', 'Email of a user of this site'],
            ['password', true, 'string', ''],
            ['device_name', true, 'string', 'A name for the token, e.g. the app using it. Up to 100 characters'],
            ['abilities', false, 'array', 'What the token may do. Default ["*"]'],
            ['expires_in_days', false, 'integer', '1 to 365. Never expires when left out'],
        ],
        'POST shop/orders/:number/pay' => [['key', true, 'string', 'The order\'s access_key, returned when it was placed']],
        'POST shop/orders/:number/cancel' => [['key', true, 'string', 'The order\'s access_key, returned when it was placed']],
        'PATCH admin/module-switches' => [
            ['on', false, 'array', 'Keys to switch on'],
            ['off', false, 'array', 'Keys to switch off'],
        ],
        'PUT admin/module-switches' => [['modules', true, 'array', 'Exactly the keys that are on; the rest are switched off']],
        'PATCH admin/project-tasks/:id/status' => [['status_id', true, 'integer', 'Id of a project status of type task']],
    ];

    /** Endpoints that answer a file, not JSON: path => how axios should read it. */
    private const FILES = ['admin/products/export' => 'text', 'admin/volunteer-applications/:id/cv' => 'blob', 'resources/:key/download' => 'blob'];

    /** Values for the collection's variables (anything else is an id: 1). */
    private const PLACEHOLDERS = [
        'email' => 'admin@example.com', 'password' => 'your-password', 'order_key' => 'ORDER_ACCESS_KEY',
        'order_number' => 'ORDER_NUMBER', 'cart_key' => 'CART_KEY',
    ];

    private ?array $pages = null;

    /** @return array<string, array> slug => page */
    public function pages(): array
    {
        if ($this->pages !== null) {
            return $this->pages;
        }

        $file = base_path(self::COLLECTION);
        $collection = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        if (! is_array($collection)) {
            throw new RuntimeException('The Postman collection is missing. Run: php artisan api:postman');
        }

        $this->pages = [];
        foreach ($collection['item'] as $folder) {
            match (Str::before($folder['name'], '.')) {
                '1' => $this->collect($folder, 'Getting started', ''),
                '2' => $this->collect($folder, 'Website content', ''),
                '3' => $this->collect($folder, 'Contact feedback', ''),
                '4' => $this->collect($folder, 'Volunteering', ''),
                '5' => $this->collect($folder, 'Shop', ''),
                '6' => $this->collect($folder, 'Back office', 'admin-'),
                default => null,    // 0. Platform (central)
            };
        }

        return $this->pages;
    }

    public function page(string $slug): ?array
    {
        return $this->pages()[$slug] ?? null;
    }

    /** @return array<string, array<string, list<array>>> group => section => pages */
    public function navigation(): array
    {
        $navigation = ['Getting started' => [], 'Contact feedback' => [], 'Volunteering' => [], 'Shop' => [], 'Website content' => [], 'Back office' => []];
        foreach ($this->pages() as $page) {
            $navigation[$page['group']][$page['section']][] = $page;
        }

        return array_filter($navigation);
    }

    /** Every endpoint in one flat list, for the search box. */
    public function searchIndex(): array
    {
        $index = [];
        foreach ($this->pages() as $page) {
            foreach ($page['endpoints'] as $endpoint) {
                $index[] = ['m' => $endpoint['method'], 'p' => self::displayPath($endpoint), 'n' => $endpoint['name'],
                    't' => $page['title'], 'u' => $page['slug'].'#'.$endpoint['id']];
            }
        }

        return $index;
    }

    /* ------------------------------------------------------------------
     | Reading the collection
     * ----------------------------------------------------------------*/

    /** A folder's own requests become a page; its sub-folders are walked the same way. */
    private function collect(array $folder, string $group, string $prefix, string $section = ''): void
    {
        $requests = array_filter($folder['item'], fn ($item) => isset($item['request']));
        if ($requests) {
            $start = in_array($folder['name'], ['Site and pages', 'Geography (lookups)'], true);
            $this->add($folder, $requests, $start ? 'Getting started' : $group, $start ? '' : $section, $prefix);
        }
        foreach ($folder['item'] as $item) {
            if (isset($item['item'])) {
                // "Blog" holds the pages Blogs, Blog Categories, ...: it is their section.
                $holdsPages = collect($item['item'])->contains(fn ($child) => isset($child['item']));
                $this->collect($item, $group, $prefix, $holdsPages ? $item['name'] : $section);
            }
        }
    }

    private function add(array $folder, array $requests, string $group, string $section, string $prefix): void
    {
        $title = self::TITLES[$folder['name']] ?? $folder['name'];
        $slug = $base = $prefix.Str::slug($title);
        for ($i = 2; isset($this->pages[$slug]); $i++) {
            $slug = $base.'-'.$i;
        }

        $endpoints = [];
        foreach ($requests as $item) {
            $endpoint = $this->endpoint($item);
            $id = $endpoint['id'];
            for ($i = 2; isset($endpoints[$endpoint['id']]); $i++) {
                $endpoint['id'] = $id.'-'.$i;
            }
            $endpoints[$endpoint['id']] = $endpoint;
        }

        $this->pages[$slug] = [
            'slug' => $slug, 'title' => $title, 'group' => $group, 'section' => $section,
            'note' => $this->tidy($folder['description'] ?? ''), 'endpoints' => array_values($endpoints),
        ];
    }

    private function endpoint(array $item): array
    {
        $request = $item['request'];
        $path = implode('/', $request['url']['path']);
        $description = $request['description'] ?? '';
        $form = $request['body']['formdata'] ?? [];
        $spoofed = collect($form)->firstWhere('key', '_method')['value'] ?? null;
        $method = $spoofed ?? $request['method'];
        $name = trim(preg_replace('/ \((run this first|[a-z0-9_-]+)\)$/', '', $item['name']));

        $body = null;
        if (($request['body']['mode'] ?? null) === 'raw') {
            $body = json_decode($this->fill($request['body']['raw']), true);
        }

        $params = [];
        foreach ($request['url']['variable'] ?? [] as $variable) {
            $params[$variable['key']] = match ($variable['key']) {
                'page' => ['home', 'A page key from GET /pages'],
                'number' => ['ORDER_NUMBER', 'The order number'],
                'cart' => ['CART_KEY', 'The cart\'s key, returned when it was created'],
                'product' => ['p1', 'The product\'s id, e.g. p1'],
                'key' => ['1', 'The record\'s slug or id'],
                default => ['1', 'The record\'s id'],
            };
        }

        return [
            'id' => Str::slug($name),
            'name' => $name,
            'method' => $method,
            'spoofed' => $spoofed !== null,
            'path' => $path,
            'description' => $this->tidy(Str::before($description, '**Fields**')),
            'public' => ($request['auth']['type'] ?? null) === 'noauth',
            'params' => $params,
            'query' => array_map(fn ($q) => [
                'name' => $q['key'], 'example' => $this->fill((string) $q['value']),
                'description' => $q['description'] ?? $this->queryHelp($q['key']),
                'sent' => empty($q['disabled']),
            ], $request['url']['query'] ?? []),
            'fields' => $this->fields("$method $path", $description),
            'body' => $body,
            'form' => array_values(array_filter($form, fn ($f) => $f['key'] !== '_method')),
        ];
    }

    /** The field table api:postman writes in each description, in plain words. */
    private function fields(string $endpoint, string $description): array
    {
        if (isset(self::FIELDS[$endpoint])) {
            return array_map(fn ($f) => array_combine(['name', 'required', 'type', 'rules'], $f), self::FIELDS[$endpoint]);
        }

        preg_match_all('/^\| `(.+?)` \| (yes)? ?\| (\w+) \| (.*) \|$/m', $description, $rows, PREG_SET_ORDER);

        return array_map(fn ($row) => [
            'name' => $row[1], 'required' => $row[2] === 'yes', 'type' => $row[3],
            // Payment methods differ per site, so the ones of the site the rules were read from are not shown.
            'rules' => $endpoint === 'POST shop/orders' && $row[1] === 'payment'
                ? 'A payment method slug from GET /shop/checkout'
                : $this->explain($row[4], $row[3]),
        ], $rows);
    }

    /** "required, string, max:255" => "Up to 255 characters". */
    private function explain(string $rules, string $type): string
    {
        $number = in_array($type, ['integer', 'number'], true);
        $unit = match ($type) {
            'integer', 'number', 'date' => '', 'file' => ' KB', 'array' => ' items', default => ' characters'
        };

        $words = [];
        foreach (explode(', ', $rules) as $rule) {
            [$name, $value] = array_pad(explode(':', $rule, 2), 2, '');
            $words[] = match ($name) {
                'required', 'nullable', 'sometimes', 'bail', 'string', 'integer', 'numeric', 'boolean', 'array', 'date', 'email', 'file', 'closure' => null,
                'max' => $number ? "At most $value" : 'Up to '.$value.$unit,
                'min' => "At least $value$unit",
                'between' => 'Between '.str_replace(',', ' and ', $value),
                'in' => $value === '' ? null : 'One of: '.str_replace(',', ', ', $value),
                'exists' => 'Id of an existing record ('.str_replace('_', ' ', Str::afterLast(Str::before($value, ','), '.')).')',
                'unique' => 'Must not be in use yet',
                'image' => 'Image',
                'mimes' => str_replace(',', ', ', $value),
                'url', 'web_address' => 'Full web address',
                'alpha_dash' => 'Letters, numbers, - and _ only',
                'same' => "Same as $value",
                'after_or_equal' => "Not before $value",
                'required_with' => "Required with $value",
                'required_without' => "Required when there is no $value",
                'regex' => 'Must match '.$value,
                default => $rule,
            };
        }

        return implode('. ', array_filter($words));
    }

    private function queryHelp(string $name): string
    {
        return match (true) {
            $name === 'page' => 'Page number',
            $name === 'search' => 'Text to look for',
            $name === 'key' => 'The order\'s access_key',
            $name === 'status' => 'Which records to list',
            $name === 'date_from' => 'From this date',
            $name === 'date_to' => 'Up to this date',
            str_starts_with($name, 'filter[') => 'Filter by '.str_replace('_', ' ', trim(substr($name, 7), ']')),
            str_ends_with($name, '_id') => 'Only this '.str_replace('_', ' ', substr($name, 0, -3)),
            default => '',
        };
    }

    /** Takes out what only makes sense inside Postman (saved variables, folder numbers). */
    private function tidy(string $text): string
    {
        $text = preg_replace('/ and saves the token in .*?uses it\./', ' and returns a token.', $text);
        $text = str_replace('Set the `email` and `password` variables first.', '', $text);
        $text = preg_replace('/\s*Saves (?:the new id|the copy\'s id|`order_number`|`cart_key`)[^.\n]*\./', '', $text);
        $text = preg_replace('/\b\d\. (?=[A-Z])/', '', $text);

        return trim($text);
    }

    private function fill(string $text): string
    {
        return preg_replace_callback('/\{\{(\w+)\}\}/', fn ($m) => self::PLACEHOLDERS[$m[1]] ?? '1', $text);
    }

    /* ------------------------------------------------------------------
     | Request samples
     * ----------------------------------------------------------------*/

    /** "blogs/:key" => "/blogs/{key}". */
    public static function displayPath(array $endpoint): string
    {
        return '/'.preg_replace('/:(\w+)/', '{$1}', $endpoint['path']);
    }

    /** The endpoint's path with example values: "blogs/:key" => "blogs/1". */
    public static function examplePath(array $endpoint): string
    {
        $path = $endpoint['path'];
        foreach ($endpoint['params'] as $name => [$example]) {
            $path = str_replace(':'.$name, $example, $path);
        }

        return $path;
    }

    /** The query values the samples send: name => value. */
    private static function exampleQuery(array $endpoint): array
    {
        $query = collect($endpoint['query'])->where('sent', true)->pluck('example', 'name')->all();
        if ($query === [] && collect($endpoint['query'])->contains('name', 'per_page')) {
            $query['per_page'] = 10;
        }

        return $query;
    }

    public static function curl(array $endpoint, string $base): string
    {
        $quote = fn (string $text) => "'".str_replace("'", "'\\''", $text)."'";
        $method = $endpoint['spoofed'] ? 'POST' : $endpoint['method'];
        $query = collect(self::exampleQuery($endpoint))->map(fn ($value, $name) => "$name=$value")->implode('&');
        $url = $base.'/'.self::examplePath($endpoint).($query === '' ? '' : '?'.$query);
        $lines = ['curl '.(isset(self::FILES[$endpoint['path']]) ? '-OJ ' : '').($method === 'GET' ? '' : "-X $method ").$quote($url), '-H "Accept: application/json"'];
        if (! $endpoint['public']) {
            $lines[] = '-H "Authorization: Bearer YOUR_TOKEN"';
        }
        if ($endpoint['form']) {
            if ($endpoint['spoofed']) {
                $lines[] = '-F "_method='.$endpoint['method'].'"';
            }
            foreach (self::sampleForm($endpoint) as $field) {
                $lines[] = '-F '.$quote($field['key'].'='.($field['type'] === 'file' ? '@/path/to/file' : $field['value']));
            }
        } elseif ($endpoint['body'] !== null) {
            $lines[] = '-H "Content-Type: application/json"';
            $lines[] = '-d '.$quote(self::json($endpoint['body']));
        }

        return implode(" \\\n  ", $lines);
    }

    /** An axios call. Axios sets the Content-Type itself, for JSON and for files. */
    public static function javascript(array $endpoint, string $base): string
    {
        $string = fn (mixed $value) => json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $method = strtolower($endpoint['spoofed'] ? 'POST' : $endpoint['method']);
        $file = self::FILES[$endpoint['path']] ?? null;

        $before = '';
        $arguments = [$string($base.'/'.self::examplePath($endpoint))];
        if ($endpoint['form']) {
            $before = "const form = new FormData();\n";
            if ($endpoint['spoofed']) {
                $before .= "form.append('_method', '{$endpoint['method']}');\n";
            }
            foreach (self::sampleForm($endpoint) as $field) {
                $before .= 'form.append('.$string($field['key']).', '.($field['type'] === 'file' ? 'fileInput.files[0]' : $string((string) $field['value'])).");\n";
            }
            $before .= "\n";
            $arguments[] = 'form';
        } elseif ($endpoint['body'] !== null) {
            $arguments[] = self::json($endpoint['body']);
        } elseif (in_array($method, ['post', 'put', 'patch'], true)) {
            $arguments[] = 'null';    // no body: the options are the third argument
        }

        $options = ['{'];
        if ($query = self::exampleQuery($endpoint)) {
            $options[] = '  params: { '.collect($query)->map(fn ($value, $name) => $name.': '.$string($value))->implode(', ').' },';
        }
        if ($file) {
            $options[] = "  responseType: '$file',";
        }
        $options[] = '  headers: {';
        $options[] = "    Accept: 'application/json',";
        if (! $endpoint['public']) {
            $options[] = '    Authorization: `Bearer ${token}`,';
        }
        $options[] = '  },';
        $options[] = '}';
        $arguments[] = implode("\n", $options);

        return "import axios from 'axios';\n\n".$before
            .'const { data: '.($file ? 'file' : 'json')." } = await axios.$method(".implode(', ', $arguments).');';
    }

    public static function json(mixed $value): string
    {
        return (string) json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR);
    }

    /** The form fields a sample sends: the required ones (two of them for an update, where none is), then files. */
    private static function sampleForm(array $endpoint): array
    {
        $text = collect($endpoint['form'])->where('type', 'text');
        $required = $text->filter(fn ($f) => empty($f['disabled']));

        return ($required->isEmpty() ? $text->take(2) : $required)
            ->concat(collect($endpoint['form'])->where('type', 'file'))->values()->all();
    }
}
