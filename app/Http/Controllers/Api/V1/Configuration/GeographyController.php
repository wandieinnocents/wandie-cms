<?php

namespace App\Http\Controllers\Api\V1\Configuration;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Platform\GeographyService;
use Illuminate\Http\Request;

/**
 * Read-only lookups of the shared geography (central DB), e.g. for country_id,
 * district_id on clients and areas of operation. Managed by platform admins only.
 *   GET /api/v1/geography/{type}       ?search= ?parent=<id> ?per_page (max 500)
 *   GET /api/v1/geography/{type}/{id}
 */
class GeographyController extends Controller
{
    public function __construct(private GeographyService $geography) {}

    public function index(Request $request, string $type)
    {
        $page = $this->geography->paginate($type, (string) $request->query('search', ''),
            $request->integer('parent') ?: null, $request->integer('per_page', 100));

        return ApiResponse::success(
            collect($page->items())->map(fn ($row) => $this->geography->present($type, $row))->all(),
            meta: ['pagination' => [
                'current_page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'last_page' => $page->lastPage(),
            ]],
        );
    }

    public function show(string $type, int $id)
    {
        return ApiResponse::success($this->geography->present($type, $this->geography->findOrFail($type, $id)));
    }
}
