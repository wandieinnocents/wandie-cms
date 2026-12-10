<?php

namespace App\Http\Requests\Ammenities;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAmmenityRequest extends FormRequest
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
