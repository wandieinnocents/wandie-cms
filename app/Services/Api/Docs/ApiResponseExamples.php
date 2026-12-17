<?php

namespace App\Services\Api\Docs;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Http\Controllers\Api\V1\Admin\Sales\PaymentController;
use App\Http\Controllers\Api\V1\ContentApiController;
use App\Http\Resources\V1\ContentResource;
use App\Models\PageHero;
use App\Models\Product;
use App\Services\Api\RecordUsers;
use App\Services\Website\Engagement\ContactInquiryService;
use App\Services\Website\Engagement\VolunteerApplicationService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;
use Illuminate\Routing\Route as ApiRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Example responses for the API Docs pages. Nothing is saved:
 *   - modules: an unsaved sample record, put through the endpoint's own
 *     controller, so the keys and formats are the real ones
 *   - other GET endpoints (site, pages, settings, ...): the endpoint's answer
 *     for this site, shortened
 *   - token, form and order endpoints: written by hand in writtenExample()
 * Must run inside the tenant.
 */
class ApiResponseExamples
{
    /** Success answers of the shared module endpoints: controller method => [status, message]. */
    private const MODULE_ANSWERS = [
        'index' => [200, 'OK'], 'show' => [200, 'OK'], 'store' => [201, 'Created.'], 'update' => [200, 'Updated.'],
        'toggle' => [200, 'Switched on.'], 'duplicate' => [201, 'Duplicated.'], 'restore' => [200, 'Restored.'],
        'status' => [200, 'Task moved.'],
    ];

    /** @var array<string, array<string, string>> table => column => type */
    private array $columns = [];

    /** @return array{status: int, body: array|string|null, from_site: bool} */
    public function success(array $endpoint, array $page, string $base): array
    {
        if ($written = $this->writtenExample($endpoint)) {
            return ['status' => $written[0], 'body' => $written[1] === null ? $written[2] : $this->envelope(...$written), 'from_site' => false];
        }

        $request = $this->request($endpoint, $base);
        $route = Route::getRoutes()->match($request);
        [$class, $method] = $this->action($route);

        if (is_subclass_of($class, ContentApiController::class) || is_subclass_of($class, AdminApiController::class)) {
            return ['from_site' => false] + $this->moduleExample(app($class), $method, $page, $request);
        }

        return $this->siteExample($endpoint, $route, $request, $base);
    }

    /** The fields of a module's record: [name, type, example]. Empty for pages that are not a module. */
    public function recordFields(array $page, string $base): array
    {
        $show = collect($page['endpoints'])->first(fn ($e) => $e['method'] === 'GET' && preg_match('~^[^:]+/:(id|key)$~', $e['path']));
        $answer = $show ? $this->success($show, $page, $base) : null;
        if (! $answer || $answer['from_site'] || ! is_array($answer['body']['data'] ?? null)) {
            return [];
        }

        return collect($answer['body']['data'])->map(fn ($value, $name) => [
            'name' => $name,
            'type' => match (true) {
                is_bool($value) => 'boolean', is_int($value) => 'integer', is_float($value) => 'number',
                is_array($value) => array_is_list($value) ? 'array' : 'object', $value === null => 'null', default => 'string',
            },
            'example' => match (true) {
                ! is_array($value) => Str::limit((string) json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 60),
                is_array($value[0] ?? null) => 'A list of: '.implode(', ', array_keys($value[0])),
                array_is_list($value) => '[ ... ]',
                default => implode(', ', array_keys($value)),
            },
        ])->values()->all();
    }

