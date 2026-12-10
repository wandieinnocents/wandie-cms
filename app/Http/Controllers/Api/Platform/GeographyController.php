<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Platform\GeographyService;
use Illuminate\Http\Request;

/**
 * Platform API: shared geography (central DB). {type} is one of
 * countries, districts, counties, sub_counties, parishes, villages.
 */
class GeographyController extends Controller
{
    public function __construct(private GeographyService $geography) {}

    /** ?search=, ?parent=<id> (levels below districts), ?per_page (max 500, default 50). */
    public function index(Request $request, string $type)
    {
        $page = $this->geography->paginate($type, (string) $request->query('search', ''),
            $request->integer('parent') ?: null, $request->integer('per_page', 50));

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

    public function store(Request $request, string $type)
    {
        $data = $this->geography->validate($type, $request->all());
        $row = $this->geography->create($type, $data, $request->user()->id);

        return ApiResponse::success($this->geography->present($type, $row), 'Created.', 201);
    }

    /** Fields left out keep their value. */
    public function update(Request $request, string $type, int $id)
    {
        $current = (array) $this->geography->findOrFail($type, $id);
        $fields = array_keys($this->geography->fields($type));
        $input = $request->only($fields) + array_intersect_key($current, array_flip($fields));

        $data = $this->geography->validate($type, $input, $id);
        $row = $this->geography->update($type, $id, $data, $request->user()->id);

        return ApiResponse::success($this->geography->present($type, $row), 'Updated.');
    }

    /** Refused (422) while the row still has children. */
    public function destroy(string $type, int $id)
    {
        $this->geography->delete($type, $id);

        return ApiResponse::success(null, 'Deleted.');
    }
}
