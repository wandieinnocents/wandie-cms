<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
            // 'email' => 'nullable|string|email:rfc,dns|max:250|unique:users,email,'.$this->user()->id,
          
        // return [
        //     'first_name' => 'required',
        //     'username' => 'required|string|unique:users,username',
        //     'pin' => 'required|string|unique:users,pin',
        //     'email' => 'required|email|unique:users,email',
        //     'password' => 'required|same:confirm-password',
        //     'roles' => 'required'
        // ];
    }

     // custom messages
     public function messages(): array
     {
        // return [
        //     'first_name.required'  => 'Please enter the first name',
        //     'username.required'  => 'Please enter the user name',
        //     'username.unique'   => 'This username  is already taken!',
        //     'pin.required'  => 'Please enter the user pin',
        //     'pin.unique'   => 'This pin is already taken!',
        //     'email.required' => 'Please enter user email',
        //     'email.unique'   => 'This email is already taken!',
        //     'roles.required' => 'You forgot to assign roles to the user'
        // ];
     }
}
