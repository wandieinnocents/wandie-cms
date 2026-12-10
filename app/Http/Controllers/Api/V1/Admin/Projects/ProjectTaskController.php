<?php

namespace App\Http\Controllers\Api\V1\Admin\Projects;

use App\Http\Controllers\Api\V1\Admin\AdminApiController;
use App\Services\Admin\Projects\ProjectTaskRecordService;
use App\Services\Api\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** /api/v1/admin/project-tasks: logic in ProjectTaskRecordService. */
class ProjectTaskController extends AdminApiController
{
    protected string $service = ProjectTaskRecordService::class;

    /** PATCH /admin/project-tasks/{id}/status {status_id}: move the task on the board. */
    public function status(Request $request, string $id): JsonResponse
    {
        /** @var ProjectTaskRecordService $service */
        $service = $this->service();
        $service->authorize($request->user(), 'edit');
        $task = $service->moveTo($service->find($id), $request->all(), $request->user());

        return ApiResponse::success($this->present($request, $service->refresh($task), $service), 'Task moved.');
    }
}
