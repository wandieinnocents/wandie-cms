<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Services\Api\ApiResponse;
use App\Services\Platform\SignupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Public self-service sign-up for a separate marketing site (no token). Answers 404
 * unless SIGNUP_ENABLED=true.
 *   GET  /api/platform/v1/signup/check?subdomain=   is the address free?
 *   POST /api/platform/v1/signup                    {name, subdomain, email, terms}: asks for a site (a platform admin approves it first)
 *   GET  /api/platform/v1/signup/{id}               progress of that sign-up (id from the POST answer)
 *
 * Statuses: awaiting_approval, rejected, pending (approved, being created), ready, email_failed, failed.
 */
class SignupController extends Controller
{
    public function __construct(private SignupService $signup) {}

    public function check(Request $request): JsonResponse
    {
        abort_unless($this->signup->enabled(), 404);

        return ApiResponse::success($this->signup->check((string) $request->query('subdomain')));
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($this->signup->enabled(), 404);

        // Filled only by bots: pretend it worked.
        if ($request->filled('website')) {
            return ApiResponse::success(['id' => (string) Str::uuid(), 'status' => 'awaiting_approval', 'email' => (string) $request->input('email')], 'Your request was received. We will email you once it is approved.', 202);
        }

        return ApiResponse::success($this->signup->start($request->all(), $request->ip()), 'Your request was received. We will email you once it is approved.', 202);
    }

    /** GET /signup/{id}: how the request is going (awaiting_approval, rejected, pending, ready, email_failed, failed). */
    public function show(string $id): JsonResponse
    {
        abort_unless($this->signup->enabled(), 404);
        $signup = $this->signup->findPublic($id);
        abort_unless($signup, 404, 'Sign-up not found.');

        return ApiResponse::success($this->signup->present($signup));
    }
}
