<?php

namespace App\Http\Controllers\Api\V1\Admin\Configuration;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Modules\ModuleSwitchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Activate Modules (Admins only):
 *   GET   /api/v1/admin/module-switches   every sidebar item and whether it is on
 *   PUT   /api/v1/admin/module-switches   {modules: [keys]}: exactly these on, the rest off
 *   PATCH /api/v1/admin/module-switches   {on: [keys], off: [keys]}: change only these
 */
class ModuleSwitchController extends Controller
{
    public function __construct(private ModuleSwitchService $switches) {}

    public function index(Request $request): JsonResponse
    {
        $this->switches->authorize($request->user(), false);

        return ApiResponse::success(array_values($this->switches->toggles()));
    }

    public function update(Request $request): JsonResponse
    {
        $this->switches->authorize($request->user(), true);
        $this->switches->apply($request->all());

        return ApiResponse::success(array_values($this->switches->toggles()), 'Modules saved.');
    }
}
