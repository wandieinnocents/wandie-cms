<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use App\Models\Project;
use App\Models\ProjectPaymentDeposits;
use App\Models\User;
use App\Services\Projects\ProjectPaymentDepositService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;

class ProjectPaymentDepositController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectPaymentDepositService $projectPaymentDepositService)
    {
        $this->requirePermissions([
            'project-payment-deposit-list' => ['index'],
            'project-payment-deposit-create' => ['create', 'store'],
            'project-payment-deposit-show' => ['show'],
            'project-payment-deposit-edit' => ['edit', 'update'],
            'project-payment-deposit-delete' => ['destroy'],
        ]);

    }

    /**
     * Project-scoped payment deposits page (reached via a button from the Project Details page).
     */
    public function index(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        $all_projects = Project::all();
        $users = User::excludingSuperAdmin()->get();
        $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');
        $payment_methods = PaymentMethod::all();
        $payment_methods_array = PaymentMethod::select('id', 'name')->get()->keyBy('id');
        $project_payment_deposits = ProjectPaymentDeposits::where('project_id', $project->id)->get();
        $total_project_payment_deposits_amount = ProjectPaymentDeposits::where('project_id', $project->id)->sum('deposit_amount');
        $logged_in_user_id = Auth::user()->id;
        $now = now()->toDateString();

        return view('backend.pages_backend.projects.payment_deposits', compact(
            'project', 'all_projects', 'users', 'users_array', 'payment_methods', 'payment_methods_array',
            'project_payment_deposits', 'total_project_payment_deposits_amount', 'logged_in_user_id', 'now'
        ));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $project_payment_deposit = $this->projectPaymentDepositService->store_project_payment_deposit($request);

        return redirect()->route('project_payment_deposits.index', ['project_id' => $project_payment_deposit->project_id])->with('messagesave', 'Project payment deposit created successfully');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $project_payment_deposit = $this->projectPaymentDepositService->update_project_payment_deposit($request, $id);

        return redirect()->route('project_payment_deposits.index', ['project_id' => $project_payment_deposit->project_id])->with('messageupdate', 'Project payment deposit updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $project_payment_deposit = $this->projectPaymentDepositService->delete_project_payment_deposit($id);

        return redirect()->route('project_payment_deposits.index', ['project_id' => $project_payment_deposit->project_id])->with('messagedelete', 'Project payment deposit deleted successfully');
    }
}