    /** Errors to expect: status => when. */
    public function errors(array $endpoint, string $base): array
    {
        $path = $endpoint['path'];
        $errors = [];
        if (! $endpoint['public']) {
            $errors[401] = 'No token, or it expired, was revoked or belongs to another site';
            if (! preg_match('~^(me|auth/)~', $path)) {
                $errors[403] = 'The token or its user may not do this';
            }
        }
        if ($endpoint['params']) {
            $errors[404] = 'No record with that '.array_key_first($endpoint['params']).', or the module is switched off';
        }
        if ($endpoint['fields']) {
            $errors[422] = 'A field is missing or not valid: see errors';
        }
        if (str_ends_with($path, '/force-delete')) {
            $errors[409] = 'Other records still use this one';
        }
        $errors = match ($endpoint['method'].' '.$path) {
            'POST shop/orders' => [503 => 'Online ordering is switched off', 502 => 'The payment provider could not start the payment',
                404 => 'The cart was not found, or was ordered already', 409 => 'The cart is already being ordered',
                422 => 'A field is not valid, the cart is empty, or errors.unavailable lists products no longer sold'],
            'POST shop/orders/track' => [404 => 'No order with this number and email'],
            'POST shop/orders/:number/cancel' => [409 => 'It is confirmed, paid, already cancelled, or a payment is still open'],
            'POST shop/quotations' => [503 => 'Quotation requests are switched off'],
            'POST shop/orders/:number/pay' => [422 => 'The order is not paid online', 409 => 'The order is already paid',
                410 => 'The order was cancelled, or online payment is off', 502 => 'The payment provider could not start the payment'],
            'POST admin/payments', 'POST admin/payments/:id/verify' => [502 => 'Flutterwave refused or could not be reached'],
            default => str_starts_with($path, 'shop/cart') ? [503 => 'Online ordering is switched off'] : [],
        } + $errors;
        if (str_starts_with($path, 'shop/cart/')) {
            $errors[404] = str_contains($path, ':product') ? 'No such cart, or the product is not in it' : 'No such cart: it expired or was ordered. Create a new one';
        }

        foreach (Route::getRoutes()->match($this->request($endpoint, $base))->gatherMiddleware() as $middleware) {
            if (is_string($middleware) && preg_match('/^throttle:(\d+),(\d+)(,[\w-]+)?$/', $middleware, $m)) {
                $errors[429] = "More than {$m[1]} calls in ".($m[2] === '1' ? 'a minute' : "{$m[2]} minutes");
            }
        }
        ksort($errors);

        return $errors;
    }

    /* ------------------------------------------------------------------ */

    private function request(array $endpoint, string $base): Request
    {
        $path = ApiDocs::examplePath($endpoint);
        if ($endpoint['path'] === 'shop/products/:product') {
            $path = 'shop/products/p'.(Product::sellableOnline()->min('id') ?? 1);    // one this site really sells
        }
        $request = Request::create($base.'/'.$path, $endpoint['method']);
        $request->setUserResolver(fn () => auth()->user());

        return $request;
    }

    /** @return array{0: class-string, 1: string} */
    private function action(ApiRoute $route): array
    {
        return explode('@', $route->getAction('uses'));
    }

    private function envelope(int $status, string $message, mixed $data = null, ?array $meta = null): array
    {
        return ['success' => true, 'status_code' => $status, 'message' => $message]
            + ($data === null ? [] : ['data' => $data]) + ($meta === null ? [] : ['meta' => $meta]);
    }

    private function moduleExample(object $controller, string $method, array $page, Request $request): array
    {
        if (in_array($method, ['destroy', 'forceDelete'], true)) {
            $message = $method === 'forceDelete' ? 'Permanently deleted.'
                : ($controller instanceof ContentApiController ? 'Moved to trash.' : 'Deleted.');

            return ['status' => 200, 'body' => $this->envelope(200, $message)];
        }

        $record = rescue(function () use ($controller, $method, $page, $request) {
            $service = (fn () => $this->service())->call($controller);
            $model = $this->sample(new ($service->model()), $service->relations($method !== 'index'), $this->requestValues($page));

            return $this->sampleUsers((fn () => $this->present($request, $model, $service))->call($controller));
        });
        if ($record === null) {
            return ['status' => 200, 'body' => null];
        }

        if ($controller instanceof PaymentController && $method === 'verify') {
            return ['status' => 200, 'body' => $this->envelope(200, 'Payment status: paid.', array_replace($record, ['status' => 'paid']))];
        }
        if ($controller instanceof PaymentController && $method === 'store') {
            $url = 'https://checkout.flutterwave.com/v3/hosted/pay/...';
            $record = array_replace($record, ['transaction_id' => null, 'status' => 'pending', 'verified_at' => null]);

            return ['status' => 201, 'body' => $this->envelope(201, 'Payment started.', ['payment' => $record, 'payment_url' => $url, 'redirect' => $url])];
        }

        [$status, $message] = self::MODULE_ANSWERS[$method];

        return ['status' => $status, 'body' => $method === 'index'
            ? $this->envelope($status, $message, [$record], ['pagination' => ['current_page' => 1, 'per_page' => 20, 'total' => 1, 'last_page' => 1]])
            : $this->envelope($status, $message, $record)];
    }

