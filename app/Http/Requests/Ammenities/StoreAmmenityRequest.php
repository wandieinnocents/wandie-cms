<?php

namespace App\Http\Requests\Ammenities;

use Illuminate\Foundation\Http\FormRequest;

class StoreAmmenityRequest extends FormRequest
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

    public function rules()
    {
        return [
            'name' => 'required|unique:permissions,name',
            'description' => 'nullable'
        ];
    }

     // custom messages
     public function messages(): array
     {
         return [
             'name.required' => 'Please enter the amenity name',
            //  'description' => 'nullable'
             
         ];
     }
}
