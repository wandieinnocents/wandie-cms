<?php

namespace App\Http\Controllers\BackEnd\Administration;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminRegistry;
use App\Services\Api\ApiAccessService;
use App\Services\Api\Docs\ApiDocs;
use App\Services\Api\Docs\ApiResponseExamples;
use App\Services\Website\Content\ContentRegistry;

/** The client's "API Docs" pages (Super Admins only): every endpoint of the site API. */
class ApiDocsController extends Controller
{
    public function __construct(private ApiDocs $docs, private ApiAccessService $access)
    {
        $this->middleware(function ($request, $next) {
            abort_unless($request->user()?->isSuperAdmin(), 403);

            return $next($request);
        });
    }

    public function index()
    {
        return view('backend.pages_backend.api_docs.index', $this->shared() + ['page' => null]);
    }

    public function show(ApiResponseExamples $examples, string $page)
    {
        $page = $this->docs->page($page);
        abort_unless($page, 404);
        $shared = $this->shared();
        $base = $shared['base'];

        $endpoints = array_map(fn (array $endpoint) => $endpoint + [
            'response' => $examples->success($endpoint, $page, $base),
            'errors' => $examples->errors($endpoint, $base),
            'curl' => ApiDocs::curl($endpoint, $base),
            'javascript' => ApiDocs::javascript($endpoint, $base),
        ], $page['endpoints']);

        return view('backend.pages_backend.api_docs.show', $shared + [
            'page' => $page,
            'reading' => array_filter($endpoints, fn ($e) => $e['method'] === 'GET'),
            'submitting' => array_filter($endpoints, fn ($e) => $e['method'] !== 'GET'),
            'recordFields' => $examples->recordFields($page, $base),
            'switchedOff' => $this->switchedOff($page),
        ]);
    }

    private function shared(): array
    {
        $connection = $this->access->connection(tenant());

        return [
            'connection' => $connection,
            'base' => $connection['base_url'] ?? url('/api/v1'),
            'navigation' => $this->docs->navigation(),
            'searchIndex' => $this->docs->searchIndex(),
        ];
    }

    /** Whether the page's module is off on this site (its endpoints answer 404). */
    private function switchedOff(array $page): bool
    {
        $parts = explode('/', $page['endpoints'][0]['path']);
        $service = $parts[0] === 'admin' ? (AdminRegistry::all()[$parts[1] ?? ''] ?? null) : ContentRegistry::get($parts[0]);

        return $service !== null && ! $service->enabled();
    }
}
