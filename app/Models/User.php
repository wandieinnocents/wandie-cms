<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Models\EmergencyCase;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Models\Role;
use App\Http\Requests\Users\StoreUserRequest;
// use App\Http\Requests\Users\UpdateUserRequest;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Hash;


// login activity
use Haruncpi\LaravelUserActivity\Traits\Loggable;


class User extends Authenticatable implements JWTSubject
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, Loggable,SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'username',
        'phone',
        'staff_position_id',
        'pin',
        'photo',
        'religion',
        'password',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];



    // relationship
  

   /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier() {
        return $this->getKey();
    }

   /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    
    public function getJWTCustomClaims() {
        // Bind legacy JWTs to the issuing tenant (checked by EnsureJwtBelongsToTenant).
        return ['tenant' => tenancy()->initialized ? tenant('id') : null];
    }  

    // getAllUsers
    public static function get_all_users(){
        // pick all users
        $users = self::orderBy('id','DESC')->paginate(100);
        return $users;
    }

    // create users
    public static function store_user(StoreUserRequest $request){
        // pick all fields from request
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        // capture user
        $user = self::create($input);
        return $user;

    }

    //get single user by id
    public static function get_user_by_id($id){
        $user = User::findOrFail($id);
        return $user;
    }

    public static function generateUniquePin(): string
    {
        do {
            $pin = (string) random_int(10000, 99999);
        } while (self::withTrashed()->where('pin', $pin)->exists());

        return $pin;
    }

    // update user
    public static function update_user(Request $request, $id){

        // $input = $request()->validate()->all();
        // if(!empty($input['password'])){
        //     $input['password'] = Hash::make($input['password']);
        // }else{
        //     $input = Arr::except($input,array('password'));
        // }

        // $user = self::find($id);
        // $user->update($input);
        // DB::table('model_has_roles')->where('model_id',$id)->delete();

        // $user->assignRole($request->input('roles'));
        // return $user;

    }
    


    // relationships
    public function amenities(){
        return $this->hasMany(Amenity::class);
    }

    /**
     * Exclude the Super Admin account from selection lists (e.g. project manager/team/assignee pickers).
     * The Super Admin is a system administrator account, not a person who should be assigned real work.
     */
    public function scopeExcludingSuperAdmin($query)
    {
        $superAdminRole = Role::where('name', 'Super Admin')->first();
        if (! $superAdminRole) {
            return $query;
        }

        $superAdminUserIds = DB::table('model_has_roles')
            ->where('role_id', $superAdminRole->id)
            ->pluck('model_id');

        return $query->whereNotIn('id', $superAdminUserIds);
    }

}
