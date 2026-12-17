<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ContentResource;
use App\Services\Api\ApiResponse;
use App\Services\Api\RecordUsers;
use App\Services\Website\Content\ContentService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * The five endpoints every content module offers. A module controller only
 * names its service; all logic lives in the service
 * (app/Services/Website/<Section>/<Module>Service.php).
 *
 *   GET    /api/v1/{module}               public list: ?page ?per_page ?search ?filter[x] ?sort
 *   GET    /api/v1/{module}/{slug|id}     one public record
 *   POST   /api/v1/{module}               create  (token ability "{module}:write" + permission)
 *   PATCH  /api/v1/{module}/{id}          update  (fields left out keep their value)
 *   DELETE /api/v1/{module}/{id}          move to trash
 *   PATCH  /api/v1/{module}/{id}/restore  take out of the trash
 *   DELETE /api/v1/{module}/{id}/force-delete  delete a trashed record for good
 *   PATCH  /api/v1/{module}/{id}/toggle   switch on / off
 *   POST   /api/v1/{module}/{id}/duplicate  copy (same rules as the admin's duplicate button)
 *
 * List and show take ?status=all|inactive|trashed (default public) to see what
 * visitors cannot; that needs a token (ContentService::authorizeManage()).
 */
abstract class ContentApiController extends Controller
{
    /** @var class-string<ContentService> */
    protected string $service;

    protected function service(): ContentService
    {
        return app($this->service);
    }

    public function index(Request $request): JsonResponse
    {
        $service = $this->service();
        $options = ['status' => $this->status($request, $service)] + $request->query();

        return $this->paginated($request, $service->paginate($options), $service);
    }

    public function show(Request $request, string $key): JsonResponse
    {
        $service = $this->service();
        $record = $service->find($key, $this->status($request, $service));
        abort_unless($record, 404);

        return ApiResponse::success($this->present($request, $record, $service));
    }

    public function store(Request $request): JsonResponse
    {
        $service = $this->service();
        $service->authorizeWrite($request->user(), 'create');

        $record = $service->create(app($service->formRequest()), $request->user());

        return ApiResponse::success($this->present($request, $record, $service), 'Created.', 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeWrite($request->user(), 'edit');

        $record = $service->findForWrite($id);
        $service->fillMissing($record, $request);
        $record = $service->update($record, app($service->formRequest()), $request->user());

        return ApiResponse::success($this->present($request, $record, $service), 'Updated.');
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeWrite($request->user(), 'delete');

        $service->delete($service->findForWrite($id), $request->user());

        return ApiResponse::success(null, 'Moved to trash.');
    }

    public function restore(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeManage($request->user(), 'restore');

        return ApiResponse::success($this->present($request, $service->restore($id, $request->user()), $service), 'Restored.');
    }

    public function forceDelete(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeManage($request->user(), 'force-delete');
        $service->forceDelete($id);

        return ApiResponse::success(null, 'Permanently deleted.');
    }

    public function duplicate(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeManage($request->user(), 'duplicate');

        return ApiResponse::success($this->present($request, $service->duplicate($id), $service), 'Duplicated.', 201);
    }

    public function toggle(Request $request, string $id): JsonResponse
    {
        $service = $this->service();
        $service->authorizeManage($request->user(), 'edit');
        $record = $service->toggle($service->findForWrite($id), $request->user());

        return ApiResponse::success($this->present($request, $record, $service), $record->is_active ? 'Switched on.' : 'Switched off.');
    }

    /**
     * The ?status= to read with. Anything but "public" needs a Sanctum token whose
     * user may list this module (the list and show routes are public, so the
     * token is read here rather than by middleware).
     */
    protected function status(Request $request, ContentService $service): string
    {
        $status = $request->query('status', 'public');
        if (! is_string($status) || $status === '' || $status === 'public') {
            return 'public';
        }

        $user = auth('sanctum')->user();
        abort_unless($user, 401, 'Send a token to see records visitors cannot see.');
        $service->authorizeManage($user, $status === 'trashed' ? 'trash' : 'list');

        return $status;
    }

    protected function present(Request $request, Model $record, ContentService $service): array
    {
        return (new ContentResource($record))->withHidden($service->hidden())->toArray($request);
    }

    protected function paginated(Request $request, LengthAwarePaginator $page, ContentService $service): JsonResponse
    {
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
}