    /** Runs a read-only endpoint for this site and shortens the answer. Never runs one that saves. */
    private function siteExample(array $endpoint, ApiRoute $route, Request $request, string $base): array
    {
        if ($endpoint['path'] === 'admin/page-heroes/:page') {
            $hero = rescue(fn () => $this->sampleUsers(ContentResource::record($this->sample(new PageHero, [], []), $request->getSchemeAndHttpHost())));

            return ['status' => 200, 'body' => $hero ? $this->envelope(200, 'Saved.', $hero) : null, 'from_site' => false];
        }

        $message = null;
        if ($endpoint['method'] !== 'GET') {
            // Saving settings or module switches answers what reading them does.
            $message = $endpoint['path'] === 'admin/module-switches' ? 'Modules saved.' : 'Saved.';
            $request = $this->request(['method' => 'GET'] + $endpoint, $base);
            $route = Route::getRoutes()->match($request);
        }

        [$class, $method] = $this->action($route);
        $answer = rescue(fn () => app()->call([app($class), $method], ['request' => $request] + $route->parameters())->getData(true), null, false);
        if ($answer !== null && $message) {
            $answer['message'] = $message;
        }

        return ['status' => 200, 'body' => $this->shorten($answer), 'from_site' => true];
    }

    private function shorten(mixed $value): mixed
    {
        if (is_string($value)) {
            return Str::limit($value, 140);
        }
        if (! is_array($value)) {
            return $value;
        }

        return array_map(fn ($item) => $this->shorten($item), array_is_list($value) ? array_slice($value, 0, 2) : $value);
    }

    /* ------------------------------------------------------------------
     | Sample records
     * ----------------------------------------------------------------*/

    /** The example values of the page's Create request, so request and response agree. */
    private function requestValues(array $page): array
    {
        $create = collect($page['endpoints'])->first(fn ($e) => $e['method'] === 'POST' && ! str_contains($e['path'], ':') && ($e['body'] || $e['form']));
        $values = $create['body'] ?? collect($create['form'] ?? [])->where('type', 'text')->pluck('value', 'key')->all();

        return array_filter($values, fn ($value, $key) => is_string($value) && $value !== '' && $key !== 'icon', ARRAY_FILTER_USE_BOTH);
    }

    /** Fills an unsaved model with an example value per column, and its relations. */
    private function sample(Model $model, array $relations, array $values, ?array $only = null): Model
    {
        $attributes = [];
        foreach ($this->columns($model) as $column => $type) {
            if ($only === null || in_array($column, $only, true)) {
                $attributes[$column] = $this->value($model, $column, $type, $values[$column] ?? null);
            }
        }
        $model->setRawAttributes($attributes, true);

        foreach ($relations as $relation) {
            [$path, $columns] = array_pad(explode(':', $relation, 2), 2, null);
            [$name, $nested] = array_pad(explode('.', $path, 2), 2, null);
            $link = $model->{$name}();
            if ($link instanceof MorphTo) {
                continue;
            }
            $related = $this->sample($link->getRelated()->newInstance(), $nested ? [$nested.($columns ? ':'.$columns : '')] : [], [],
                $columns && ! $nested ? explode(',', $columns) : null);
            $single = $link instanceof BelongsTo || $link instanceof HasOne || $link instanceof MorphOne || $link instanceof HasOneThrough;
            $model->setRelation($name, $single ? $related : $related->newCollection([$related]));
        }

        return $model;
    }

