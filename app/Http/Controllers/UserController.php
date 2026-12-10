<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DB;
use Hash;
use Illuminate\Support\Arr;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Models\StaffPosition;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    function __construct()
    {
         $this->middleware('permission:user-list|user-create|user-edit|user-delete', ['only' => ['index','store']]);
         $this->middleware('permission:user-create', ['only' => ['create','store']]);
         $this->middleware('permission:user-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:user-delete', ['only' => ['destroy']]);
         $this->middleware('permission:user-show', ['only' => ['show']]);
    }


    public function index(Request $request)
    {
        // get all users
        if (Auth::user()->hasRole('Super Admin')) {
            $data = User::get_all_users();
            $users_array = User::select('id','first_name','last_name')->get()->keyBy('id');
        } else {
            // Exclude users with Super Admin role
            $superAdminRole = Role::where('name', 'Super Admin')->first();
            if ($superAdminRole) {
                $superAdminUserIds = DB::table('model_has_roles')
                    ->where('role_id', $superAdminRole->id)
                    ->pluck('model_id');
                $data = User::whereNotIn('id', $superAdminUserIds)
                    ->orderBy('id','DESC')
                    ->paginate(100);
            } else {
                $data = User::get_all_users();
            }
            $user_ids = $data->pluck('id')->merge($data->pluck('created_by'))->merge($data->pluck('updated_by'))->unique();
            $users_array = User::whereIn('id', $user_ids)->select('id','first_name','last_name')->get()->keyBy('id');
        }
        return view('backend.pages_backend.users.index',compact('data','users_array'))
            ->with('i', ($request->input('page', 1) - 1) * 100);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        if (Auth::user()->hasRole('Super Admin')) {
            $roles = Role::pluck('name', 'name')->all();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->pluck('name', 'name')->all();
        }

        $staff_positions = StaffPosition::pluck('name','id')->all();
        $logged_in_user_id = Auth::user()->id;
        return view('backend.pages_backend.users.create',compact('roles','staff_positions','logged_in_user_id'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserRequest $request)
    {
        // dd($request->all());
        // create an instance of user from model
        $user = User::store_user($request);
        $user->assignRole($request->input('roles'));

        return redirect('/admin/users')->with('messagesave', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // pick user by id instance
        $user = User::get_user_by_id($id);
        $staff_positions = StaffPosition::pluck('name','id')->all();
        return view('backend.pages_backend.users.show',compact('user','staff_positions'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        // $roles = Role::pluck('name','name')->all();
        if (Auth::user()->hasRole('Super Admin')) {
            $roles = Role::pluck('name', 'name')->all();
        } else {
            $roles = Role::where('name', '!=', 'Super Admin')->pluck('name', 'name')->all();
        }
        $userRole = $user->roles->pluck('name','name')->all();
        $logged_in_user_id = Auth::user()->id;
        $staff_positions = StaffPosition::pluck('name','id')->all();
        return view('backend.pages_backend.users.edit',compact('user','roles','userRole','staff_positions','logged_in_user_id'));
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

        // dd($request->all());
        $validated = $request->validate([
            'first_name' => 'required',
            'username' => 'required|string|unique:users,username,' . $id . ',id',
            // Blank = keep the current pin (see below) — the field is masked
            // in the form like password, so it's no longer pre-filled.
            'pin' => 'nullable|string|unique:users,pin,' . $id . ',id',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'password' => 'nullable|same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        if(!empty($input['password'])){
            $input['password'] = Hash::make($input['password']);
        }else{
            $input = Arr::except($input,array('password'));
        }

        if (empty($input['pin'])) {
            $input = Arr::except($input, array('pin'));
        }

        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id',$id)->delete();
        $user->assignRole($request->input('roles'));
        return redirect('/admin/users')->with('messageupdate', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        User::find($id)->delete();
        return redirect('/admin/users')->with('messagedelete', 'User deleted successfully.');;;
    }
}
