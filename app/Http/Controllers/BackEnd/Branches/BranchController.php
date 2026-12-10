<?php

namespace App\Http\Controllers\BackEnd\Branches;

use App\Http\Controllers\Concerns\RequiresPermissions;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use App\Services\Branches\BranchService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BranchController extends Controller
{
    use RequiresPermissions;

    protected $branchService;

    public function __construct(BranchService $branchService)
    {
        $this->requirePermissions([
            'branch-list' => ['index'],
            'branch-create' => ['create', 'store', 'storeAjax'],
            'branch-show' => ['show'],
            'branch-edit' => ['edit', 'update'],
            'branch-delete' => ['destroy', 'force_delete_branch'],
            'view-inactive-branches' => ['get_inactive_branches', 'restore_inactive_branch'],
        ]);

        $this->branchService = $branchService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $branches = $this->branchService->get_all_branches();
        $user_ids = $branches->pluck('created_by')->merge($branches->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.branches.index', compact('branches', 'users_array'));
    }

    public function get_inactive_branches()
    {
        $branches = $this->branchService->get_inactive_branches();
        $user_ids = $branches->pluck('created_by')->merge($branches->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.branches.inactive_branches', compact('branches', 'users_array'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.pages_backend.branches.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        $branch = $this->branchService->create_branch($request);

        return redirect()->route('branches.index')->with('messagesave', 'Branch created successfully.');
    }

    /**
     * Store a branch via the quick-add modal (POS, product form, etc.) and
     * return it as JSON so the caller can append + select it without a reload.
     */
    public function storeAjax(Request $request)
    {
        $branch = $this->branchService->create_branch($request);

        return response()->json([
            'success' => true,
            'branch' => [
                'id' => $branch->id,
                'branch_name' => $branch->branch_name,
            ],
        ]);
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
        $branch = Branch::findOrFail($id);

        return view('backend.pages_backend.branches.edit', compact('branch'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        $branch = $this->branchService->update_branch($request, $id);

        return redirect()->route('branches.index')->with('messageupdate', 'Branch Updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy($id)
    {
        $branch = $this->branchService->delete_branch($id);

        return redirect()->route('branches.index')->with('messagedelete', 'Branch deleted successfully.');
    }

    public function force_delete_branch($id)
    {
        $branch = $this->branchService->force_delete_branch($id);

        return redirect()->route('branches.index')->with('messagedelete', 'Branch permanently deleted successfully.');
    }

    public function restore_inactive_branch($id)
    {
        $branch = $this->branchService->restore_inactive_branch($id);

        return redirect()->route('branches.index')->with('messageupdate', 'Branch restored successfully.');
    }
}
