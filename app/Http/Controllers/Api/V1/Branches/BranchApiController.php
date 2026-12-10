<?php

namespace App\Http\Controllers\Api\V1\Branches;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use App\Helpers\ApiResponseHelper;
use Illuminate\Support\Facades\Auth;
use App\Services\Branches\BranchService;



class BranchApiController extends Controller
{

    protected $branchService;

    public function __construct(BranchService $branchService)
     {
        $this->branchService = $branchService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branches = $this->branchService->get_all_branches();
         if(count($branches) > 0){
            return ApiResponseHelper::jsonResponse( true, 200, "Branches retrieved successfully", $branches);
        }  else { 
            return ApiResponseHelper::jsonResponse( false, 404, "No Branch Found");

        }
    }

    

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
       $branch = $this->branchService->create_branch($request);
       return ApiResponseHelper::jsonResponse( true, 200, "Branch saved successfully", $branch );
    }


   

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $branch = Branch::find($id);
        if (!$branch) {
            return ApiResponseHelper::jsonResponse(false, 404, "Branch not found");
        }

        $updatedBranch = $this->branchService->update_branch($request, $id);
        return ApiResponseHelper::jsonResponse(true, 200, "Branch updated successfully", $updatedBranch);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $branch = Branch::find($id);
        if (!$branch) {
            return ApiResponseHelper::jsonResponse(false, 404, "Branch not found");
        }

        $deleteBranch = $this->branchService->delete_branch($id);
        return ApiResponseHelper::jsonResponse(true, 200, "Branch deleted successfully");

    }
}