    /** A made-up person in created_by and updated_by, not the site's own user 1. */
    private function sampleUsers(array $record): array
    {
        foreach ($record as $key => $value) {
            if (in_array($key, RecordUsers::FIELDS, true)) {
                $record[$key] = ['id' => 1, 'name' => 'Jane Doe'];
            } elseif (is_array($value)) {
                $record[$key] = $this->sampleUsers($value);
            }
        }

        return $record;
    }

    private function columns(Model $model): array
    {
        return $this->columns[$model->getTable()] ??= collect($model->getConnection()->select('SHOW COLUMNS FROM `'.$model->getTable().'`'))
            ->mapWithKeys(fn ($column) => [$column->Field => strtolower($column->Type)])->all();
    }

    private function value(Model $model, string $column, string $type, ?string $example): mixed
    {
        return match (true) {
            $model->hasCast($column, ['array', 'json', 'object', 'collection']), str_starts_with($type, 'json') => '[]',
            $column === 'deleted_at' => null,
            str_starts_with($type, 'tinyint(1)') => 1,
            (bool) preg_match('/^(tiny|small|medium|big)?int/', $type) => str_contains($column, 'year') ? 2026 : 1,
            (bool) preg_match('/^(decimal|double|float)/', $type) => '1000.00',
            (bool) preg_match('/^(datetime|timestamp)/', $type) => '2026-01-15 09:30:00',
            $type === 'date' => '2026-01-15',
            $type === 'time' => '09:30:00',
            str_starts_with($type, 'year') => 2026,
            $column === 'status' && $example === 'draft' => 'published',
            $example !== null => $example,
            str_starts_with($type, 'enum') => Str::before(Str::after($type, "'"), "'"),
            default => $this->text($column),
        };
    }

    private function text(string $column): string
    {
        return match (true) {
            preg_match('/(image|photo|logo|thumbnail|avatar)/', $column) && ! preg_match('/(alt|caption|title|url|position|size|settings)/', $column) => '/uploads/website/sample.jpg',
            (bool) preg_match('/(^|_)file$/', $column) => '/uploads/website/sample.pdf',
            str_contains($column, 'email') => 'jane@example.com',
            str_contains($column, 'phone') => '+256700000000',
            str_contains($column, 'slug') => 'sample-title',
            $column === 'icon' => 'star',
            str_contains($column, 'url') || str_contains($column, 'link') => 'https://example.com',
            str_contains($column, 'color') || str_contains($column, 'colour') => '#0055AA',
            $column === 'first_name' => 'Jane',
            $column === 'last_name' => 'Doe',
            default => 'Sample '.str_replace('_', ' ', $column),
        };
    }

    /* ------------------------------------------------------------------ */

