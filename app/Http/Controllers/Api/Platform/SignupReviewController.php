<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\PlatformSignup;
use App\Services\Api\ApiResponse;
use App\Services\Platform\SignupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Reviewing self-service sign-ups (ability tenants:write):
 *   POST /api/platform/v1/signups/{id}/approve   {plan?, note?}: creates the site in the background
 *   POST /api/platform/v1/signups/{id}/reject    {reason?, notify?}: emails the person (unless notify=false)
 * {id} is the sign-up's id from GET /signups. 422 when it was already reviewed.
 */
class SignupReviewController extends Controller
{
    public function __construct(private SignupService $signups) {}

    public function approve(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'plan' => ['nullable', Rule::in(array_keys(config('plans.plans', [])))],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $signup = $this->signups->approve($this->find($id), $request->user(), $data['plan'] ?? null, $data['note'] ?? null);

        return ApiResponse::success($this->signups->present($signup, admin: true), 'Approved. The site is being created.', 202);
    }

    public function reject(Request $request, string $id): JsonResponse
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
            'notify' => ['nullable', 'boolean'],
        ]);
        $signup = $this->signups->reject($this->find($id), $request->user(), $data['reason'] ?? null, $request->boolean('notify', true));

        return ApiResponse::success($this->signups->present($signup, admin: true), 'Rejected.');
    }

    private function find(string $id): PlatformSignup
    {
        $signup = $this->signups->findPublic($id);
        abort_unless($signup, 404, 'Sign-up not found.');

        return $signup;
    }
}
