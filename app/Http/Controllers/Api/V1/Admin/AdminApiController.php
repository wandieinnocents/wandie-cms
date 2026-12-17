<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Admin\AdminRecordService;
use App\Services\Api\ApiResponse;
use App\Services\Api\RecordUsers;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The five endpoints every back-office module offers under /api/v1/admin.
 * All need a Sanctum token; logic lives in the module's service
 * (app/Services/Admin/<Section>/<Module>RecordService.php).
 *
 *   GET    /api/v1/admin/{module}        list   ({perm}-list)
 *   GET    /api/v1/admin/{module}/{id}   one    ({perm}-show)
 *   POST   /api/v1/admin/{module}        create ({perm}-create)
 *   PATCH  /api/v1/admin/{module}/{id}   update ({perm}-edit; fields left out keep their value)
 *   DELETE /api/v1/admin/{module}/{id}   delete ({perm}-delete)
 *   GET    /api/v1/admin/{module}?status=trashed, PATCH {id}/restore, DELETE {id}/force-delete
 *          for modules with a trash (the admin screen's own permissions)
 *   PATCH  /api/v1/admin/{module}/{id}/toggle  switch is_active on/off ({perm}-edit; modules
 *          whose service lists "toggle" in $actions)
 */
abstract class AdminApiController extends Controller
{
    /** @var class-string<AdminRecordService> */
    protected string $service;

    protected function service(): AdminRecordService
    {
        return app($this->service);
    }

    public function index(Request $request): JsonResponse
    {
        $service = $this->service();
        $trashed = $request->query('status') === 'trashed';
        $service->authorize($request->user(), $trashed ? 'trash' : 'list');
        $page = $service->paginate($request->query());
        RecordUsers::loadFor($page->items());

        return ApiResponse::success(
            collect($page->items())->map(fn (Model $m) => $this->present($request, $m, $service))->all(),
            meta: ['pagination' => [
                'current_page' => $page->currentPage(),
                'per_page' => $page->perPage(),
                'total' => $page->total(),
                'last_page' => $page->lastPage(),
            ]],
        );
    }

    public function show(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'show');

        return ApiResponse::success($this->present($request, $service->find($id), $service));
    }

    public function store(Request $request): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'create');
        $record = $service->store($request, $request->user());

        return ApiResponse::success($this->present($request, $service->refresh($record), $service), 'Created.', 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'edit');
        $record = $service->find($id);
        $service->fillMissing($record, $request);
        $record = $service->change($record, $request, $request->user());

        return ApiResponse::success($this->present($request, $service->refresh($record), $service), 'Updated.');
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'delete');
        $service->remove($service->find($id), $request->user());

        return ApiResponse::success(null, 'Deleted.');
    }

    public function toggle(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'toggle');
        $record = $service->toggle($service->find($id), $request->user());

        return ApiResponse::success($this->present($request, $service->refresh($record), $service), $record->is_active ? 'Switched on.' : 'Switched off.');
    }

    public function duplicate(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'duplicate');
        $copy = $service->duplicate($id);

        return ApiResponse::success($this->present($request, $service->refresh($copy), $service), 'Duplicated.', 201);
    }

    public function restore(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'restore');
        $record = $service->restore($id, $request->user());

        return ApiResponse::success($this->present($request, $service->refresh($record), $service), 'Restored.');
    }

    public function forceDelete(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorize($request->user(), 'force-delete');
        $service->forceDelete($id, $request->user());

        return ApiResponse::success(null, 'Permanently deleted.');
    }

    protected function present(Request $request, Model $record, AdminRecordService $service): array
    {
        return (new ContentResource($record))->withHidden($service->hidden())->toArray($request);
    }
}