    /**
     * [status, message, data] for endpoints that cannot be sampled (a null message
     * means a plain, non-JSON body). Update it when one of these answers changes.
     */
    private function writtenExample(array $endpoint): ?array
    {
        $at = '2026-01-15T09:30:00+03:00';
        $user = ['id' => 1, 'first_name' => 'Jane', 'last_name' => 'Doe', 'email' => 'admin@example.com', 'username' => 'jane', 'roles' => ['Super Admin'], 'created_at' => $at];
        $order = [
            'number' => 'ORDER_NUMBER', 'date' => $at, 'status' => 'pending', 'statusLabel' => 'Pending',
            'customer' => ['firstName' => 'Jane', 'lastName' => 'Doe', 'phone' => '+256700000000', 'email' => 'jane@example.com',
                'company' => '', 'address' => 'Plot 1, Main Street', 'city' => 'Kampala', 'notes' => ''],
            'delivery' => 'delivery', 'payment' => 'pesapal', 'paymentLabel' => 'Pesapal', 'paymentStatus' => 'unpaid', 'online' => true, 'retryUrl' => null,
            'items' => [['id' => 'p1', 'name' => 'Sample product', 'unit' => 'Piece', 'price' => 50000, 'qty' => 1, 'total' => 50000, 'image' => null]],
            'totals' => ['subtotal' => 50000, 'delivery' => 0, 'total' => 50000],
        ];
        $pay = 'https://pay.pesapal.com/iframe/...';
        $cart = [
            'key' => 'CART_KEY',
            'items' => [['id' => 'p1', 'name' => 'Sample product', 'unit' => 'Piece', 'image' => null, 'price' => 45000, 'old_price' => 50000,
                'qty' => 2, 'total' => 90000, 'available' => true, 'in_stock' => true]],
            'count' => 2, 'currency' => 'UGX', 'totals' => ['subtotal' => 90000, 'delivery' => 0, 'total' => 90000], 'ready' => true, 'expires_at' => $at,
        ];
        $emptied = array_replace($cart, ['items' => [], 'count' => 0, 'totals' => ['subtotal' => 0, 'delivery' => 0, 'total' => 0], 'ready' => false]);

        return match ($endpoint['method'].' '.$endpoint['path']) {
            'POST auth/token' => [201, 'Token created.', ['token' => '3|wcms_Qm9...', 'token_type' => 'Bearer', 'abilities' => ['*'], 'expires_at' => null, 'user' => $user]],
            'DELETE auth/token', 'DELETE auth/tokens/:id' => [200, 'Token revoked.'],
            'GET me' => [200, 'OK', $user + ['abilities' => ['*']]],
            'GET auth/tokens' => [200, 'OK', [['id' => 3, 'name' => 'Next.js website', 'abilities' => ['content:read'], 'last_used_at' => $at, 'expires_at' => null, 'created_at' => $at, 'is_current' => true]]],
            'POST contact-feedback' => [201, ContactInquiryService::THANKS],
            'POST volunteering/applications' => [201, app(VolunteerApplicationService::class)->thanks()],
            'GET shop/cart/:cart' => [200, 'OK', $cart],
            'POST shop/cart' => [201, 'Cart created.', $cart],
            'POST shop/cart/:cart/items' => [200, 'Added to the cart.', $cart],
            'PATCH shop/cart/:cart/items/:product' => [200, 'Cart updated.', $cart],
            'DELETE shop/cart/:cart/items/:product' => [200, 'Removed from the cart.', $emptied],
            'DELETE shop/cart/:cart' => [200, 'Cart emptied.', $emptied],
            'POST shop/orders/track' => [200, 'OK', ['order' => $order, 'access_key' => 'ORDER_ACCESS_KEY']],
            'POST shop/orders/:number/cancel' => [200, 'Order cancelled.', array_replace($order, ['status' => 'cancelled', 'statusLabel' => 'Cancelled'])],
            'POST shop/orders' => [201, 'Order received.', ['order' => $order, 'access_key' => 'ORDER_ACCESS_KEY', 'redirect' => $pay, 'payment_url' => $pay]],
            'GET shop/orders/:number' => [200, 'OK', $order],
            'POST shop/orders/:number/pay' => [200, 'Payment started.', ['payment_url' => $pay, 'redirect' => $pay]],
            'POST shop/quotations' => [201, 'Quotation request received.', ['quote' => [
                'number' => 'QUOTATION_NUMBER', 'date' => $at, 'validUntil' => '2026-01-29T00:00:00+03:00',
                'customer' => ['name' => 'Jane Doe', 'company' => '', 'phone' => '+256700000000', 'email' => 'jane@example.com', 'type' => 'Supply',
                    'location' => 'Kampala', 'budget' => '', 'start' => '2026-02-01', 'notes' => 'What I need...'],
            ]]],
            'POST admin/products/import' => [200, 'Import finished.', ['created' => 10, 'updated' => 2, 'variants_created' => 4, 'variants_updated' => 0, 'notes' => []]],
            'GET resources/:key/download' => [200, null, 'The file, not JSON.'],
            'GET admin/volunteer-applications/:id/cv' => [200, null, 'The file (PDF or Word), not JSON.'],
            'GET admin/products/export' => [200, null, 'A CSV file (text/csv), not JSON.'],
            default => null,
        };
    }
}
