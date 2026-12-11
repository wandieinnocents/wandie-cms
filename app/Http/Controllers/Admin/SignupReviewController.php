<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSignup;
use App\Services\Platform\SignupService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Platform console > Sign-ups: self-service requests waiting for approval, and the
 * history of every request. Approving creates the site in the background; rejecting
 * emails the reason. Logic in SignupService (shared with the platform API).
 */
class SignupReviewController extends Controller
{
    public function __construct(private SignupService $signups) {}

    public function index(Request $request)
    {
        $status = $request->query('status', PlatformSignup::AWAITING_APPROVAL);
        $status = in_array($status, PlatformSignup::STATUSES, true) || $status === 'all' ? $status : PlatformSignup::AWAITING_APPROVAL;

        $rows = PlatformSignup::query()
            ->with(['reviewer', 'requester'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->string('q').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('subdomain', 'like', $term));
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('platform.signups.index', [
            'rows' => $rows,
            'status' => $status,
            'counts' => PlatformSignup::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'plans' => config('plans.plans'),
            'signupPlan' => config('plans.signup_plan'),
            'enabled' => $this->signups->enabled(),
        ]);
    }

    public function approve(Request $request, PlatformSignup $signup)
    {
        $data = $request->validate([
            'plan' => ['nullable', Rule::in(array_keys(config('plans.plans', [])))],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->signups->approve($signup, $request->user('platform'), $data['plan'] ?? null, $data['note'] ?? null);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', "Approved {$signup->name}. The site is being created".($signup->send_credentials ? " and the sign-in details will be emailed to {$signup->email}." : '. Its Super Admin signs in with the password chosen on the request.'));
    }

    public function reject(Request $request, PlatformSignup $signup)
    {
        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
            'notify' => ['nullable', 'boolean'],
        ]);

        try {
            $this->signups->reject($signup, $request->user('platform'), $data['reason'] ?? null, $request->boolean('notify', true));
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }

        return back()->with('status', "Rejected {$signup->name}.");
    }
}
