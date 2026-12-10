<?php

namespace App\Http\Controllers;

use App\Models\PermissionCategory;
use App\Models\User;
use App\Services\Admin\Administration\RoleRecordService;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\HttpException;

/** Saving and deleting go through RoleRecordService (shared with the API). */
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function __construct()
    {
        $this->middleware('permission:role-list|role-create|role-edit|role-delete', ['only' => ['index', 'store', 'show']]);
        $this->middleware('permission:role-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:role-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:role-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index(Request $request)
    {
        // dd("Roles");
        if (auth()->user()->isSuperAdmin()) {
            $roles = Role::orderBy('id', 'DESC')->paginate(400);
            $count_roles = Role::all()->count();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->orderBy('id', 'DESC')->paginate(400);
            $count_roles = Role::where('name', '!=', 'Super Admin')->count();
        }
        $user_ids = $roles->pluck('created_by')->merge($roles->pluck('updated_by'))->unique();
        $users_array = User::whereIn('id', $user_ids)->get()->keyBy('id');

        return view('backend.pages_backend.roles.index', compact('roles', 'count_roles', 'users_array'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        // $permission = Permission::all()->groupBy('permission_category_id');
        if (auth()->user()->isSuperAdmin()) {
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

        return view('backend.pages_backend.roles.create', compact('permission', 'categories', 'logged_in_user_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, RoleRecordService $roles)
    {
        $roles->store($request, $request->user());

        return redirect('/admin/roles')->with('messagesave', 'Role added successfuly');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        $role = Role::find($id);
        $rolePermissions = Permission::join('role_has_permissions', 'role_has_permissions.permission_id', '=', 'permissions.id')
            ->where('role_has_permissions.role_id', $id)
            ->get();

        return view('backend.pages_backend.roles.show', compact('role', 'rolePermissions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $role = Role::find($id);

        // Prevent non-super-admin users from accessing Super Admin role edit page
        if (! auth()->user()->isSuperAdmin() && $role && $role->name === 'Super Admin') {
            abort(403, 'Unauthorized access. Super Admin role required.');
        }

        if (auth()->user()->isSuperAdmin()) {
            $permission = Permission::get();
            $categories = PermissionCategory::orderBy('name')->get();
        } else {
            // Exclude permissions from Super Admin category (id=12)
            $permission = Permission::where('permission_category_id', '!=', 12)->get();
            $categories = PermissionCategory::where(['is_module_active' => 1])
                ->where('name', '!=', 'Super Admin')
                ->orderBy('name')->get();
        }

        $rolePermissions = DB::table('role_has_permissions')->where('role_has_permissions.role_id', $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        $logged_in_user_id = Auth::user()->id;

        return view('backend.pages_backend.roles.edit', compact('role', 'permission', 'rolePermissions', 'categories', 'logged_in_user_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id, RoleRecordService $roles)
    {
        $roles->change(Role::findOrFail($id), $request, $request->user());

        return redirect('/admin/roles')->with('messageupdate', 'Role updated successfuly');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id, RoleRecordService $roles)
    {
        try {
            $roles->remove(Role::findOrFail($id), $request->user());
        } catch (HttpException $e) {
            return back()->with('messagedelete_error', $e->getMessage());
        }

        return redirect('/admin/roles')->with('messagedelete', 'Role deleted successfuly');
    }
}
