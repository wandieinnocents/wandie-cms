<?php

namespace App\Http\Requests\Counties;

use Illuminate\Foundation\Http\FormRequest;

class StoreCountyRequest extends FormRequest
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
            'county_name' => 'required|unique:counties',
            'district_id' => 'required',
            
        ];
    }

    public function messages(): array
     {
         return [
             'county_name.required' => 'Please enter the county name',
             'county_name.unique' => 'County name already taken',
             'district_id.required' => 'Please select a district',
             
             
         ];
     }
}
