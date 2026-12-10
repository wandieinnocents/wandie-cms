<?php

namespace App\Http\Controllers;

use App\Models\StaffPosition;
use App\Models\User;
use App\Services\Admin\Administration\UserRecordService;
use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpKernel\Exception\HttpException;

/** Saving and deleting go through UserRecordService (shared with the API). */
class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function __construct()
    {
        $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index', 'store']]);
        $this->middleware('permission:user-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:user-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:user-delete', ['only' => ['destroy']]);
        $this->middleware('permission:user-show', ['only' => ['show']]);
    }

    public function index(Request $request)
    {
        // get all users
        if (Auth::user()->isSuperAdmin()) {
            $data = User::get_all_users();
            $users_array = User::select('id', 'first_name', 'last_name')->get()->keyBy('id');
        } else {
            // Exclude users with Super Admin role
            $superAdminRole = Role::where('name', 'Super Admin')->first();
            if ($superAdminRole) {
                $superAdminUserIds = DB::table('model_has_roles')
                    ->where('role_id', $superAdminRole->id)
                    ->pluck('model_id');
                $data = User::whereNotIn('id', $superAdminUserIds)
                    ->orderBy('id', 'DESC')
                    ->paginate(100);
            } else {
                $data = User::get_all_users();
            }
            $user_ids = $data->pluck('id')->merge($data->pluck('created_by'))->merge($data->pluck('updated_by'))->unique();
            $users_array = User::whereIn('id', $user_ids)->select('id', 'first_name', 'last_name')->get()->keyBy('id');
        }

        return view('backend.pages_backend.users.index', compact('data', 'users_array'))
            ->with('i', ($request->input('page', 1) - 1) * 100);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {

        if (Auth::user()->isSuperAdmin()) {
            $roles = Role::pluck('name', 'name')->all();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->pluck('name', 'name')->all();
        }

        $staff_positions = StaffPosition::pluck('name', 'id')->all();
        $logged_in_user_id = Auth::user()->id;

        return view('backend.pages_backend.users.create', compact('roles', 'staff_positions', 'logged_in_user_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, UserRecordService $users)
    {
        $users->store($request, $request->user());

        return redirect('/admin/users')->with('messagesave', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        // pick user by id instance
        $user = User::get_user_by_id($id);
        $staff_positions = StaffPosition::pluck('name', 'id')->all();

        return view('backend.pages_backend.users.show', compact('user', 'staff_positions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        // $roles = Role::pluck('name','name')->all();
        if (Auth::user()->isSuperAdmin()) {
            $roles = Role::pluck('name', 'name')->all();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->pluck('name', 'name')->all();
        }
        $userRole = $user->roles->pluck('name', 'name')->all();
        $logged_in_user_id = Auth::user()->id;
        $staff_positions = StaffPosition::pluck('name', 'id')->all();

        return view('backend.pages_backend.users.edit', compact('user', 'roles', 'userRole', 'staff_positions', 'logged_in_user_id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id, UserRecordService $users)
    {
        try {
            $users->change(User::findOrFail($id), $request, $request->user());
        } catch (HttpException $e) {
            return back()->with('messagedelete_error', $e->getMessage());
        }

        return redirect('/admin/users')->with('messageupdate', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(Request $request, $id, UserRecordService $users)
    {
        try {
            $users->remove(User::findOrFail($id), $request->user());
        } catch (HttpException $e) {
            return back()->with('messagedelete_error', $e->getMessage());
        }

        return redirect('/admin/users')->with('messagedelete', 'User deleted successfully.');
    }
}
