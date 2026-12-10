<?php 

namespace App\Services\Branches;
use Illuminate\Http\Request;
use App\Helpers\ApiResponseHelper;
use App\Models\Branch;
use Illuminate\Support\Facades\Auth;


class BranchService{

    // get all branches
    public function get_all_branches(){
        $branches = Branch::orderBy('created_at','desc')
        ->get();
        return  $branches;
    }


    //inactive branches
    public function get_inactive_branches(){
        $inactive_branches = Branch::onlyTrashed()->get();
        return  $inactive_branches;
    }

    // store branch
    public function create_branch(Request $request){
        $validatedData = $request->validate([
            'branch_code' => 'nullable',
            'branch_name' => 'required|string|unique:branches,branch_name|max:255',
            'branch_address' => 'nullable',
        ]);

        $branch = new Branch();
        $branch->branch_name    = $request->branch_name;
        $branch->branch_status    = $request->branch_status;
        $branch->branch_code    = $request->branch_code;
        $branch->branch_address    = $request->branch_address;
        $branch->created_by    = Auth::user()->id;
        $branch->save();

         // generate branch code
         $branch_unique_id = $branch->id;
         $branch_code = Branch::find($branch_unique_id);
         $branch_code->branch_code = 'BC-'.$branch_unique_id;
         $branch_code->save();

         return $branch;
    }

    // update branch
    public function update_branch(Request $request, $id){
        $validatedData = $request->validate([
            'branch_code' => 'nullable',
            'branch_name' => 'required|string|unique:branches,branch_name,' . $id . '|max:255',
            'branch_address' => 'nullable',
        ]);

        $branch = Branch::findOrFail($id);
        $branch->branch_name    = $request->branch_name;
        $branch->branch_status    = $request->branch_status;
        $branch->branch_address    = $request->branch_address;
        $branch->updated_by    = Auth::user()->id;
        $branch->save();

        // generate branch code
        $branch_unique_id = $branch->id;
        $branch_code = Branch::find($branch_unique_id);
        $branch_code->branch_code = 'BC-'.$branch_unique_id;
        $branch_code->save();
        return $branch;
    }

    // destroy branch
    public function delete_branch($id){
        $branch = Branch::findOrFail($id);
        $branch->delete();
        return $branch;
    }

    //restore trashed branch
    public function restore_inactive_branch($id){
        $branch = Branch::onlyTrashed()->find($id);
        $branch->restore();
        return $branch;
    }

    //force delete branch
    public function force_delete_branch($id){
        $branch = Branch::onlyTrashed()->find($id);
        $branch->forceDelete();
        return $branch;
    }




}
