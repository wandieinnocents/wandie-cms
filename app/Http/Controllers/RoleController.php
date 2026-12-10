<?php

namespace App\Http\Controllers;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;


use App\Models\PermissionCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Roles\StoreRoleRequest;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Models\User;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index','store']]);
         $this->middleware('permission:role-create', ['only' => ['create','store']]);
         $this->middleware('permission:role-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // dd("Roles");
        if(auth()->user()->hasRole('Super Admin')){
            $roles = Role::orderBy('id','DESC')->paginate(400);
            $count_roles = Role::all()->count();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->orderBy('id','DESC')->paginate(400);
            $count_roles = Role::where('name', '!=', 'Super Admin')->count();
        }
        $user_ids = $roles->pluck('created_by')->merge($roles->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.roles.index',compact('roles','count_roles','users_array'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // $permission = Permission::all()->groupBy('permission_category_id');
        if(auth()->user()->hasRole('Super Admin')){
            $permission = Permission::get();
            $categories = PermissionCategory::orderBy('name')->get();
        } else {
            // Exclude permissions from Super Admin category (id=12)
            $permission = Permission::where('permission_category_id', '!=', 12)->get();
            $categories = PermissionCategory::where(['is_module_active' => 1])
                ->where('name', '!=', 'Super Admin')
                ->orderBy('name')->get();
        }

       
        
        $logged_in_user_id = Auth::user()->id;
        return view('backend.pages_backend.roles.create',compact('permission','categories','logged_in_user_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRoleRequest $request)
    {
        // Filter out Super Admin category permissions (id=12) for non-Super Admin users
        $permissions = $request->input('permission');
        if(!auth()->user()->hasRole('Super Admin')){
            // Get all permission IDs from Super Admin category (id=12)
            $superAdminPermissionIds = Permission::where('permission_category_id', 12)->pluck('id')->toArray();
            // Remove Super Admin category permissions from the request
            $permissions = array_diff($permissions, $superAdminPermissionIds);
        }
        
        $role = Role::create([
            'name' => $request->input('name'),
            'created_by' => Auth::user()->id,
        ]);
        $role->syncPermissions($permissions);
        return redirect('/admin/roles')->with('messagesave','Role added successfuly');
    }
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
            ->where("role_has_permissions.role_id",$id)
            ->get();

        return view('backend.pages_backend.roles.show',compact('role','rolePermissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $role = Role::find($id);
        
        // Prevent non-super-admin users from accessing Super Admin role edit page
        if(!auth()->user()->hasRole('Super Admin') && $role && $role->name === 'Super Admin'){
            abort(403, 'Unauthorized access. Super Admin role required.');
        }
        
        if(auth()->user()->hasRole('Super Admin')){
            $permission = Permission::get();
            $categories = PermissionCategory::orderBy('name')->get();
        } else {
            // Exclude permissions from Super Admin category (id=12)
            $permission = Permission::where('permission_category_id', '!=', 12)->get();
            $categories = PermissionCategory::where(['is_module_active' => 1])
                ->where('name', '!=', 'Super Admin')
                ->orderBy('name')->get();
        }


        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
        ->all();

            $logged_in_user_id = Auth::user()->id;

        return view('backend.pages_backend.roles.edit',compact('role','permission','rolePermissions','categories','logged_in_user_id'));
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
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required',
            'updated_by' => 'required',
        ]);

        $role = Role::find($id);
        
        // Prevent non-super-admin users from updating Super Admin role
        if(!auth()->user()->hasRole('Super Admin') && $role && $role->name === 'Super Admin'){
            abort(403, 'Unauthorized access. Super Admin role required.');
        }
        
        // Filter out Super Admin category permissions (id=12) for non-Super Admin users
        $permissions = $request->input('permission');
        if(!auth()->user()->hasRole('Super Admin')){
            // Get all permission IDs from Super Admin category (id=12)
            $superAdminPermissionIds = Permission::where('permission_category_id', 12)->pluck('id')->toArray();
            // Remove Super Admin category permissions from the request
            $permissions = array_diff($permissions, $superAdminPermissionIds);
            
            // If no valid permissions remain, return with error
            if(empty($permissions)){
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['permission' => 'You do not have enough rights to assign Super Admin permissions.']);
            }
        }

        $role->name = $request->input('name');
        $role->updated_by = $request->input('updated_by');
        $role->save();
        $role->syncPermissions($permissions);

        return redirect('/admin/roles')->with('messageupdate','Role updated successfuly');
    }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        DB::table("roles")->where('id',$id)->delete();
        return redirect('/admin/roles')->with('messagedelete','Role deleted successfuly');
    }
}
