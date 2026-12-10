<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\PlatformSignup;
use App\Services\Api\ApiResponse;
use App\Services\Platform\PlatformAudit;
use App\Services\Platform\SignupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Platform oversight:
 *   GET /api/platform/v1/audit     the activity log (ability audit:read)
 *   GET /api/platform/v1/signups   self-service sign-ups and how they went (tenants:read)
 */
class ActivityController extends Controller
{
    public function audit(Request $request, PlatformAudit $audit): JsonResponse
    {
        $filters = $request->validate([
            'filter.tenant' => ['nullable', 'string', 'max:190'],
            'filter.action' => ['nullable', 'string', 'max:100'],
            'filter.user' => ['nullable', 'integer'],
            'filter.via' => ['nullable', Rule::in(['console', 'api', 'system'])],
            'filter.from' => ['nullable', 'date'],
            'filter.to' => ['nullable', 'date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);
        $page = $audit->paginate($filters['filter'] ?? [], (int) ($filters['per_page'] ?? 50));

        return ApiResponse::success(collect($page->items())->map(fn ($log) => $audit->present($log))->values(), 'OK', 200, [
            'pagination' => ['current_page' => $page->currentPage(), 'per_page' => $page->perPage(), 'total' => $page->total(), 'last_page' => $page->lastPage()],
        ]);
    }

    public function signups(Request $request, SignupService $signups): JsonResponse
    {
        $data = $request->validate([
            'filter.status' => ['nullable', Rule::in(PlatformSignup::STATUSES)],
            'search' => ['nullable', 'string', 'max:190'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $page = PlatformSignup::query()
            ->when($data['filter']['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($data['search'] ?? null, fn ($q, $v) => $q->where(fn ($q) => $q->where('email', 'like', "%$v%")->orWhere('subdomain', 'like', "%$v%")->orWhere('name', 'like', "%$v%")))
            ->orderByDesc('id')
            ->paginate((int) ($data['per_page'] ?? 25));

        return ApiResponse::success(collect($page->items())->map(fn ($s) => $signups->present($s, admin: true))->values(), 'OK', 200, [
            'pagination' => ['current_page' => $page->currentPage(), 'per_page' => $page->perPage(), 'total' => $page->total(), 'last_page' => $page->lastPage()],
        ]);
    }
}
