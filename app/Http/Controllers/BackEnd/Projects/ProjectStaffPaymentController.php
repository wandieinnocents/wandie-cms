<?php

namespace App\Http\Controllers\BackEnd\Projects;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectStaffPayment;
use App\Models\ProjectStaffPaymentBudget;
use App\Models\User;
use App\Services\Projects\ProjectStaffPaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjectStaffPaymentController extends Controller
{
    use RequiresPermissions;

    public function __construct(protected ProjectStaffPaymentService $projectStaffPaymentService)
    {
        $this->requirePermissions([
            'project-staff-payment-list' => ['index'],
            'project-staff-payment-create' => ['create', 'store'],
            'project-staff-payment-show' => ['show'],
            'project-staff-payment-edit' => ['edit', 'update'],
            'project-staff-payment-delete' => ['destroy'],
        ]);

        $this->middleware('auth');
    }

    /**
     * Project-scoped staff payments page (reached via a button from the Project Details page).
     */
    public function index(Request $request)
    {
        $project = Project::findOrFail($request->project_id);
        $all_projects = Project::all();
        $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');
        $now = now()->toDateString();

        $project_staff_allocations = ProjectStaffPaymentBudget::with('staff_member')
            ->where('project_id', $project->id)
            ->get();

        $all_staff_payments = [];

        foreach ($project_staff_allocations as $allocation) {
            $individual_payments = ProjectStaffPayment::where('project_id', $project->id)
                ->where('staff_id', $allocation->staff_id)
                ->orderBy('payment_date')
                ->get();

            $total_paid = $individual_payments->sum('amount_paid');

            $all_staff_payments[] = [
                'staff' => $allocation->staff_member,
                'allocated' => $allocation->allocated_amount,
                'paid' => $total_paid,
                'created_at' => $allocation->created_at,
                'balance' => $allocation->allocated_amount - $total_paid,
                'individual_payments' => $individual_payments,
            ];
        }

        return view('backend.pages_backend.projects.staff_payments', compact(
            'project', 'all_projects', 'users_array', 'all_staff_payments', 'now'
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
        $this->projectStaffPaymentService->store_project_staff_payment($request);

        return redirect()->route('project_staff_payments.index', ['project_id' => $request->project_id])->with('messagesave', 'Project staff payment created successfully');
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
        $this->projectStaffPaymentService->update_project_staff_payment($request);

        return redirect()->route('project_staff_payments.index', ['project_id' => $request->project_id])->with('messagesave', 'Project staff payment updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id)
    {
        $project_staff_payment = $this->projectStaffPaymentService->delete_project_staff_payment($id);

        return redirect()->route('project_staff_payments.index', ['project_id' => $request->project_id ?? $project_staff_payment->project_id])->with('messagedelete', 'Project staff payment deleted successfully');
    }
}
